<?php

namespace App\Services;

use App\Models\User;
use App\Models\WalletHistory;
use App\Notifications\TranferAmountNotification;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletService
{
    public function retrieve(
        string $method,
        array $select = ['*'],
        array $selectReceiver = ['*'],
        ?int $userId = null,
        bool $withReceiver = false,
        bool $latest = true
    ) {
        $walletHistory = WalletHistory::select($select)
            ->when(filled($userId), function ($query) use ($userId) {
                $query->where(function ($query) use ($userId) {
                    $query->where('depositor_id', $userId)
                        ->orWhere('receiver_id', $userId);
                });
            })
            ->when($withReceiver, function ($query) use ($selectReceiver) {
                $query->with('receiver', function ($query) use ($selectReceiver) {
                    $query->select($selectReceiver);
                });
            })
            ->when($latest, function ($query) {
                $query->latest();
            });

        return $walletHistory->$method();
    }

    public function deposite(
        User $user,
        Request $request
    ): User {
        $validated = $request->all();
        $amount = $validated['amount'] ?? 0;
        $currentWalletAmount = $user->wallet_amount ?? 0;
        $walletAmount = $currentWalletAmount + $amount;

        $user = DB::transaction(function () use ($user, $walletAmount, $amount) {
            $user->update([
                'wallet_amount' => $walletAmount,
                'last_transaction_at' => now(),
            ]);

            WalletHistory::create([
                'depositor_id' => $user->id,
                'receiver_id' => $user->id,
                'type' => 'deposite',
                'amount' => $amount,
            ]);

            return $user;
        });

        return $user;
    }

    public function canWithdraw(User $user, int $amount): bool
    {
        return $amount <= $user->wallet_amount;
    }

    public function withdraw(
        User $user,
        Request $request
    ) {
        $validated = $request->all();
        $amount = $validated['amount'] ?? 0;
        $canWithdraw = $this->canWithdraw(user: $user, amount: $amount);

        if (! $canWithdraw) {
            throw new Exception('You can not able to withdraw your amount.');
        }

        $remaingAmount = $user->wallet_amount - $amount;

        if ($remaingAmount < 0) {
            throw new Exception('The wallet amount should not go below 0');
        }

        $user = DB::transaction(function () use ($user, $remaingAmount, $amount) {

            $user->update([
                'wallet_amount' => $remaingAmount,
                'last_transaction_at' => now(),
            ]);

            WalletHistory::create([
                'depositor_id' => $user->id,
                'receiver_id' => $user->id,
                'type' => 'withdraw',
                'amount' => $amount,
            ]);

            return $user;
        });

        return $user;
    }

    public function canTransfer(User $user, int $amount): bool
    {
        return $amount <= $user->wallet_amount;
    }

    public function transfer(
        User $user,
        User $receiver,
        Request $request
    ) {
        $validated = $request->all();
        $amount = $validated['amount'] ?? 0;
        $canTransfer = $this->canTransfer(user: $user, amount: $amount);

        if (! $canTransfer) {
            throw new Exception('You can not able to transfer your amount.');
        }

        $remaingAmountOfSender = $user->wallet_amount - $amount;
        $currentWalletAmountOfReceiver = $receiver->wallet_amount ?? 0;
        $walletAmountOfReveiver = $currentWalletAmountOfReceiver + $amount;

        if ($remaingAmountOfSender < 0) {
            throw new Exception('The wallet amount should not go below 0');
        }

        $history = DB::transaction(function () use ($user, $receiver, $remaingAmountOfSender, $walletAmountOfReveiver, $amount) {

            $user->update([
                'wallet_amount' => $remaingAmountOfSender,
                'last_transaction_at' => now(),
            ]);

            $receiver->update([
                'wallet_amount' => $walletAmountOfReveiver,
                'last_transaction_at' => now(),
            ]);

            return WalletHistory::create([
                'depositor_id' => $user->id,
                'receiver_id' => $receiver->id,
                'type' => 'transfer',
                'amount' => $amount,
            ]);
        });

        $user->notify(new TranferAmountNotification($history));
        $receiver->notify(new TranferAmountNotification($history));

        return $user;
    }
}
