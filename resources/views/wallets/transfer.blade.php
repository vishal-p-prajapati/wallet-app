<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold text-dark dark:text-light mb-0">
            {{ __('Transfer Wallet') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <!-- Balance Status Banner -->
                <div class="card bg-light border-0 shadow-sm mb-4">
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <span class="text-secondary fw-semibold">
                            <i class="bi bi-wallet2 me-2"></i>Your Available Balance:
                        </span>
                        <span class="fs-5 fw-bold text-success">
                            ${{ number_format($user->wallet_amount, 2) }}
                        </span>
                    </div>
                </div>

                <!-- Main Transfer Card -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white py-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-send me-2"></i>Transfer Money From Wallet
                        </h5>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="{{ route('wallets.transfer') }}" method="POST">
                            @method('PUT')
                            @csrf

                            <!-- Receiver Dropdown Selection -->
                            <div class="mb-3">
                                <label for="receiver_id" class="form-label fw-semibold text-secondary">
                                    Select Recipient
                                </label>
                                <select 
                                    name="receiver_id" 
                                    id="receiver_id" 
                                    class="form-select form-select-lg @error('receiver_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="" disabled selected>Choose a user...</option>
                                    @foreach ($receivers as $receiver)
                                        <option value="{{ $receiver->id }}" {{ old('receiver_id') == $receiver->id ? 'selected' : '' }}>
                                            {{ $receiver->name }}
                                        </option>
                                    @endforeach
                                </select>
                                
                                {{-- Fixed validation syntax --}}
                                @error('receiver_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Transfer Amount Input -->
                            <div class="mb-4">
                                <label for="amount" class="form-label fw-semibold text-secondary">
                                    Transfer Amount ($)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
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
                                    @error('amount')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-text text-muted">
                                    Ensure you do not exceed your current active balance limit.
                                </div>
                            </div>

                            <!-- Action Buttons Grid -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-dark btn-lg shadow-sm">
                                    <i class="bi bi-arrow-right-circle me-2"></i>Transfer Money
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
