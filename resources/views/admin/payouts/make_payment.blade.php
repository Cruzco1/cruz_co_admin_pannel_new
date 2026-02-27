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
            <div class="row justify-content-center">
                <div class="col-6">
                    <div class="card">
                        
                        <!-- /.card-header -->
                        <div class="card-body table-responsive p-2">
                            <form method="post" action="{{route('make_payment')}}" role="form">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{$request->id}}">
                                                        <div class="form-row">
                                                            <div class="form-group col-12">
                                                                <label for="">Requested Diamonds:</label>
                                                                <input type="text" class="form-control" name="diamond" value="{{$request->diamond}}" disabled="">  
                                                            </div>
                                                            <div class="form-group col-12">
                                                                <label for="">Transaction Id:</label>
                                                                <input type="text" class="form-control" name="transaction_id" required="">  
                                                            </div>
                                                            <div class="form-group col-12">
                                                                <label for="">Amount: {{env('CURRENCY')}}</label>
                                                                <input type="text" class="form-control" name="amount" required="">  
                                                            </div>
                                                        </div>
                                                        <button class="btn btn-primary" type="submit">Submit</button>
                                                    </form>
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