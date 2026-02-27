
@extends('layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
@endsection
@section('reject_order_nav', 'active')
@section('reject_order_nav_open', 'menu-open')
@section('reject_order_nav', 'active')
@section('title','Reject Orders By Drivers')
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
                    <h1 class="m-0 text-dark">Driver List</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{url('driver.index')}}">Driver</a></li>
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
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Count</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($rejects as $index => $reject_order)
                                    <tr>
                                        <td>{{ ++$index }}</td>
                                        @if($reject_order->driver->image)
                                        <td><img src="{{url('images/driver_images',$reject_order->driver->image)}}" class="direct-chat-img"></td>
                                        @else
                                        <td><img src="{{url('images/avatar.png')}}" class="direct-chat-img"></td>
                                        @endif
                                        <td>{{$reject_order->driver->first_name}} {{$reject_order->driver->last_name}}</td>
                                        <td>{{$reject_order->driver->email}}</td>
                                        <td>{{$reject_order->driver->phone}}</td>
                                        <td>{{ $reject_order->reject_count}}</td>
                                        <td>
                                            <a href="{{ route('admin.reject-order-list', ['driver_id' => $reject_order->driver_id]) }}">
                                                View
                                            </a>                                            
                                        </td>
                                    </tr>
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
<script src="{{asset(env('ASSET_URL') .'plugins/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset(env('ASSET_URL') .'plugins/datatables-bs4/js/dataTables.bootstrap4.js')}}"></script>
<script>
    $(function () {
      $("#example1").DataTable();
  
    });
  </script>
@endsection