<?php

namespace App\Policies;

use App\Models\Permintaan;
use App\Models\User;

class PermintaanPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // daftar sudah difilter lewat scope untuk()
    }

    public function view(User $user, Permintaan $p): bool
    {
        return match ($user->peran) {
            'admin'     => true,
            'developer' => $p->developer_id === $user->id,
            'operator'  => $p->perangkat_daerah_id === $user->perangkat_daerah_id,
            default     => false,
        };
    }

    public function create(User $user): bool
    {
        return $user->isOperator() && $user->perangkat_daerah_id !== null;
    }

    // operator: hanya miliknya sendiri dan selama masih Diajukan
    public function update(User $user, Permintaan $p): bool
    {
        return $user->isOperator()
            && $p->pemohon_id === $user->id
            && $p->status === 'diajukan';
    }

    public function delete(User $user, Permintaan $p): bool
    {
        return $this->update($user, $p);
    }
}
