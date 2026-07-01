<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    public function retrieve(
        string $method,
        array $select = ['id', 'name', 'email', 'wallet_amount', 'last_transaction_at'],
        ?int $id = null,
        ?int $exceptId = null,
    ) {
        $user = User::select($select)
            ->when(filled($id), function ($query) use ($id) {
                $query->whereId($id);
            })
            ->when(filled($exceptId), function ($query) use ($exceptId) {
                $query->where('id', '!=', $exceptId);
            });

        return $user->$method();
    }
}
