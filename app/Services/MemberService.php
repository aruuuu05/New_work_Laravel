<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Validation\ValidationException;

class MemberService
{
    public function __construct(
        private CompanyService $companies,
        private TeamService $teams
    ) {
    }

    public function create(User $user, array $data): User
    {
        $member = User::findOrFail(
            $data['user_id']
        );

        if (!empty($data['team_id'])) {
            $team = $this->teams->manageable(
                $user,
                $data['team_id']
            );

            $team->members()->syncWithoutDetaching([
                (string) $member->id,
            ]);

            $team->company->members()->syncWithoutDetaching([
                (string) $member->id,
            ]);
        } else {
            $company = $this->companies->owned(
                $user,
                $data['company_id']
            );

            $company->members()->syncWithoutDetaching([
                (string) $member->id,
            ]);
        }

        return $member;
    }

    public function read(User $user, array $data): mixed
    {
        $members = null;

        if (!empty($data['team_id'])) {
            $team = $this->teams->accessible(
                $user,
                $data['team_id']
            );

            $members = $team->members()
                ->latest()
                ->get();
        } else {
            $company = $this->companies->accessible(
                $user,
                $data['company_id']
            );

            $members = $company->members()
                ->latest()
                ->get();
        }

        return $members;
    }

    public function update(User $user, array $data): User
    {
        $member = User::findOrFail(
            $data['user_id']
        );

        if (!empty($data['team_id'])) {
            $team = $this->teams->manageable(
                $user,
                $data['team_id']
            );

            $isMember = $team->members()
                ->where('_id', $member->id)
                ->exists();

            if (!$isMember) {
                throw ValidationException::withMessages([
                    'user_id' => [
                        'The selected user is not a member of this team.',
                    ],
                ]);
            }
        } else {
            $company = $this->companies->owned(
                $user,
                $data['company_id']
            );

            $isMember = $company->members()
                ->where('_id', $member->id)
                ->exists();

            if (!$isMember) {
                throw ValidationException::withMessages([
                    'user_id' => [
                        'The selected user is not a member of this company.',
                    ],
                ]);
            }
        }

        $updates = array_filter(
            [
                'name' => $data['name'] ?? null,
                'email' => $data['email'] ?? null,
            ],
            fn (mixed $value): bool => $value !== null
        );

        $member->update($updates);

        return $member->fresh();
    }

    public function delete(User $user, array $data): void
    {
        $member = User::findOrFail(
            $data['user_id']
        );

        if (!empty($data['team_id'])) {
            $team = $this->teams->manageable(
                $user,
                $data['team_id']
            );

            $companyOwnerId = (string) $team
                ->company
                ->owner_id;

            if ($companyOwnerId === (string) $member->id) {
                throw ValidationException::withMessages([
                    'user_id' => [
                        'Company owner cannot be removed from the team.',
                    ],
                ]);
            }

            $team->members()->detach(
                $member->id
            );
        } else {
            $company = $this->companies->owned(
                $user,
                $data['company_id']
            );

            if (
                (string) $company->owner_id
                === (string) $member->id
            ) {
                throw ValidationException::withMessages([
                    'user_id' => [
                        'Company owner cannot be removed.',
                    ],
                ]);
            }

            $company->members()->detach(
                $member->id
            );
        }
    }
}