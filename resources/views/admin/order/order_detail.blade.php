@extends('layouts.app')
@section('title', 'Order Details')
@section('style')
@section('add_order_nav', 'active')
@section('add_order_nav_open', 'menu-open')
@section('add_order_nav_index', 'active')
@section('title', 'All Orders')
<style>
    :root {
        --primary-color: #2c2c2c;
        --success-color: #2c2c2c;
        --warning-color: #2c2c2c;
        --danger-color: #2c2c2c;
        --dark-color: #2c2c2c;
        --light-bg: #2c2c2c;
        --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        --border-radius: 12px;
    }

    .info-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: var(--card-shadow);
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: #2c2c2c;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .info-card h5 {
        color: var(--dark-color);
        margin-bottom: 20px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.2rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #f8f9fa;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #6c757d;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .info-value {
        color: var(--dark-color);
        font-weight: 700;
        text-align: right;
        max-width: 60%;
        word-break: break-word;
    }

    .status-badge {
        padding: 8px 20px;
        border-radius: 25px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-block;
        margin-bottom: 15px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .status-completed {
        background: #2c2c2c;
        color: white;
    }

    .status-pending {
        background: #ff9ff3;
        color: white;
    }

    .status-picked_up {
        background: #ffa726;
        color: white;
    }

    .status-assigned {
        background: #667eea;
        color: white;
    }

    .badge {
        font-size: 0.75rem;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
    }

    .badge-success {
        background: #00d2d3;
        color: white;
    }

    .badge-warning {
        background: #ff9ff3;
        color: white;
    }

    .btn-action {
        margin: 5px;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .order-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px;
        border-radius: var(--border-radius);
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .order-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(50px, -50px);
    }

    .order-id {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        position: relative;
        z-index: 2;
    }

    .total-amount {
        font-size: 2rem;
        font-weight: 800;
        margin: 0;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        position: relative;
        z-index: 2;
    }

    .driver-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: none;
        border-radius: var(--border-radius);
        padding: 25px;
        text-align: center;
        position: relative;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .driver-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        color: white;
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3);
        overflow: hidden;
    }

    .driver-avatar img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .progress-timeline {
        position: relative;
        padding: 20px 0;
    }

    .timeline-item {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
        position: relative;
    }

    .timeline-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 10px;
        top: 30px;
        width: 2px;
        height: 40px;
        background: #e9ecef;
        z-index: -1;
    }

    .timeline-dot {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        margin-right: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: bold;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        z-index: 1;
    }

    .timeline-dot.completed {
        background: #00d2d3;
        color: white;
    }

    .timeline-dot.current {
        background: #667eea;
        color: white;
        animation: pulse 2s infinite;
    }

    .timeline-dot.pending {
        background: #e9ecef;
        color: #6c757d;
    }

    .timeline-content h6 {
        margin: 0 0 5px 0;
        color: var(--dark-color);
        font-weight: 700;
    }

    .timeline-content small {
        color: #6c757d;
    }

    .image-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
    }

    .image-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
        transition: transform 0.3s ease;
    }

    .image-item:hover {
        transform: scale(1.05);
    }

    .image-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
    }

    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
    }

    .icon-success {
        background: rgba(0, 210, 211, 0.1);
        color: #00d2d3;
    }

    .icon-warning {
        background: rgba(255, 159, 243, 0.1);
        color: #ff9ff3;
    }

    .icon-info {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
    }

    .icon-primary {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
    }

    .special-instructions {
        background: rgba(102, 126, 234, 0.05);
        border-left: 4px solid #667eea;
        padding: 15px;
        margin-top: 15px;
        border-radius: 5px;
    }

    .special-instructions h6 {
        color: #667eea;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .no-data {
        color: #6c757d;
        font-style: italic;
    }

    .driver-info-stats {
        display: flex;
        justify-content: space-around;
        text-align: center;
        margin-top: 20px;
    }

    .driver-stat {
        flex: 1;
    }

    .driver-stat small {
        color: #6c757d;
        font-weight: 500;
        display: block;
        margin-bottom: 2px;
    }

    .driver-stat strong {
        color: var(--dark-color);
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        .order-header {
            padding: 25px;
            text-align: center;
        }
        
        .order-id {
            font-size: 2rem;
        }
        
        .driver-info-stats {
            flex-direction: column;
            gap: 10px;
        }

        .info-value {
            max-width: 50%;
            font-size: 0.85rem;
        }
    }

    .fade-in {
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection

@section('content')
<div class="wrapper">
    <div class="container-fluid">
        <!-- Order Header -->
        <div class="order-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="order-id">Order #{{ $order->id }}</div>
                    <div class="mb-2">
                        <span class="status-badge status-{{ strtolower($order->status) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <p class="mb-0 opacity-75">Created: {{ $order->created_at->format('M d, Y h:i A') }}</p>
                </div>
                <div class="col-md-4 text-right">
                    <h3 class="mb-0">{{ env('CURRENCY') }}{{ number_format($order->total, 2) }}</h3>
                    <small class="opacity-75">Total Amount</small>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-md-6">
                <!-- Collection Info -->
                <div class="info-card">
                    <h5>
                        <i class="fas fa-map-marker-alt text-success"></i>
                        Collection Info
                        <span class="badge badge-success ml-auto">Done</span>
                    </h5>
                    
                    <div class="info-row">
                        <span class="info-label">Phone:</span>
                        <span class="info-value">{{ $order->pickup_contact_phone ?? 'No phone provided.' }}</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Address:</span>
                        <span class="info-value">{{ $order->pickup_address }}</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Collection Time:</span>
                        <span class="info-value">
                            {{ $order->picked_at ? $order->picked_at->format('M d, Y') : 'No Date.' }}
                        </span>
                    </div>
                </div>

                <!-- Package Info -->
                <div class="info-card">
                    <h5>
                        <i class="fas fa-box text-info"></i>
                        Package Info
                    </h5>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="info-row">
                                <span class="info-label">Weight:</span>
                                <span class="info-value">{{ $order->weight ?? 'Not specified' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Volume:</span>
                                <span class="info-value">{{ $order->qty ?? 'No volume' }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-row">
                                <span class="info-label">Category:</span>
                                <span class="info-value">{{ $order->category ?? 'Not specified' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Description:</span>
                                <span class="info-value">{{ $order->package_description ?? 'No description' }}</span>
                            </div>
                        </div>
                    </div>

                    @if($order->special_instructions)
                    <div class="special-instructions">
                        <h6><i class="fas fa-exclamation-circle me-2"></i>Special Instructions</h6>
                        <p class="mb-0">{{ $order->special_instructions }}</p>
                    </div>
                    @endif
                </div>


                <div class="info-card">
                    <h5>
                        <i class="fas fa-box text-info"></i>
                        Payment Calculation
                    </h5>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="info-row">
                                <span class="info-label">Admin Commission:</span>
                                <span class="info-value">{{ $order->payment->admin_commission ?? 'Not specified' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Driver Amount:</span>
                                <span class="info-value">{{ $order->payment->driver_amount ?? 'No volume' }}</span>
                            </div>
                        </div>
                        {{-- <div class="col-6">
                            <div class="info-row">
                                <span class="info-label">Category:</span>
                                <span class="info-value">{{ $order->category ?? 'Not specified' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Description:</span>
                                <span class="info-value">{{ $order->package_description ?? 'No description' }}</span>
                            </div>
                        </div> --}}
                    </div>

                    @if($order->special_instructions)
                    <div class="special-instructions">
                        <h6><i class="fas fa-exclamation-circle me-2"></i>Special Instructions</h6>
                        <p class="mb-0">{{ $order->special_instructions }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">
                <!-- Delivery Info -->
                <div class="info-card">
                    <h5>
                        <i class="fas fa-map-marker-alt text-warning"></i>
                        Delivery Info
                        <span class="badge badge-warning ml-auto">Destination</span>
                    </h5>
                    
                    <div class="info-row">
                        <span class="info-label">Phone:</span>
                        <span class="info-value">{{ $order->delivery_contact_phone ?? 'No phone provided.' }}</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Address:</span>
                        <span class="info-value">{{ $order->delivery_address }}</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Delivery Time:</span>
                        <span class="info-value">
                            {{ $order->delivered_at ? $order->delivered_at->format('M d, Y') : 'No Date.' }}
                        </span>
                    </div>
                </div>

                <!-- Driver Info -->
                @if($order->driver)
                <div class="info-card">
                    <h5>
                        <i class="fas fa-user text-primary"></i>
                        Driver Info
                    </h5>
                    
                    <div class="driver-card">
                        <div class="driver-avatar">
                            @if($order->driver->avatar)
                                <img src="{{ $order->driver->avatar }}" alt="Driver">
                            @else
                                <i class="fas fa-user"></i>
                            @endif
                        </div>
                        <h6 class="mb-1">{{ $order->driver->name }}</h6>
                        <p class="text-muted mb-2">Driver ID: {{ $order->driver->id }}</p>
                        
                        <div class="row text-center driver-info-stats">
                            <div class="col-3 driver-stat">
                                <small class="text-muted">Driver Name</small><br>
                                <strong>{{ $order->driver->user->first_name ?? 'CAR' }}</strong>
                            </div>
                            <div class="col-3 driver-stat">
                                <small class="text-muted">Driver Phone</small><br>
                                <strong>{{ $order->driver->user->phone }}</strong>
                            </div>
                            <div class="col-3 driver-stat">
                                <small class="text-muted">Vehicle Type</small><br>
                                <strong>{{ $order->driver->driverVehicle->vehicle->name ?? 'CAR' }}</strong>
                            </div>
                            <div class="col-3 driver-stat">
                                <small class="text-muted">Vehicle No.</small><br>
                                <strong>{{ $order->driver->driverVehicle->vehicle_number ?? '#N/A' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
        
        <div class="row d-flex space-between">
            <!-- Order Images -->
            <div class="col-lg-6 info-card">
                <h5>
                    <i class="fas fa-images text-info"></i>
                    Order Images
                </h5>
                <div class="row">
                    @forelse ($order->images as $image)
                        <div class="col-4 mb-3">
                            <div class="progress-timeline p-0" style="background: none; border: none;">
                                <a href="{{ asset($image->image) }}" target="_blank">
                                    <img src="{{ asset($image->image) }}" alt="Order Image" class="img-fluid rounded" style="max-height:120px; object-fit:cover; width:100%;">
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-muted">
                            No images uploaded for this order.
                        </div>
                    @endforelse
                </div>
            </div>
            
            <!-- Order Progress -->
            <div class="col-lg-5 info-card">
                <h5>
                    <i class="fas fa-route text-info"></i>
                    Order Progress
                </h5>
                
                <div class="progress-timeline">
                    <div class="timeline-item">
                        <div class="timeline-dot completed">
                            <i class="fas fa-check" style="font-size: 10px;"></i>
                        </div>
                        <div>
                            <strong>Order Placed</strong><br>
                            <small class="text-muted">{{ $order->created_at->format('M d, Y h:i A') }}</small>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-dot {{ $order->status == 'pending' ? 'current' : ($order->confirmed_at ? 'completed' : 'pending') }}">
                            @if($order->confirmed_at)
                                <i class="fas fa-check" style="font-size: 10px;"></i>
                            @else
                                <span style="font-size: 10px;">2</span>
                            @endif
                        </div>
                        <div>
                            <strong>Order Accept</strong><br>
                            <small class="text-muted">
                                {{ $order->assigned_at ? $order->assigned_at->format('M d, Y h:i A') : 'Pending' }}
                            </small>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-dot {{ $order->status == 'picked_up' ? 'current' : ($order->picked_at ? 'completed' : 'pending') }}">
                            @if($order->picked_at)
                                <i class="fas fa-check" style="font-size: 10px;"></i>
                            @else
                                <span style="font-size: 10px;">3</span>
                            @endif
                        </div>
                        <div>
                            <strong>Package Picked</strong><br>
                            <small class="text-muted">
                                {{ $order->picked_at ? $order->picked_at->format('M d, Y h:i A') : 'Pending' }}
                            </small>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-dot {{ $order->status == 'completed' ? 'completed' : 'pending' }}">
                            @if($order->status == 'completed')
                                <i class="fas fa-check" style="font-size: 10px;"></i>
                            @else
                                <span style="font-size: 10px;">4</span>
                            @endif
                        </div>
                        <div>
                            <strong>Delivered</strong><br>
                            <small class="text-muted">
                                {{ $order->status == 'completed' ? ($order->delivered_at ? $order->delivered_at->format('M d, Y h:i A') : 'Just delivered') : 'Pending' }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection