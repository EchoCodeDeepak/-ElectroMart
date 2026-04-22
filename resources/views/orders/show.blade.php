@extends('layouts.app')

@section('title', 'Track Order #' . $order->id . ' - ElectroMart')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex items-center text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('orders.index') }}" class="text-gray-500 hover:text-secondary">My Orders</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800 font-medium">Order #{{ $order->id }}</span>
        </nav>
    </div>
</div>

<!-- Order Tracking Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Track Your Order</h1>
                <p class="text-gray-600 mt-2">Order #{{ $order->id }} • Placed on {{ $order->created_at->format('M d, Y') }}</p>
            </div>
            <div class="mt-4 lg:mt-0 flex gap-3">
                @if($order->canCancel())
                <button onclick="openCancelModal()" class="px-6 py-2.5 border-2 border-red-500 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition font-medium">
                    <i class="fas fa-times-circle mr-2"></i>Cancel Order
                </button>
                @endif
                @if($order->canReturn())
                <button onclick="openReturnModal()" class="px-6 py-2.5 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition font-medium">
                    <i class="fas fa-undo mr-2"></i>Return Order
                </button>
                @endif
            </div>
        </div>

        <!-- Status Alert -->
        @if($order->status !== 'cancelled' && $order->status !== 'returned')
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl p-6 mb-8 text-white">
            <div class="flex items-start gap-4">
                <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-truck text-2xl"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-bold mb-1">{{ $order->status_message }}</h3>
                    <p class="opacity-90">Expected delivery by <span class="font-semibold">{{ $order->estimated_delivery_date }}</span></p>
                </div>
            </div>
        </div>
        @elseif($order->status === 'cancelled')
        <div class="bg-red-500 rounded-2xl p-6 mb-8 text-white">
            <div class="flex items-center gap-4">
                <i class="fas fa-times-circle text-3xl"></i>
                <div>
                    <h3 class="text-xl font-bold">Order Cancelled</h3>
                    <p class="opacity-90">This order has been cancelled.</p>
                </div>
            </div>
        </div>
        @elseif($order->status === 'returned')
        <div class="bg-yellow-500 rounded-2xl p-6 mb-8 text-white">
            <div class="flex items-center gap-4">
                <i class="fas fa-undo text-3xl"></i>
                <div>
                    <h3 class="text-xl font-bold">Return Initiated</h3>
                    <p class="opacity-90">Return request has been submitted for this order.</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Order Progress Steps -->
        @if($order->status !== 'cancelled' && $order->status !== 'returned')
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
            <h2 class="text-lg font-bold text-gray-800 mb-6">Order Progress</h2>

            <!-- Progress Bar -->
            <div class="relative mb-8">
                <div class="absolute top-1/2 left-0 right-0 h-1 bg-gray-200 -translate-y-1/2 rounded-full"></div>
                <div class="absolute top-1/2 left-0 h-1 bg-gradient-to-r from-green-400 to-green-500 -translate-y-1/2 rounded-full transition-all duration-500" style="width: {{ $order->delivery_progress }}%"></div>

                <!-- Steps -->
                <div class="relative flex justify-between">
                    @php
                    $steps = [
                    ['key' => 'placed', 'name' => 'Placed', 'icon' => 'fa-shopping-cart'],
                    ['key' => 'confirmed', 'name' => 'Confirmed', 'icon' => 'fa-check-circle'],
                    ['key' => 'packed', 'name' => 'Packed', 'icon' => 'fa-box'],
                    ['key' => 'shipped', 'name' => 'Shipped', 'icon' => 'fa-truck'],
                    ['key' => 'out_for_delivery', 'name' => 'Out for Delivery', 'icon' => 'fa-shipping-fast'],
                    ['key' => 'delivered', 'name' => 'Delivered', 'icon' => 'fa-home'],
                    ];
                    @endphp

                    @foreach($steps as $index => $step)
                    @php
                    $stepNumber = $index + 1;
                    $isCompleted = $order->current_step >= $stepNumber;
                    $isCurrent = $order->current_step == $stepNumber;
                    @endphp
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 xl:w-12 xl:h-12 rounded-full flex items-center justify-center z-10 transition-all duration-300
                            {{ $isCompleted ? 'bg-green-500 text-white' : ($isCurrent ? 'bg-secondary text-white ring-4 ring-secondary/30' : 'bg-gray-200 text-gray-400') }}">
                            <i class="fas {{ $step['icon'] }} {{ $isCurrent ? 'animate-pulse' : '' }}"></i>
                        </div>
                        <span class="mt-2 text-xs xl:text-sm font-medium text-center {{ $isCompleted ? 'text-green-600' : ($isCurrent ? 'text-secondary' : 'text-gray-400') }}">
                            {{ $step['name'] }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Items -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Products -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-800">Order Items</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($order->orderItems as $item)
                        <div class="p-6 flex gap-4">
                            <div class="w-20 h-20 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                                @if($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <i class="fas fa-image text-2xl"></i>
                                </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-gray-800 truncate">{{ $item->product->name ?? 'Product' }}</h3>
                                <p class="text-gray-500 text-sm mt-1">Qty: {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</p>
                                <p class="font-bold text-gray-900 mt-2">₹{{ number_format($item->price * $item->quantity, 2) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-100">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Total</span>
                            <span class="text-2xl font-bold text-gray-900">₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-6">Order Timeline</h2>

                    <div class="relative">
                        <!-- Timeline Line -->
                        <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200"></div>

                        <div class="space-y-6">
                            @foreach($order->statusHistory as $history)
                            <div class="relative flex gap-4">
                                <!-- Timeline Dot -->
                                <div class="relative z-10 w-8 h-8 rounded-full {{ $history->color_class }} flex items-center justify-center flex-shrink-0">
                                    <i class="fas {{ $history->icon }} text-sm"></i>
                                </div>

                                <!-- Content -->
                                <div class="flex-1 pb-6 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <h4 class="font-semibold text-gray-800">{{ $history->status_name }}</h4>
                                            @if($history->message)
                                            <p class="text-gray-600 mt-1">{{ $history->message }}</p>
                                            @endif
                                            @if($history->description)
                                            <p class="text-sm text-gray-500 mt-1 italic">{{ $history->description }}</p>
                                            @endif
                                            @if($history->location)
                                            <p class="text-sm text-gray-400 mt-1">
                                                <i class="fas fa-map-marker-alt mr-1"></i>{{ $history->location }}
                                            </p>
                                            @endif
                                        </div>
                                        <span class="text-sm text-gray-400 whitespace-nowrap">{{ $history->created_at->format('M d, Y h:i A') }}</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            <!-- Initial Order -->
                            <div class="relative flex gap-4">
                                <div class="relative z-10 w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-shopping-cart text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-800">Order Placed</h4>
                                    <p class="text-gray-600 mt-1">Your order was successfully placed.</p>
                                    <span class="text-sm text-gray-400">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Order Info -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Order Information</h2>

                    <div class="space-y-4">
                        <div>
                            <span class="text-gray-500 text-sm">Order ID</span>
                            <p class="font-semibold text-gray-900">#{{ $order->id }}</p>
                        </div>

                        @if($order->invoice_number)
                        <div>
                            <span class="text-gray-500 text-sm">Invoice Number</span>
                            <p class="font-semibold text-gray-900">{{ $order->invoice_number }}</p>
                        </div>
                        @endif

                        @if($order->tracking_number)
                        <div>
                            <span class="text-gray-500 text-sm">Tracking Number</span>
                            <p class="font-semibold text-gray-900">{{ $order->tracking_number }}</p>
                        </div>
                        @endif

                        <div>
                            <span class="text-gray-500 text-sm">Order Date</span>
                            <p class="font-semibold text-gray-900">{{ $order->created_at->format('M d, Y, h:i A') }}</p>
                        </div>

                        <div>
                            <span class="text-gray-500 text-sm">Payment Method</span>
                            <p class="font-semibold text-gray-900 capitalize">{{ $order->payment->payment_method ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <span class="text-gray-500 text-sm">Order Status</span>
                            <p>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                    @if($order->status === 'delivered') bg-green-100 text-green-800
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                    @elseif($order->status === 'returned') bg-yellow-100 text-yellow-800
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Delivery Address</h2>

                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-secondary"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                            <p class="text-gray-600 text-sm mt-1">
                                {{ $order->shipping_address ?? 'No shipping address provided' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Shipping Info -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Shipping Method</h2>

                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-truck text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $order->shipping_method ?? 'Standard Delivery' }}</p>
                            <p class="text-gray-500 text-sm">Expected by {{ $order->estimated_delivery_date }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cancel Modal -->
<div id="cancel-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-900">Cancel Order</h3>
            <button onclick="closeCancelModal()" class="p-2 text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <p class="text-gray-600 mb-4">Are you sure you want to cancel this order? This action cannot be undone.</p>
        <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Reason for cancellation</label>
                <textarea name="cancel_reason" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary" placeholder="Please provide a reason..." required></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeCancelModal()" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">Keep Order</button>
                <button type="submit" class="flex-1 px-4 py-2.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-medium">Cancel Order</button>
            </div>
        </form>
    </div>
</div>

<!-- Return Modal -->
<div id="return-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-900">Return Order</h3>
            <button onclick="closeReturnModal()" class="p-2 text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <p class="text-gray-600 mb-4">Please provide a reason for returning this order.</p>
        <form action="{{ route('orders.return', $order->id) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Reason for return</label>
                <textarea name="return_reason" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary focus:border-secondary" placeholder="Describe the issue..." required></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeReturnModal()" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">Cancel</button>
                <button type="submit" class="flex-1 px-4 py-2.5 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition font-medium">Submit Return</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCancelModal() {
        document.getElementById('cancel-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeCancelModal() {
        document.getElementById('cancel-modal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    function openReturnModal() {
        document.getElementById('return-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeReturnModal() {
        document.getElementById('return-modal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    // Close modals on backdrop click
    ['cancel-modal', 'return-modal'].forEach(id => {
        document.getElementById(id)?.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
                document.body.style.overflow = '';
            }
        });
    });
</script>
@endsection