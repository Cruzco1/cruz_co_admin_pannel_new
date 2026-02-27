@extends('layouts.app')
@section('title','All orders')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
@endsection
@section('add_order_nav', 'active')
@section('add_order_nav_open', 'menu-open')
@section('add_order_nav_index', 'active')
@section('title', 'All Orders')

@section('content')
    <div class="content-header">
       
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Orders</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Orders</li>
                    </ol>
                </div>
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
                                    <th>Customer Name</th>
                                    <th>Pickup Address</th>
                                    <th>Delivery Address</th>
                                    <th>Cost</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($orders as $index => $order)
                                    <tr>
                                        <th scope="row">Order # {{ $order->id }}</th>
                                        <td>{{ $order->user->first_name ?? '' }} {{ $order->user->last_name ?? '' }}</td>
                                        <td>{{ $order->pickup_address ?? '' }} </td>
                                        <td>{{ $order->delivery_address ?? '' }} </td>
                                        <td>{{ App\Models\Setting::first()->currency}} {{ number_format($order->total, 2) }} </td>
                                        <td>{{$order->status}}</td>
                                        <td>
                                            <a href="{{route('admin.order_detail',['id'=>$order->id])}}" class="btn btn-outline-warning"title="view"><i class="fa fa-eye"></i></a>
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
