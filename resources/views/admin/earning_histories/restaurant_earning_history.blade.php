@extends('layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
@endsection
@section('earning_history_nav_open', 'menu-open')
@section('earning_history_nav', 'active')
@section('restaurant_earning_histories', 'active')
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
                    <h1 class="m-0 text-dark">Store Earning</h1>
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
                                    <th>Store Name</th>
                                    <th>Phone Number</th>
                                    <th>Total Earnings</th>
                                    <th>Total Orders</th>
                                    <th>Payment Status</th>
                                    <th>Orders List</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($restaurants as $index => $rest)
                                    <tr>

                                        <td>{{++$index}}</td>
                                        <td>{{$rest->name}}</td>
                                        <td>{{$rest->phone}}</td>
                                        <td>{{ env('CURRENCY') }} {{ number_format($rest->total_earnings, 2) }}</td>
                                        <td>{{$rest->orders_count}}</td>
                                        <td>Paid</td>
                                        <td>
                                            <a href="{{ route('admin.store_earning_histories_list', $rest->id) }}">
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
