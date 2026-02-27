@extends('layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
@endsection
@section('earning_nav_open', 'menu-open')
@section('earning_nav', 'active')
@section('earning_nav_restaurant', 'active')
@section('title','Store Earnings')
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
                    <h1 class="m-0 text-dark">Store Earning List</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">Home</li>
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
                                    <th>User Name</th>
                                    <th>Restaurant Amount</th>
                                    <th>Transaction Id</th>
                                    <th>Order Status</th>
                                    <th>Invioce</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($orders as $index => $order)
                                    <tr>

                                        <td>{{++$index}}</td>
                                        <td>{{$order->user->first_name. ' '  .$order->user->last_name}}</td>
                                        <td>{{ env('CURRENCY') }} {{ number_format($order->payment->restaurant_amount, 2) }}</td>
                                        <td> {{ $order->payment->transaction_id }}</td>
                                        <td class="badge badge-info" colspan="8"> {{ $order->status }}</td>
                                        <td>
                                            <a href="{{ route('admin.invoice', ['id' => $order->id]) }}" target="_blank">
                                                <i class="fas fa-file-invoice"></i> View Invoice
                                            </a>
                                        </td>

                                        <td>
                                            <a href="{{route('admin.order_detail',['id'=>$order->id])}}">
                                                <button class="btn-gold">
                                                    View Details
                                                </button>
                                            </a>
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
