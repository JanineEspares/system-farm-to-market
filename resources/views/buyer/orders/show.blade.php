@extends('layouts.app')

@section('title', 'Order Details')

@section('content')

<!-- Page Header -->
<div class="bg-gradient-to-r from-purple-600 to-purple-700 text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('buyer.orders.index') }}" class="text-purple-100 hover:text-white mb-4 inline-block">
            <i class="fas fa-arrow-left mr-2"></i> Back to Orders
        </a>
        <h1 class="text-3xl font-bold">
            Order #{{ str_pad($order->order_id, 6, '0', STR_PAD_LEFT) }}
        </h1>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Order Details -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Order Items -->
            <div class="bg-white rounded-xl shadow-soft p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-box-open mr-2 text-purple-600"></i>
                    Order Items
                </h2>

                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg">
                            @if($item->product->fruitBatch->images->count() > 0)
                                <img src="{{ asset('storage/' . $item->product->fruitBatch->images->first()->image_path) }}" 
                                     alt="Product" 
                                     class="w-24 h-24 rounded-lg object-cover">
                            @else
                                <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center text-4xl">
                                    🍎
                                </div>
                            @endif

                            <div class="flex-1">
                                <h3 class="font-bold text-lg text-gray-800">{{ $item->product->fruitBatch->fruitType->fruit_name }}</h3>
                                <p class="text-sm text-gray-600 mb-2">
                                    From {{ $item->product->fruitBatch->farm->location }}
                                </p>
                                <div class="flex items-center gap-4 text-sm">
                                    <span class="text-gray-600">
                                        Quantity: <strong class="text-gray-800">{{ number_format($item->quantity, 2) }} kg</strong>
                                    </span>
                                    <span class="text-gray-600">
                                        Price: <strong class="text-gray-800">₱{{ number_format($item->price_per_kg, 2) }}/kg</strong>
                                    </span>
                                </div>
                            </div>

                            <div class="text-right">
                                <p class="text-xs text-gray-500 mb-1">Subtotal</p>
                                <p class="text-2xl font-bold text-gray-800">₱{{ number_format($item->quantity * $item->price_per_kg, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Timeline -->
            <div class="bg-white rounded-xl shadow-soft p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-history mr-2 text-blue-600"></i>
                    Order Timeline
                </h2>

                <div class="space-y-4">
                    @foreach($order->statuses()->orderBy('updated_at', 'desc')->get() as $status)
                        @php
                            $statusColor = match($status->status) {
                                'Pending' => 'yellow',
                                'Confirmed' => 'blue',
                                'Processing' => 'indigo',
                                'Shipped' => 'purple',
                                'Delivered' => 'green',
                                'Cancelled' => 'red',
                                default => 'gray'
                            };
                            $statusIcon = match($status->status) {
                                'Pending' => 'clock',
                                'Confirmed' => 'check',
                                'Processing' => 'cog',
                                'Shipped' => 'truck',
                                'Delivered' => 'check-circle',
                                'Cancelled' => 'times-circle',
                                default => 'circle'
                            };
                        @endphp

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-{{ $statusColor }}-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-{{ $statusIcon }} text-{{ $statusColor }}-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $status->status }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($status->updated_at)->format('M d, Y - h:i A') }}
                                </p>
                                @if($status->remarks)
                                    <p class="text-sm text-gray-600 mt-1">{{ $status->remarks }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- Order Summary Sidebar -->
        <div class="space-y-6">
            
            <!-- Summary Card -->
            <div class="bg-white rounded-xl shadow-soft p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Order Summary</h2>

                <div class="space-y-3 mb-4 pb-4 border-b">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-semibold">₱{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Delivery Fee</span>
                        <span class="font-semibold">₱0.00</span>
                    </div>
                </div>

                <div class="flex justify-between text-lg font-bold text-gray-800">
                    <span>Total</span>
                    <span class="text-2xl text-primary-600">₱{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            <!-- Status Card -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-700 rounded-xl shadow-soft p-6 text-white">
                @php
                    $latestStatus = $order->statuses()->latest('updated_at')->first();
                @endphp

                <h3 class="text-lg font-bold mb-2">Current Status</h3>
                <p class="text-3xl font-bold mb-4">{{ $latestStatus?->status ?? 'Unknown' }}</p>

                @if($latestStatus?->status === 'Pending')
                    <p class="text-purple-100 text-sm mb-4">
                        Your order is pending farmer confirmation. You will be notified once confirmed.
                    </p>
                    <form action="{{ route('buyer.orders.cancel', $order->order_id) }}" 
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to cancel this order?')">
                        @csrf
                        <button type="submit" class="w-full bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white font-semibold py-2 px-4 rounded-lg transition">
                            <i class="fas fa-times mr-2"></i> Cancel Order
                        </button>
                    </form>
                @elseif($latestStatus?->status === 'Confirmed')
                    <p class="text-purple-100 text-sm">
                        Great! Your order has been confirmed and is being prepared.
                    </p>
                @elseif($latestStatus?->status === 'Shipped')
                    <p class="text-purple-100 text-sm">
                        Your order is on its way! Expected delivery soon.
                    </p>
                @elseif($latestStatus?->status === 'Delivered')
                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4">
                        <p class="text-purple-100 text-sm mb-2">
                            <i class="fas fa-check-circle mr-2"></i>
                            Order delivered successfully!
                        </p>
                    </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-xl shadow-soft p-6">
                <h3 class="font-bold text-gray-800 mb-3">Need Help?</h3>
                <div class="space-y-2">
                    <a href="#" class="block text-sm text-primary-600 hover:text-primary-700">
                        <i class="fas fa-question-circle mr-2"></i> Contact Support
                    </a>
                    <a href="#" class="block text-sm text-primary-600 hover:text-primary-700">
                        <i class="fas fa-comment-alt mr-2"></i> Message Farmer
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection