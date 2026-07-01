<?php

namespace App\Http\Controllers;

use App\Http\Requests\Wallet\DepositeRequest;
use App\Http\Requests\Wallet\TransferRequest;
use App\Http\Requests\Wallet\WithdrawRequest;
use App\Services\UserService;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService,
        protected UserService $userService
    ) {}

    public function add(): View
    {
        return view('wallets.add');
    }

    public function deposite(DepositeRequest $request)
    {
        $user = $request->user();

        $this->walletService->deposite(
            user: $user,
            request: $request
        );

        return redirect()->route('dashboard');
    }

    public function show(Request $request): View
    {
        $user = $request->user();

        return view('wallets.withdraw', compact('user'));
    }

    public function withdraw(WithdrawRequest $request)
    {
        $user = $request->user();

        $canWithdraw = $this->walletService->canWithdraw(user: $user, amount: $request->amount);

        if (! $canWithdraw) {
            Log::error('Can Not Able To Withdraw', [
                'user_id' => $user->id,
                'amount' => $request->amount,
            ]);

            return redirect()->route('dashboard');
        }

        $this->walletService->withdraw(
            user: $user,
            request: $request
        );

        return redirect()->route('dashboard');
    }

    public function transferShow(Request $request): View
    {
        $user = $request->user();

        $receivers = $this->userService->retrieve(
            method: 'get',
            exceptId: $user->id,
        );

        return view('wallets.transfer', compact('user', 'receivers'));
    }

    public function transfer(TransferRequest $request)
    {
        $user = $request->user();

        $canTransfer = $this->walletService->canTransfer(user: $user, amount: $request->amount);

        $receiver = $this->userService->retrieve(
            method: 'firstOrFail',
            id: $request->receiver_id
        );

        if (! $canTransfer) {
            Log::error('Can Not Able To Transfer', [
                'sender_id' => $user->id,
                'receiber_id' => $receiver->id,
                'amount' => $request->amount,
            ]);

            return redirect()->route('dashboard');
        }

        $this->walletService->transfer(
            user: $user,
            receiver: $receiver,
            request: $request
        );

        return redirect()->route('dashboard');
    }
}
