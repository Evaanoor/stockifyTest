<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Interfaces\UserRepositoryInterface; 

class UserRepository implements UserRepositoryInterface
{
    public function count(): int
    {
        return User::count();
    }
    public function getAll(): Collection
    {
        return User::all();
    }
    
    public function create(array $data): User
    {
        // Enkripsi password sebelum disimpan ke database
        $data['password'] = Hash::make($data['password']);
        return User::create($data);
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }
    
    public function update(int $id, array $data): bool
    {
        $user = $this->findById($id);

        // Jika ada password baru, enkripsi sebelum diupdate
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        if ($user) {
            return $user->update($data);
        }
        return false;
    }
    
    public function delete(int $id): bool
    {
        return (bool) User::destroy($id);
    }
}