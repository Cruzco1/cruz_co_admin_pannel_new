@extends('layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/daterangepicker/daterangepicker.css')}}">
@endsection
@section('earning_nav_open', 'menu-open')
@section('earning_nav', 'active')
@section('earning_nav_history', 'active')
@section('title','Stores Transaction Details')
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
                    <h1 class="m-0 text-dark"><b>{{$restaurant->name}}'s</b> Transaction Details of <b>{{$restaurant->history[0]->transaction_id}}</b></h1>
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
                    <div class="card-header pb-0 pt-3">
                        <div class="row justify-content-center">
                           <div class="col-md-6 col-xs-12 text-center">
                              <h4><b>
                                @if($restaurant->history->count() > 0)
                                  {{$restaurant->history[0]->created_at->format('Y-M-d')}} - {{$restaurant->history[$restaurant->history->count() - 1]->created_at->format('Y-M-d')}}
                                @else
                                  ----
                                @endif
                              </b></h4> 
                           </div>
                          </div>
                    </div>
                    <div class="card-body">
                       <div class="row justify-content-center">
                           <div class="col-md-4 col-xs-6">
                               <div class="card-body shadow">
                                    <div class="row">
                                        <div class="col-3">
                                            <img src="{{asset('images/icons/money.svg')}}" width="100%">
                                        </div>
                                        <div class="col-9">
                                           <h6>Paid Amount</h6>
                                           <p title="After deducting paypal charges and fees"><b>{{env('CURRENCY')}} 
                                            {{$restaurant->history[0]->payout_amount}}
                                          *</b></p>
                                        </div>
                                    </div>
                               </div>
                           </div>
                           <div class="col-md-4 col-xs-6">
                               <div class="card-body shadow">
                                    <div class="row">
                                        <div class="col-3">
                                            <img src="{{asset('images/icons/online-order.svg')}}" width="100%">
                                        </div>
                                        <div class="col-9">
                                           <h6>No. of Orders</h6>
                                           <p><b>{{$restaurant->history->count()}}</b></p>
                                        </div>
                                    </div>
                               </div>
                           </div>
                           <div class="col-md-4 col-xs-6">
                               <div class="card-body shadow">
                                    <div class="row">
                                        <div class="col-3">
                                            <img src="{{asset('images/icons/sell.svg')}}" width="100%">
                                        </div>
                                        <div class="col-9">
                                           <h6>Admin Commission</h6>
                                           <p><b>{{env('CURRENCY')}} {{$restaurant->history->sum('admin_earning')}}</b></p>
                                        </div>
                                    </div>
                               </div>
                           </div>
                       </div>
                    </div>
                </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        
                        <!-- /.card-header -->
                        <div class="card-body table-responsive p-2">
                            <table class="table table-head-fixed text-nowrap" id="example1">
                                <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Order No</th>
                                    <th>Store Earning</th>
                                    <th>Admin Commission</th>
                                    <th>Order Date</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($restaurant->history as $index => $order)
                                        <tr>
                                            <td>{{++$index}}</td>
                                            <td>{{\App\Setting::first()->order_prefix}}-{{$order->order_no}}</td>
                                            <td>{{env('CURRENCY')}} {{$order->restaurant_earning}}</td>
                                            <td>{{env('CURRENCY')}} {{$order->admin_earning}}</td>
                                            <td>{{date('d M h:i A', strtotime($order->created_at))}}</td>
                                            <td>
                                                <a href="{{route('admin.show_order',$order->order_no)}}" class="btn btn-sm btn-primary">View Order</a>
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
      
      //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'YYYY/MM/DD hh:mm A'
      }
    })
  
    });
  </script>
@endsection