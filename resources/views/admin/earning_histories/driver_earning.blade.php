@extends('layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
@endsection
@section('earning_history_nav_open', 'menu-open')
@section('earning_history_nav', 'active')
@section('earning_history_nav_driver', 'active')
@section('title','Driver Earnings History')
@section('content')

    <div class="content-header">
        @if(session()->has('alert'))
            <div class="alert alert-{{ session()->get('alert.type') }}">
                {{ session()->get('alert.message') }}
            </div>
        @endif
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Driver Earning History</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active">Earning</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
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
                                    <th>S.No</th>
                                    <th>Image</th>
                                    <th>Driver</th>
                                    <th>Phone Number</th>
                                    <th>Total Payment</th>
                                    <th>Total Orders</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($drivers as $index => $driver)
                                    <tr>
                                        <td>{{++$index}}</td>
                                        <td>
                                            @if($driver->profile_image && $driver->profile_image != '')
                                            <img src="{{asset('public/images/driver_images').'/'}}{{$driver->profile_image}}" width="70">
                                            @else
                                            <img src="{{asset('images/default.jpg')}}" width="100">
                                            @endif
                                        </td>
                                        <td>{{$driver->first_name}} {{$driver->last_name}}</td>
                                        <td>{{$driver->phone}}</td>
                                        <td>{{env('CURRENCY')}} {{$driver->driver_earning}}</td>
                                        <td>{{$driver->total_orders}}</td>
                                        <td>
                                            <a href="{{route('admin.driver_transaction',$driver->id)}}" class="btn btn-sm btn-primary">View Details</a>
                                        </td>
                                    </tr>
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
<script src="{{asset(env('ASSET_URL') .'plugins/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset(env('ASSET_URL') .'plugins/datatables-bs4/js/dataTables.bootstrap4.js')}}"></script>
<script>
    $(function () {
      $("#example1").DataTable();
  
    });
  </script>
@endsection