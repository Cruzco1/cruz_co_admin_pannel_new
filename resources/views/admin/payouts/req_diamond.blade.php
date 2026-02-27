@extends('layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
@endsection
@section('diamond_nav', 'active')
@section('title','Requests')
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
                    <h1 class="m-0 text-dark">Diamonds Requests</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Requests</li>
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
                                    <th>Driver Name</th>
                                    <th>Phone Number</th>
                                    <th>Total Diamonds</th>
                                    <th>Requested Diamonds</th>
                                    <th>Transaction Id</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($requests as $index => $request)
                                    <tr>
                                        <td>{{++$index}}</td>
                                        <td>{{$request->driver->name}}</td>
                                        <td>{{$request->driver->phone}}</td>
                                        <td>{{$request->driver->diamond}}</td>
                                        <td>{{$request->diamond}}</td>
                                        <td>{{$request->transaction_id}}</td>
                                        <td>{{env('CURRENCY')}} {{$request->amount}}</td>
                                        <td>
                                            @if($request->status == 0)
                                                <span class="badge badge-danger">Pending</span>
                                            @else
                                                <span class="badge badge-success">Paid</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a class="btn btn-sm btn-success"  @if($request->status == 0) href="{{route('admin.payment',$request->id)}}" @endif >Make Payment</a>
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