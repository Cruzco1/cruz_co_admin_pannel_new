@extends('layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
@endsection
@section('earning_history_nav_open', 'menu-open')
@section('earning_history_nav', 'active')
@section('earning_history_nav_driver', 'active')
@section('title','Driver Earnings Transactions')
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
                    <h1 class="m-0 text-dark"><b>{{$drivers->first_name}} {{$drivers->last_name}}'s</b> Transaction History</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active">Transactions</li>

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
                                    <th>Order Id</th>
                                    <th>Time Period</th>
                                    <th>Transaction Id</th>
                                    <th>Paid Amount</th>
                                    {{-- <th>Action</th> --}}
                                </tr>
                                </thead>
                                <tbody>
                                
                                
                                @foreach($drivers->orders as $index => $rest)
                                    <tr>
                                        <td>{{$index + 1}}</td>
                                        <td>LB# {{ $rest->id }}</td>
                                        <td>{{$rest->payment->updated_at->format('Y-M-d')}}</td>
                                        <td>{{$rest->payment->driver_transaction_id}}</td>
                                        <td>{{env('CURRENCY')}} {{$rest->payment->driver_earning + $rest->payment->driver_tip}}</td>
                                        {{-- <td>
                                            <!-- <a href="{{route('driver_trans_details',$rest->id)}}" class="btn btn-sm btn-primary">View Details</a> -->
                                            <a href="#" class="btn btn-sm btn-primary">View Details</a>
                                        </td> --}}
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