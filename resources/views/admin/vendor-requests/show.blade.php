@extends('admin.layout')

@section('title', 'Vendor Request Details - Admin Dashboard')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Vendor Request Details</h1>
            <p class="text-gray-600">Review and manage vendor application</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.vendor-requests.index') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                <i class="fas fa-arrow-left mr-2"></i>Back to List
            </a>
        </div>
    </div>

    <!-- Status Badge -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                    <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center">
                        <i class="fas fa-user text-2xl text-gray-600"></i>
                    </div>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $vendorRequest->name }}</h2>
                    <p class="text-gray-600">{{ $vendorRequest->email }}</p>
                </div>
            </div>
            <div>
                {!! $vendorRequest->status_badge !!}
            </div>
        </div>
    </div>

    <!-- Request Details -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Personal Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
            <dl class="space-y-3">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                    <dd class="text-sm text-gray-900">{{ $vendorRequest->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email Address</dt>
                    <dd class="text-sm text-gray-900">{{ $vendorRequest->email }}</dd>
                </div>
                @if($vendorRequest->phone)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Phone Number</dt>
                        <dd class="text-sm text-gray-900">{{ $vendorRequest->phone }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-sm font-medium text-gray-500">Application Date</dt>
                    <dd class="text-sm text-gray-900">{{ $vendorRequest->created_at->format('F d, Y \a\t g:i A') }}</dd>
                </div>
                @if($vendorRequest->approved_at)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Processed Date</dt>
                        <dd class="text-sm text-gray-900">{{ $vendorRequest->approved_at->format('F d, Y \a\t g:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Processed By</dt>
                        <dd class="text-sm text-gray-900">{{ $vendorRequest->approver->name ?? 'Unknown' }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <!-- Business Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Business Information</h3>
            <dl class="space-y-3">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Shop/Brand Name</dt>
                    <dd class="text-sm text-gray-900">{{ $vendorRequest->shop_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Product Category</dt>
                    <dd class="text-sm text-gray-900">{{ $vendorRequest->product_category }}</dd>
                </div>
                @if($vendorRequest->message)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Business Description</dt>
                        <dd class="text-sm text-gray-900 bg-gray-50 p-3 rounded-md mt-1 whitespace-pre-wrap">{{ $vendorRequest->message }}</dd>
                    </div>
                @endif
            </dl>
        </div>
    </div>

    <!-- Admin Notes (if rejected) -->
    @if($vendorRequest->isRejected() && $vendorRequest->admin_notes)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 text-red-600">Rejection Reason</h3>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md">
                {{ $vendorRequest->admin_notes }}
            </div>
        </div>
    @endif

    <!-- Actions -->
    @if($vendorRequest->isPending())
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
            <div class="flex space-x-4">
                <form action="{{ route('admin.vendor-requests.approve', $vendorRequest) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500"
                            onclick="return confirm('Are you sure you want to approve this vendor request? The user will be granted seller privileges.')">
                        <i class="fas fa-check mr-2"></i>Approve Application
                    </button>
                </form>

                <button type="button" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500"
                        onclick="openRejectModal()">
                    <i class="fas fa-times mr-2"></i>Reject Application
                </button>
            </div>
        </div>
    @endif
</div>

<!-- Reject Modal -->
@if($vendorRequest->isPending())
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Reject Vendor Request</h3>
            <form action="{{ route('admin.vendor-requests.reject', $vendorRequest) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="admin_notes" class="block text-sm font-medium text-gray-700">Reason for Rejection *</label>
                    <textarea name="admin_notes" id="admin_notes" rows="4" required
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"
                              placeholder="Please provide a reason for rejecting this application..."></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeRejectModal()"
                            class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Reject Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
function openRejectModal() {
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectForm').reset();
}
</script>
@endsection