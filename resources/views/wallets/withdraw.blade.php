<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold text-dark dark:text-light mb-0">
            {{ __('Withdraw Wallet') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <!-- Balance Status Banner -->
                <div class="card bg-light border-0 shadow-sm mb-4">
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <span class="text-secondary fw-semibold">
                            <i class="bi bi-wallet2 me-2"></i>Current Wallet Balance:
                        </span>
                        <span class="fs-5 fw-bold text-primary">
                            ${{ number_format($user->wallet_amount, 2) }}
                        </span>
                    </div>
                </div>

                <!-- Main Withdrawal Card -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-dark py-3">
                        <h5 class="card-title mb-0 fw-semibold">
                            <i class="bi bi-cash-stack me-2"></i>Withdraw Money From Wallet
                        </h5>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="{{ route('wallets.withdraw') }}" method="POST">
                            @method('PUT')
                            @csrf

                            <!-- Withdrawal Amount Input Group -->
                            <div class="mb-4">
                                <label for="amount" class="form-label fw-semibold text-secondary">
                                    Amount to Withdraw ($)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">$</span>
                                    <input 
                                        type="number" 
                                        step="0.01"
                                        min="1"
                                        max="{{ $user->wallet_amount }}"
                                        name="amount" 
                                        id="amount" 
                                        class="form-control form-control-lg @error('amount') is-invalid @enderror" 
                                        placeholder="0.00"
                                        value="{{ old('amount') }}"
                                        required
                                    >
                                    {{-- Fixed broken @errors directive to standard @error --}}
                                    @error('amount')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-text text-muted">
                                    Funds will be debited immediately from your wallet ledger balance.
                                </div>
                            </div>

                            <!-- Form Action Triggers -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-warning btn-lg shadow-sm fw-semibold">
                                    <i class="bi bi-box-arrow-up-right me-2"></i>Withdraw Money
                                </button>
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
