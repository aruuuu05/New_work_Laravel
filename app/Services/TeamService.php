<?php

namespace App\Services;

use App\Models\Team;
use App\Models\User;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class TeamService
{
    public function __construct(
        private CompanyService $companies
    ) {
    }

    public function create(User $user, array $data): Team
    {
        $this->companies->owned(
            $user,
            $data['company_id']
        );

        $members = $data['member_ids'] ?? [];

        unset($data['member_ids']);

        $team = Team::create($data);

        $memberIds = array_values(array_unique([
            ...$members,
            (string) $user->id,
        ]));

        $team->members()->sync($memberIds);

        return $team->fresh();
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
            $query = Team::query();

            if (!empty($data['company_id'])) {
                $this->companies->accessible(
                    $user,
                    $data['company_id']
                );

                $query->where(
                    'company_id',
                    $data['company_id']
                );
            } else {
                $teamIds = $user->teams()
                    ->pluck('_id')
                    ->all();

                $query->whereIn('_id', $teamIds);
            }

            $result = $query
                ->latest()
                ->get();
        }

        return $result;
    }

    public function update(User $user, array $data): Team
    {
        $team = $this->manageable(
            $user,
            $data['id']
        );

        unset($data['id']);

        $members = $data['member_ids'] ?? null;

        unset($data['member_ids']);

        $team->update($data);

        if (is_array($members)) {
            $companyOwnerId = (string) $team
                ->company
                ->owner_id;

            $memberIds = array_values(array_unique([
                ...$members,
                $companyOwnerId,
            ]));

            $team->members()->sync($memberIds);
        }

        return $team->fresh();
    }

    public function delete(User $user, string $id): void
    {
        $team = $this->manageable(
            $user,
            $id
        );

        $team->delete();
    }

    public function accessible(User $user, string $id): Team
    {
        $team = Team::findOrFail($id);

        $isOwner = (string) $team->company?->owner_id
            === (string) $user->id;

        $isMember = $team->members()
            ->where('_id', $user->id)
            ->exists();

        if (!$isOwner && !$isMember) {
            throw new AccessDeniedHttpException(
                'Team access denied.'
            );
        }

        return $team;
    }

    public function manageable(User $user, string $id): Team
    {
        $team = Team::findOrFail($id);

        $this->companies->owned(
            $user,
            (string) $team->company_id
        );

        return $team;
    }
}