@extends('layouts.app')
@section('title', 'Driver Profile')

@section('style')
<style>
    .card-box {
        background-color: #fff;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
    }

    .stat-card {
        color: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .gradient-deliveries {
        background: linear-gradient(135deg, #B8870D, #FFC400);
    }

    .gradient-earnings {
        background: linear-gradient(135deg, #0f9b0f, #56ab2f);
    }

    .gradient-vehicle {
        background: linear-gradient(135deg, #3a7bd5, #00d2ff);
    }

    .tab {
        cursor: pointer;
        padding: 12px 15px;
        background-color: #fff;
        border-radius: 6px;
        margin-right: 10px;
        font-weight: 500;
        border: 1px solid #ddd;
        transition: all 0.3s;
    }

    .tab:hover {
        background-color: #f1f1f1;
    }

    .tab.active {
        background-color: #B8870D;
        color: #fff;
        font-weight: bold;
        border: none;
        box-shadow: 0 2px 8px rgba(184, 135, 13, 0.4);
    }

    .tab-content {
        display: none;
        margin-top: 20px;
    }

    .tab-content.active {
        display: block;
    }

    .profile-card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
        display: flex;
        align-items: center;
        gap: 30px;
        /* Increased gap between image and info */
        margin-bottom: 30px;
    }

    .profile-card img {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #f5f5f5;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }


    .profile-info {
        flex: 1;
    }

    .profile-info .row {
        margin-bottom: 8px;
    }

    .profile-info h4 {
        margin: 0;
        font-size: 1.6rem;
    }

    .profile-info p {
        margin: 0;
        color: #555;
        font-size: 15px;
    }

    .vehicle-info-box {
        background-color: #fdfdfd;
        padding: 20px;
        border-radius: 10px;
        border: 1px solid #eee;
    }

    .vehicle-info-box .vehicle-image {
        width: 120px;
        height: 120px;
        object-fit: fill;
        border-radius: 8px;
        margin: 10px 10px 0 0;
        border: 1px solid #ddd;
    }

    table.table {
        background-color: white;
        border-radius: 5px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .vehicle-image {
        width: 200px;
        height: 120px;
        object-fit: fill;
        border-radius: 5px;
        margin-bottom: 5px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

</style>
@endsection

@section('content')
@php
$profileImage = $driver->user->image && file_exists(public_path($driver->user->image))
? asset($driver->user->image)
: asset('images/driver-avatar-default.jpg');
@endphp

<div class="container-fluid">
    <!-- Profile Card -->
    <div class="profile-card">
        @if($driver->user->image && file_exists(public_path($driver->user->image)))                          
        <img src="{{ asset($driver->user->image) }}" alt="Driver Image" >
        @else
        <img src="{{ asset('images/default.jpg') }}" alt="default image" >
        @endif
        <div class="profile-info ml-3">
            <div class="row">
                <div class="col-md-4">
                    <h4 style="margin-bottom: 4px;">{{ $driver->user->first_name ?? '' }} {{ $driver->user->last_name ?? '' }}</h4>
                </div>
                <div class="col-md-4">
                    <p style="margin-top: 2px;"><i class="fa fa-envelope"></i> {{ $driver->user->email ?? 'N/A' }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <p><i class="fa fa-phone"></i> {{ $driver->user->phone ?? 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <div class="col-md-4">
                        <span style="display:inline-flex;align-items:center;padding:6px 12px;border-radius:50px;background-color:{{ $driver->status == 'online' || $driver->status == 1 ? '#e6f4ea' : '#fdecea' }};box-shadow:0 2px 6px rgba(0,0,0,0.05);">
                            <span style="font-size:10px;color:{{ $driver->status == 'online' || $driver->status == 1 ? '#28a745' : '#dc3545' }};margin-right:8px;"></span>
                            <span style="font-weight:600;color:{{ $driver->status == 'online' || $driver->status == 1 ? '#28a745' : '#dc3545' }};">
                                {{ $driver->status == 'online' || $driver->status == 1 ? 'Online' : 'Offline' }}
                            </span>
                        </span>
                    </div>

                </div>

            </div>
        </div>
    </div>


    <!-- Stats Row -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="stat-card gradient-deliveries">
                <h6>Total Deliveries</h6>
                <h3>{{ $totalDeliveries ?? 0 }}</h3>
                <small>All completed deliveries</small>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stat-card gradient-earnings">
                <h6>Total Earnings</h6>
                <h3>{{ env('CURRENCY') }} {{ number_format($totalEarnings ?? 0, 2) }} </h3>
                <small>From completed orders</small>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stat-card gradient-vehicle">
                <h6>Vehicle Type</h6>
                <h3>{{ ucfirst($driver->driverVehicle->vehicle->name ?? 'N/A') }}</h3>
                <small>Current vehicle</small>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="tabs d-flex mb-4">
        <div class="tab active" data-target="orders">Orders</div>
        <div class="tab" data-target="vehicle">Vehicle</div>
        <div class="tab" data-target="payments">Payments</div>
        <div class="tab" data-target="address">Address</div>
    </div>

    <!-- Orders Tab -->
    <div class="tab-content active" id="orders">
        <div class="card-box">
            <h5>Recent Orders</h5>
            <div class="card-body table-responsive p-2">
                <table class="table table-head-fixed text-nowrap" id="example1">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>#Order-{{ $order->id }}</td>
                            <td>{{ $order->user->first_name ?? '' }} {{ $order->user->last_name ?? '' }}</td>
                            <td>{{ env('CURRENCY') }} {{ number_format($order->total, 2) }}</td>
                            <td>
                                <a href="{{route('admin.order_driver_detail',['id'=>$order->id])}}" class="btn btn-outline-warning" title="view"><i class="fa fa-eye"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Address Tab -->
    <div class="tab-content" id="address">
        <div class="card-box">
            <h5>Driver Address</h5>
            <div class="card-body table-responsive p-2">
                <table class="table table-head-fixed text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Address</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Postal Code</th>
                            <th>Country</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($driver->driverAddress)
                            
                        <tr>
                            <td>{{ $driver->id }}</td>
                            <td>{{ $driver->driverAddress->address }}</td>
                            <td>{{ $driver->driverAddress->city }}</td>
                            <td>{{ $driver->driverAddress->state }}</td>
                            <td>{{ $driver->driverAddress->zip_code }}</td>
                            <td>{{ $driver->driverAddress->country }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Vehicle Tab -->
    <div class="tab-content" id="vehicle">
        <div class="card-box">
            <h5>License & Vehicle Information</h5>

            @if($driver)
            <div class="mb-3">
                <h6><strong>License Images</strong></h6>
                <div class="d-flex flex-wrap">
                    @if($driver->front_licence_image &&  file_exists(public_path($driver->front_licence_image)) )
                    <div class="me-3 text-center">
                        <img src="{{ asset($driver->front_licence_image) }}" class="vehicle-image" alt="Front License">
                        <small class="d-block mt-1">Front</small>
                    </div>
                    @else
                    <div class="me-3 text-center">
                        <img src="{{ asset('images/default.jpg') }}" class="vehicle-image" alt="Front License">
                        <small class="d-block mt-1">Front</small>
                    </div>
                    @endif

                    @if($driver->back_licence_image &&  file_exists(public_path($driver->back_licence_image)))
                    <div class="me-3 text-center">
                        <img src="{{ asset($driver->back_licence_image) }}" class="vehicle-image" alt="Back License">
                        <small class="d-block mt-1">Back</small>
                    </div>
                    @else
                        <div class="me-3 text-center">
                            <img src="{{ asset('images/default.jpg') }}" class="vehicle-image" alt="Front License">
                            <small class="d-block mt-1">Back</small>
                        </div>
                    @endif
                </div>

                <h6><strong>Insurance Image</strong></h6>
                <div class="d-flex flex-wrap">
                    @if($driver->insurance_image &&  file_exists(public_path($driver->insurance_image)) )
                    <div class="me-3 text-center">
                        <img src="{{ asset($driver->insurance_image) }}" class="vehicle-image" alt="Front License">
                        <small class="d-block mt-1">Insurance Image</small>
                    </div>
                    @else
                    <div class="me-3 text-center">
                        <img src="{{ asset('images/default.jpg') }}" class="vehicle-image" alt="Front License">
                    </div>
                    @endif

                </div>

            </div>
            @endif

            @if($driver->driverVehicle)
            <div class="vehicle-info-box">
                <p><strong>Vehicle Type:</strong> {{ ucfirst($driver->driverVehicle->vehicle->name ?? 'N/A') }}</p>
                <div class="d-flex flex-wrap">
                    @foreach($driver->driverVehicle->vehicleImages as $image)
                    @if ($image && file_exists(public_path($image)))
                        <img src="{{ asset($image->vehicle_image) }}" class="vehicle-image" alt="Vehicle Image">
                    @else
                        <img src="{{ asset('images/default.jpg') }}" class="vehicle-image" alt="Vehicle Image">
                    @endif
                    @endforeach
                </div>
            </div>
            @else
            <p>No vehicle information available.</p>
            @endif
        </div>
    </div>

    <!-- Payments Tab -->
    <div class="tab-content" id="payments">
        <div class="card-box">
            <h5>Payment History</h5>
            <div class="card-body table-responsive p-2">
                <table class="table table-head-fixed text-nowrap" id="example2">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                        <tr>
                            <td>#Order-{{ $payment->id }}</td>
                            <td>{{ $payment->created_at->format('M d, Y') }}</td>
                            <td>{{ env('CURRENCY') }} {{ number_format($payment->total, 2) }}</td>
                            <td>
                                <a href="{{ route('admin.driver_order_earning_list', $driver->id) }}" class="btn btn-outline-warning" title="view"><i class="fa fa-eye"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    // Tab switching
    document.querySelectorAll('.tab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(tc => tc.classList.remove('active'));

            this.classList.add('active');
            document.getElementById(this.dataset.target).classList.add('active');
        });
    });

</script>
<script src="{{asset(env('ASSET_URL') .'plugins/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset(env('ASSET_URL') .'plugins/datatables-bs4/js/dataTables.bootstrap4.js')}}"></script>
<script>
    $(function() {
        $("#example1").DataTable();
        $("#example2").DataTable();

    });

</script>
@endsection
