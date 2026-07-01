<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold text-dark dark:text-light mb-0">
            {{ __('Add Wallet') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <!-- Bootstrap Card Container -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-wallet2 me-2"></i>Add / Deposit Money Into Wallet
                        </h5>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="{{ route('wallets.deposite') }}" method="POST">
                            @csrf

                            <!-- Amount Input Group -->
                            <div class="mb-4">
                                <label自动 for="amount" class="form-label font-weight-bold text-secondary">
                                    Deposit Amount ($)
                                </label自动>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input 
                                        type="number" 
                                        step="0.01"
                                        min="1"
                                        name="amount" 
                                        id="amount" 
                                        class="form-control form-control-lg @error('amount') is-invalid @enderror" 
                                        placeholder="0.00"
                                        value="{{ old('amount') }}"
                                        required
                                    >
                                    {{-- Bootstrap Validation Feedback Loop --}}
                                    @error('amount')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-text text-muted">
                                    Enter the exact amount you wish to add to your digital wallet.
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="bi bi-plus-circle me-2"></i>Add Money
                                </button>
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
