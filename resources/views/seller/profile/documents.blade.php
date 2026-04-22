@extends('seller.layout')

@section('title', 'Documents - Seller Dashboard')
@section('page-title', 'Verification Documents')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Upload Documents</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('seller.profile.upload-document') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="document_type" class="form-label">Document Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('document_type') is-invalid @enderror" id="document_type" name="document_type">
                            <option value="">Select Document Type</option>
                            <option value="pan" @if(old('document_type') === 'pan') selected @endif>PAN Card</option>
                            <option value="aadhaar" @if(old('document_type') === 'aadhaar') selected @endif>Aadhaar Card</option>
                            <option value="gst" @if(old('document_type') === 'gst') selected @endif>GST Certificate</option>
                            <option value="business_license" @if(old('document_type') === 'business_license') selected @endif>Business License</option>
                        </select>
                        @error('document_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="document_number" class="form-label">Document Number</label>
                        <input type="text" class="form-control @error('document_number') is-invalid @enderror" 
                               id="document_number" name="document_number" value="{{ old('document_number') }}" 
                               placeholder="e.g., AAAPB1234H">
                        @error('document_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="document_file" class="form-label">Upload Document <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('document_file') is-invalid @enderror" 
                               id="document_file" name="document_file" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="form-text text-muted">Max 10MB. Formats: PDF, JPG, PNG</small>
                        @error('document_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload Document
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Requirements</h5>
            </div>
            <div class="card-body">
                <h6>Important:</h6>
                <ul class="small">
                    <li>Upload clear, legible documents</li>
                    <li>File size max 10MB</li>
                    <li>Acceptable formats: PDF, JPG, PNG</li>
                    <li>All details must be clearly visible</li>
                    <li>Documents must be current/valid</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Documents List -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Your Documents</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Document Type</th>
                            <th>Document Number</th>
                            <th>Status</th>
                            <th>Uploaded Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $document)
                            <tr>
                                <td>
                                    <strong>{{ ucfirst(str_replace('_', ' ', $document->document_type)) }}</strong>
                                </td>
                                <td>{{ $document->document_number ?? 'N/A' }}</td>
                                <td>
                                    @if($document->is_verified)
                                        <span class="badge bg-success"><i class="fas fa-check"></i> Verified</span>
                                    @else
                                        <span class="badge bg-warning"><i class="fas fa-hourglass"></i> Pending</span>
                                    @endif
                                </td>
                                <td>{{ $document->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ asset('storage/' . $document->document_path) }}" 
                                       class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <form action="{{ route('seller.profile.delete-document', $document) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this document?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No documents uploaded yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
