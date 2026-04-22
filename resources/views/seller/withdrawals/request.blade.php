@extends('seller.layout')

@section('title', 'Request Withdrawal - Seller Dashboard')
@section('page-title', 'Request Withdrawal')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('seller.withdrawals.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label"><strong>Available Balance</strong></label>
                        <div class="alert alert-info">
                            <h4 class="text-success">₹{{ number_format($availableBalance, 2) }}</h4>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="amount" class="form-label">Withdrawal Amount (₹) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('amount') is-invalid @enderror" id="amount" 
                               name="amount" step="1" placeholder="Minimum ₹100" value="{{ old('amount') }}">
                        <small class="form-text text-muted">Minimum withdrawal: ₹100 | Maximum: ₹{{ number_format($availableBalance, 2) }}</small>
                        @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="withdrawal_method" class="form-label">Withdrawal Method <span class="text-danger">*</span></label>
                        <select class="form-select @error('withdrawal_method') is-invalid @enderror" id="withdrawal_method" name="withdrawal_method">
                            <option value="">Select Method</option>
                            <option value="bank_transfer" @if(old('withdrawal_method') === 'bank_transfer') selected @endif>Bank Transfer</option>
                            <option value="upi" @if(old('withdrawal_method') === 'upi') selected @endif>UPI</option>
                        </select>
                        @error('withdrawal_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <h6 class="mt-4 mb-3"><strong>Bank Details</strong></h6>
                    
                    <div class="mb-3">
                        <label for="bank_account_holder" class="form-label">Account Holder Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('bank_account_holder') is-invalid @enderror" 
                               id="bank_account_holder" name="bank_account_holder" value="{{ old('bank_account_holder') }}">
                        @error('bank_account_holder') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="bank_name" class="form-label">Bank Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('bank_name') is-invalid @enderror" 
                               id="bank_name" name="bank_name" placeholder="e.g., HDFC Bank" value="{{ old('bank_name') }}">
                        @error('bank_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="bank_account_number" class="form-label">Account Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('bank_account_number') is-invalid @enderror" 
                               id="bank_account_number" name="bank_account_number" placeholder="e.g., 1234567890" value="{{ old('bank_account_number') }}">
                        @error('bank_account_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="bank_ifsc_code" class="form-label">IFSC Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('bank_ifsc_code') is-invalid @enderror" 
                               id="bank_ifsc_code" name="bank_ifsc_code" placeholder="e.g., HDFC0001234" value="{{ old('bank_ifsc_code') }}" maxlength="11">
                        <small class="form-text text-muted">11 character code (e.g., HDFC0001234)</small>
                        @error('bank_ifsc_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Important:</strong> Please verify all bank details carefully. Withdrawals cannot be reversed once processed.
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-check"></i> Request Withdrawal
                        </button>
                        <a href="{{ route('seller.withdrawals.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">How it works</h5>
            </div>
            <div class="card-body">
                <ol class="small">
                    <li>Submit your withdrawal request</li>
                    <li>Our team verifies your bank details</li>
                    <li>We process the transfer (1-3 business days)</li>
                    <li>Amount credited to your bank account</li>
                </ol>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Charges</h5>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-0">
                    💰 No processing charges<br>
                    🏦 Direct to your bank account<br>
                    ⏱️ 1-3 business days<br>
                    ✅ 100% secure
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
