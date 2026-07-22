<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class CompanyService
{
    public function create(User $user, array $data): Company
    {
        $members = $data['member_ids'] ?? [];

        unset($data['member_ids']);

        $company = Company::create([
            ...$data,
            'owner_id' => (string) $user->id,
        ]);

        $memberIds = array_values(array_unique([
            ...$members,
            (string) $user->id,
        ]));

        $company->members()->sync($memberIds);

        return $company->fresh();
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
            $memberCompanyIds = $user->companies()
                ->pluck('_id')
                ->all();

            $result = Company::where(
                function ($query) use (
                    $user,
                    $memberCompanyIds
                ): void {
                    $query
                        ->where(
                            'owner_id',
                            (string) $user->id
                        )
                        ->orWhereIn(
                            '_id',
                            $memberCompanyIds
                        );
                }
            )
                ->latest()
                ->get();
        }

        return $result;
    }

    public function update(
        User $user,
        array $data
    ): Company {
        $company = $this->owned(
            $user,
            $data['id']
        );

        unset($data['id']);

        $members = $data['member_ids'] ?? null;

        unset($data['member_ids']);

        $company->update($data);

        if (is_array($members)) {
            $memberIds = array_values(array_unique([
                ...$members,
                (string) $user->id,
            ]));

            $company->members()->sync($memberIds);
        }

        return $company->fresh();
    }

    public function delete(User $user, string $id): void
    {
        $company = $this->owned(
            $user,
            $id
        );

        $company->delete();
    }

    public function accessible(
        User $user,
        string $id
    ): Company {
        $company = Company::findOrFail($id);

        $isOwner = (string) $company->owner_id
            === (string) $user->id;

        $isMember = $company->members()
            ->where('_id', $user->id)
            ->exists();

        if (!$isOwner && !$isMember) {
            throw new AccessDeniedHttpException(
                'Company access denied.'
            );
        }

        return $company;
    }

    public function owned(
        User $user,
        string $id
    ): Company {
        $company = Company::findOrFail($id);

        $isOwner = (string) $company->owner_id
            === (string) $user->id;

        if (!$isOwner) {
            throw new AccessDeniedHttpException(
                'Company owner access required.'
            );
        }

        return $company;
    }
}