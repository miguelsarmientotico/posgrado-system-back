<?php

namespace App\Services;

use App\Enums\User\Role;
use App\Http\Data\UserData;
use App\Models\User;
use App\Models\UserUnit;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role as ModelsRole;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserService
{
    public function __construct(
        protected User $userRepository,
        protected UserUnit $userUnitRepository
    )
    {}

    public function findAll(ModelsRole $role): Collection {
        $query = $this->userRepository->query();
        $query = $query->with('roles');
        if ($role->name === Role::SUPERADMIN->value) {
            $query = $query->whereHas('roles', function($q) {
                $q->where('name', 'EscuelaAdmin');
            });
        }
        if ($role->name === Role::ESCUELA_ADMIN->value) {
            $query = $query->whereHas('roles', function($q) {
                $q->whereIn('name', ['EscuelaAdmin', 'UnidadAdmin']);
            });
        }
        if ($role->name === Role::ESCUELA_USER->value) {
            $query = $query->whereHas('roles', function($q) {
                $q->where('name', 'UnidadAdmin');
            });
        }
        if ($role->name === Role::UNIDAD_ADMIN->value) {
            $query = $query->whereHas('roles', function($q) {
                $q->where('name', 'UnidadUser');
            });
        }
        $users = $query->get()->each(function($user) {
            $user->append('role');
        });

        return $users;
    }

    public function findById(int $userId): User {
        return $this->userRepository->query()->findOrFail($userId);
    }

    public function create(UserData $userData): User {
        return $this->userRepository->createOrRestore($userData->toArray());
    }

    public function createWithRole(UserData $userData): User {
        $newUser = array_filter($userData->toArray(), fn ($v) => $v !== null);
        $user = User::where('email', $userData->email)->first();
        if (!$user) {
            $user = $this->userRepository->query()->create([
                'name' => $userData->name,
                'email' => $userData->email,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => Str::random(10),
            ]);
        }
        $user->syncRoles([$userData->role]);
        return $user;
    }

    public function createWithRoleOrUnit(UserData $userData): User {
        $newUser = array_filter($userData->toArray(), fn ($v) => $v !== null);
        $user = User::where('email', $userData->email)->first();
        if (!$user) {
            $user = $this->userRepository->createOrRestore($newUser);
        }
        $user->syncRoles([$userData->role]);
        if($userData->role === Role::UNIDAD_ADMIN) {
            $userUnit = UserUnit::where('user_id', $user->id)->first();
            if ($userUnit) {
                $userUnit->unit_id = $userData->unit_id;
                $userUnit->save();
            }
            else {
                UserUnit::createOrRestore([
                    'user_id' => $user->id,
                    'unit_id' => $userData->unit_id
                ]);
            }
        }
        return $user;
    }

    public function update(int $userId, UserData $userData): User {
        $user = $this->userRepository->query()->findOrFail($userId);
        $user->update($userData->toArray());
        return $user->fresh()->append('role');
    }

    public function delete(int $userId): void {
        $user = $this->userRepository->query()->findOrFail($userId);
        $user->delete();
    }

    public function deleteMultiple(UserData $userData): void {
        $this->userRepository->destroy($userData->ids);
    }
}
