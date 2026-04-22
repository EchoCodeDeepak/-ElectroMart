@extends('seller.layout')

@section('title', 'Bank Details - Seller Dashboard')
@section('page-title', 'Bank Account Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Bank Account Information</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('seller.profile.update-bank-details') }}" method="POST">
                    @csrf
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Secure Storage:</strong> Your bank details are encrypted and stored securely.
                    </div>
                    
                    <div class="mb-3">
                        <label for="bank_account_holder" class="form-label">Account Holder Name</label>
                        <input type="text" class="form-control @error('bank_account_holder') is-invalid @enderror" 
                               id="bank_account_holder" name="bank_account_holder" 
                               value="{{ old('bank_account_holder', $seller->bank_account_holder) }}">
                        @error('bank_account_holder') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="bank_name" class="form-label">Bank Name</label>
                        <input type="text" class="form-control @error('bank_name') is-invalid @enderror" 
                               id="bank_name" name="bank_name" placeholder="e.g., HDFC Bank"
                               value="{{ old('bank_name', $seller->bank_name) }}">
                        @error('bank_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="bank_account_number" class="form-label">Account Number</label>
                        <input type="text" class="form-control @error('bank_account_number') is-invalid @enderror" 
                               id="bank_account_number" name="bank_account_number" placeholder="e.g., 1234567890"
                               value="{{ old('bank_account_number', $seller->bank_account_number) }}">
                        @error('bank_account_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="bank_ifsc_code" class="form-label">IFSC Code</label>
                        <input type="text" class="form-control @error('bank_ifsc_code') is-invalid @enderror" 
                               id="bank_ifsc_code" name="bank_ifsc_code" placeholder="e.g., HDFC0001234" maxlength="11"
                               value="{{ old('bank_ifsc_code', $seller->bank_ifsc_code) }}">
                        <small class="form-text text-muted">11 character alphanumeric code (e.g., HDFC0001234)</small>
                        @error('bank_ifsc_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Bank Details
                        </button>
                        <a href="{{ route('seller.profile.show') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Information</h5>
            </div>
            <div class="card-body">
                <h6>Why we need this?</h6>
                <p class="small text-muted">
                    Your bank details are required for processing withdrawal requests. All information is encrypted and stored securely.
                </p>
                
                <h6 class="mt-3">How to find IFSC?</h6>
                <p class="small text-muted">
                    You can find your bank's IFSC code on:
                    <br>• Your bank account statement
                    <br>• Your bank's official website
                    <br>• The back of your debit card
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
