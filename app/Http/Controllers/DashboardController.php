<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Services\WalletService;

class DashboardController extends Controller
{
    public function __construct(
        protected UserService $userService,
        protected WalletService $walletService
    ) {}

    public function dashboard()
    {
        $user = $this->userService->retrieve(
            method: 'firstOrFail',
            id: auth()->user()->id,
        );

        $histories = $this->walletService->retrieve(
            method: 'get',
            userId: $user->id,
            withReceiver: true
        );

        return view('dashboard', compact('user', 'histories'));
    }
}
