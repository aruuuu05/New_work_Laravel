<?php

namespace App\Services;

use App\Models\Channel;
use App\Models\Message;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class ChannelService
{
    public function __construct(
        private CompanyService $companies,
        private TeamService $teams
    ) {
    }

    public function create(User $user, array $data): Channel
    {
        $company = $this->companies->owned(
            $user,
            $data['company_id']
        );

        $members = array_values(array_unique([
            ...($data['member_ids'] ?? []),
            (string) $user->id,
        ]));

        $channel = null;

        if ($data['type'] === 'direct') {
            if (!empty($data['team_id'])) {
                throw ValidationException::withMessages([
                    'team_id' => [
                        'Direct channels are company-wise and cannot have a team_id.',
                    ],
                ]);
            }

            $data['team_id'] = null;

            $data['direct_key'] = $this->directKey(
                $data['company_id'],
                $members
            );

            $channel = Channel::where(
                'direct_key',
                $data['direct_key']
            )->first();
        }

        if (in_array($data['type'], ['public', 'private'], true)) {
            if (empty($data['team_id'])) {
                throw ValidationException::withMessages([
                    'team_id' => [
                        'Public and private channels require a team_id.',
                    ],
                ]);
            }

            $team = $this->teams->manageable(
                $user,
                $data['team_id']
            );

            if ((string) $team->company_id !== (string) $company->id) {
                throw ValidationException::withMessages([
                    'team_id' => [
                        'Team does not belong to the selected company.',
                    ],
                ]);
            }
        }

        if ($channel === null) {
            unset($data['member_ids']);

            $channel = Channel::create($data);

            $channel->members()->sync($members);

            $channel = $channel->fresh();
        }

        return $channel;
    }

    public function read(User $user, array $data): mixed
    {
        $result = null;

        if (!empty($data['id'])) {
            $result = $this->accessible(
                $user,
                $data['id']
            );
        } else {
            $channelIds = $user->channels()
                ->pluck('_id')
                ->map(
                    fn ($id): string => (string) $id
                )
                ->all();

            $teamIds = $user->teams()
                ->pluck('_id')
                ->map(
                    fn ($id): string => (string) $id
                )
                ->all();

            $ownedCompanyIds = $user->ownedCompanies()
                ->pluck('_id')
                ->map(
                    fn ($id): string => (string) $id
                )
                ->all();

            $query = Channel::where(
                function ($query) use (
                    $channelIds,
                    $teamIds,
                    $ownedCompanyIds
                ): void {
                    $hasCondition = false;

                    if (!empty($channelIds)) {
                        $query->whereIn(
                            '_id',
                            $channelIds
                        );

                        $hasCondition = true;
                    }

                    if (!empty($teamIds)) {
                        $method = $hasCondition
                            ? 'orWhere'
                            : 'where';

                        $query->{$method}(
                            function ($publicQuery) use ($teamIds): void {
                                $publicQuery
                                    ->where('type', 'public')
                                    ->whereIn('team_id', $teamIds);
                            }
                        );

                        $hasCondition = true;
                    }

                    if (!empty($ownedCompanyIds)) {
                        $method = $hasCondition
                            ? 'orWhereIn'
                            : 'whereIn';

                        $query->{$method}(
                            'company_id',
                            $ownedCompanyIds
                        );

                        $hasCondition = true;
                    }

                    if (!$hasCondition) {
                        $query->whereRaw([
                            '_id' => [
                                '$exists' => false,
                            ],
                        ]);
                    }
                }
            );

            foreach (['company_id', 'team_id', 'type'] as $key) {
                if (!empty($data[$key])) {
                    $query->where(
                        $key,
                        $data[$key]
                    );
                }
            }

            $result = $query
                ->latest()
                ->get();
        }

        return $result;
    }

    public function update(User $user, array $data): Channel
    {
        $channel = $this->manageable(
            $user,
            $data['id']
        );

        unset($data['id']);

        $members = $data['member_ids'] ?? null;

        unset($data['member_ids']);

        $channel->update($data);

        if (is_array($members)) {
            $members[] = (string) $user->id;

            $channel->members()->sync(
                array_values(array_unique($members))
            );
        }

        return $channel->fresh();
    }

    public function delete(User $user, string $id): void
    {
        $channel = $this->manageable(
            $user,
            $id
        );

        Message::where(
            'channel_id',
            (string) $channel->id
        )->delete();

        $channel->members()->detach();

        $channel->delete();
    }

    public function accessible(User $user, string $id): Channel
    {
        $channel = Channel::findOrFail($id);

        $isChannelMember = $channel->members()
            ->where('_id', $user->id)
            ->exists();

        $isCompanyOwner = (string) $channel->company?->owner_id
            === (string) $user->id;

        $isPublicTeamMember = false;

        if ($channel->type === 'public' && $channel->team_id) {
            $isPublicTeamMember = $channel->team
                ?->members()
                ->where('_id', $user->id)
                ->exists() ?? false;
        }

        $allowed = $isChannelMember
            || $isCompanyOwner
            || $isPublicTeamMember;

        if (!$allowed) {
            throw new AccessDeniedHttpException(
                'Channel access denied.'
            );
        }

        return $channel;
    }

    public function manageable(User $user, string $id): Channel
    {
        $channel = Channel::findOrFail($id);

        $this->companies->owned(
            $user,
            (string) $channel->company_id
        );

        return $channel;
    }

    private function directKey(
        string $companyId,
        array $members
    ): string {
        sort($members);

        return hash(
            'sha256',
            $companyId . '|' . implode('|', $members)
        );
    }
}