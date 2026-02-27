@extends('layouts.app')
@section('style')
<link rel="stylesheet" href="{{ asset(env('ASSET_URL') . '/plugins/datatables-bs4/css/dataTables.bootstrap4.css') }}">
<link rel="stylesheet" href="{{ asset(env('ASSET_URL') . '/plugins/sweetalert2/sweetalert2.css') }}">
@endsection
@section('driver_nav', 'active')
@section('driver_nav_open', 'menu-open')
@section('driver_index', 'active')
@section('title', 'Driver')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        {{-- Card Row for Driver Summary --}}
        <div class="row mb-3">
            <div class="col-lg-6 col-6">
                <a href="{{route('admin.driver.index')}}">
                    <div class="info-box">
                        <span class="info-box-icon bg-gradient-warning elevation-1">
                            <i class="text-white fas fa-taxi"></i></span>

                        <div class="info-box-content text-dark">
                            <span class="info-box-text">Total Drivers</span>
                            <span class="info-box-number">
                                {{ $totalDriverCount }}
                            </span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                </a>
            </div>
              <div class="col-lg-6 col-6">
                    <div class="info-box">
                        <span class="info-box-icon bg-gradient-info elevation-1">
                            <i class="text-white fas fa-money-bill-alt"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Driver Earnings</span>
                            <span class="info-box-number">
                                {{ env('CURRENCY') }} {{ number_format($totalDriverEarnings, 2) }}
                            </span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                </div>
        </div>

        {{-- Page Header --}}
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Driver</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Drivers</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <!-- /.card-header -->
                    <div class="card-body table-responsive p-2">
                        <table class="table table-head-fixed text-nowrap" id="example1">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Status</th>
                                    <th>Send Email</th>
                                    <th>Approved</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($drivers as $index => $driver)
                                <tr>
                                    <td>{{ ++$index }}</td>
                                    <td>
                                        @if($driver->user->image && file_exists(public_path($driver->user->image)))                          
                                        <img src="{{ asset($driver->user->image) }}" alt="image" style="width: 100px; height: 100px;">
                                        @else
                                        <img src="{{ asset('images/default.jpg') }}" alt="default image" style="width: 100px; height: 100px;">
                                        @endif
                                    </td>
                                    <td>{{ $driver->user->first_name . ' '. $driver->user->last_name}}</td>
                                    <td>{{ $driver->user->email }}</td>
                                    <td>{{ $driver->user->phone }}</td>
                                    <td>
                                        <a href="{{ route('admin.change_driver_active_status', $driver->id) }}">
                                            <span class="badge badge-{{ $driver->status === 'online' ? 'success' : 'danger' }}">
                                                {{ $driver->status === 'online' ? 'online' : 'offline' }}
                                            </span>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.driver.send_email_to_driver_view', $driver->user->id) }}">
                                            <span class="badge badge-primary">
                                                <i class="fas fa-envelope"></i> Send Email
                                            </span>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.change_block_status', $driver->user->id) }}">
                                            <span class="badge badge-{{ $driver->user->is_verified ? 'success' : 'danger' }}">
                                                {{ $driver->user->is_verified ? 'Active' : 'Inactive' }}
                                            </span>
                                        </a>
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.driver.show', $driver->id) }}" class="btn btn-outline-info btn-sm"><i class="far fa-eye"></i></a>
                                        <a href="{{ route('admin.driver.edit', $driver->id) }}" class="btn btn-outline-info btn-sm"><i class="fa fa-edit"></i></a>
                                        <form id="delete-driver-{{ $driver->id }}" action="{{ route('admin.driver.destroy', $driver->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <a href="javascript:void(0);" onclick="confirmDeleteDriver({{ $driver->id }})" class="btn btn-outline-danger btn-sm" title="Delete Driver">
                                                <i class="fa fa-trash-alt"></i>
                                            </a>
                                        </form>
                                    </td>
                                </tr>
                                <div class="modal fade" id="modal-lg-{{ $driver->id }}">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">{{ $driver->name }}</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="col-md-6">

                                                            <!-- Profile Image -->
                                                            <div class="card shadow">
                                                                <div class="card-body box-profile">
                                                                    <div class="text-center">
                                                                        @if($driver->user->image && file_exists(public_path($driver->user->image)))
                                                                        
                                                                        <img src="{{ asset($driver->user->image) }}" alt="image" style="width: 100px; height: 100px;">
                                                                        @else
                                                                        <img src="{{ asset('images/default.jpg') }}" alt="default image" style="width: 100px; height: 100px;">
                                                                        @endif
                                                                    </div>
                                                                    

                                                                    <h3 class="profile-username text-center">
                                                                        {{ $driver->name }}</h3>

                                                                    <p class=" text-center">

                                                                        <ul class="list-group list-group-unbordered mb-3">
                                                                            <li class="list-group-item">
                                                                                <b>Total Orders</b> <a class="float-right">{{ $driver->history->count() }}</a>
                                                                            </li>
                                                                            <li class="list-group-item">
                                                                                <b>Cancel Orders</b> <a class="float-right">{{ $driver->reject->count() }}</a>
                                                                            </li>
                                                                            <li class="list-group-item">
                                                                                <b>Total Earnings</b> <a class="float-right"><b>{{ env('CURRENCY') }}</b>
                                                                                    {{ number_format($driver->history->sum('driver_earning'), 2) }}</a>
                                                                            </li>
                                                                            <li class="list-group-item">
                                                                                <b>Last Month Earnings</b> <a class="float-right"><b>{{ env('CURRENCY') }}</b>
                                                                                    {{ number_format($driver->history->where('created_at', '>=', $date)->sum('driver_earning'), 2) }}</a>
                                                                            </li>
                                                                        </ul>
                                                                        <p class="text-center ">
                                                                            <b class="badge badge-{{ $driver->approved == 0 ? 'danger' : 'success' }}">{{ $driver->approved == 0 ? 'Inactive' : 'Active' }}</b>
                                                                        </p>
                                                                </div>
                                                                <!-- /.card-body -->
                                                            </div>
                                                            <!-- /.card -->
                                                        </div>
                                                        <!-- /.col -->
                                                        <div class="col-md-6">
                                                            <div class="card shadow">
                                                                <div class="card-header">
                                                                    <h3 class="card-title"><b>About
                                                                            {{ $driver->user->first_name. ' '. $driver->user->last_name  }}</b></h3>
                                                                </div>
                                                                <!-- /.card-header -->
                                                                <div class="card-body">

                                                                    <strong><i class="fas fa-envelope mr-1"></i>
                                                                        Email</strong>

                                                                    <p class="text-muted">{{ $driver->user->email }}</p>

                                                                    <hr>

                                                                    <strong><i class="fas fa-phone mr-1"></i>
                                                                        Phone</strong>

                                                                    <p class="text-muted">{{ $driver->user->phone }}</p>

                                                                    <hr>

                                                                    <strong><i class="fas fa-map-marker-alt mr-1"></i>
                                                                        Location</strong>

                                                                    <p class="text-muted">{{ $driver->driverAddress->address ?? "" }}
                                                                    </p>

                                                                    <hr>

                                                                    <strong><i class="far fa-image mr-1"></i>
                                                                        Licence</strong>

                                                                    <p class="text-muted">
                                                                        @if ($driver->front_licence_image)
                                                                        <img src="{{ asset($driver->front_licence_image) }}" style="width:330px; height:180px;" alt="Licence Image">
                                                                        @else
                                                                        <img src="{{ asset('images/default.jpg') }}" style="width:330px; height:180px;" alt="Default Image">
                                                                        @endif
                                                                    </p>
                                                                </div>
                                                                <!-- /.card-body -->
                                                            </div>
                                                        </div>
                                                        <!-- /.col -->
                                                    </div>
                                                    <!-- /.row -->
                                                </div><!-- /.container-fluid -->
                                            </div>
                                        </div>
                                        <!-- /.modal-content -->
                                    </div>
                                    <!-- /.modal-dialog -->
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>

        </div>
    </div>
</section>
@endsection
@section('script')
<script src="{{ asset(env('ASSET_URL') . 'plugins/datatables/jquery.dataTables.js') }}"></script>
<script src="{{ asset(env('ASSET_URL') . 'plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script>
    $(function() {
        $("#example1").DataTable({
            , buttons: [

                {
                    extend: 'excelHtml5'
                    , exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7]
                    }
                    , title: 'Driver Details'
                }
            ]
            , "pageLength": 50
        });

    });

</script>

<script>
    function confirmDeleteDriver(id) {
        Swal.fire({
            title: 'Are you sure?'
            , text: 'Do you really want to delete this driver?'
            , icon: 'warning'
            , showCancelButton: true
            , confirmButtonColor: '#3085d6', // Blue confirm
            cancelButtonColor: '#d33', // Red cancel
            confirmButtonText: 'Yes, delete it!'
            , cancelButtonText: 'Cancel'
            , reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-driver-' + id).submit();
            }
        });
    }

</script>
@endsection
