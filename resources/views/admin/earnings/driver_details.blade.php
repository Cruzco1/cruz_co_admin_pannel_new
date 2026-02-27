@extends('layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/daterangepicker/daterangepicker.css')}}">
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
                    <h1 class="m-0 text-dark">{{$driver->first_name}}'s Earning Details</h1>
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
                                @if($driver->history->count() > 0)
                                  {{$driver->history[0]->created_at->format('Y-M-d')}} - {{date('Y-M-d')}}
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
                                           <h6>Driver Amount</h6>
                                           <p><b>{{env('CURRENCY')}} 
                                            @if($driver->driver_earning > 0)
                                            
                                            {{number_format((float)($driver->total_amount), 2, '.', '') }}
                                            
                                           
                                            @else
                                              0
                                            @endif
                                          </b></p>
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
                                           <p><b>{{$driver->orders_count}}</b></p>
                                        </div>
                                    </div>
                               </div>
                           </div>
                           
                       </div>
                    </div>
                </div>
                </div>
                <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4><b>Orders </b></h4>
                    </div>
                    <div class="card-body">
                       <div class="row justify-content-center">
                           <div class="col-md-4 col-xs-6">
                               <div class="card-body shadow">
                                    <div class="row">
                                        <div class="col-3">
                                            <img src="{{asset('images/icons/online-order.svg')}}" width="100%">
                                        </div>
                                        <div class="col-9">
                                           <h6>Total Orders</h6>
                                           <p><b>{{$driver->orders_count}}</b></p>
                                        </div>
                                    </div>
                               </div>
                           </div>
                           <div class="col-md-4 col-xs-6">
                               <div class="card-body shadow">
                                    <div class="row">
                                        <div class="col-3">
                                            <img src="{{asset('images/icons/order-completed.svg')}}" width="100%">
                                        </div>
                                        <div class="col-9">
                                           <h6>Completed Orders</h6>
                                           <p><b>{{$driver->orders_count}}</b></p>
                                        </div>
                                    </div>
                               </div>
                           </div>
                           {{-- <div class="col-md-4 col-xs-6">
                               <div class="card-body shadow">
                                    <div class="row">
                                        <div class="col-3">
                                            <img src="{{asset('images/icons/cancel.svg')}}" width="100%">
                                        </div>
                                        <div class="col-9">
                                           <h6>Cancelled Orders</h6>
                                           <p><b>{{$driver->orders->where('status','cancelled')->count()}}</b></p>
                                        </div>
                                    </div>
                               </div>
                           </div> --}}
                       </div>
                    </div>
                </div>
                </div>
                <div class="col-12">
                  <div class="card">
                    
                    <button data-toggle="modal" data-target="#paynow"  class="btn bg-gradient-success w-100" {{$driver->driver_earning > 0 ? '':'disabled'}}>Pay Now</button>
                
                  </div>
                </div>
            </div>
            @php
                $transction_id = rand(435345,565676);
            @endphp
            <div class="modal fade" id="paynow">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="post" action="{{route('admin.driver_paynow')}}">
                    @csrf
                    <div class="modal-header">
                      <h5>Pay amount to {{$driver->name}}</h5>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="driver_id" value="{{$driver->id}}">
                      <label>Payout Amount: ({{env('CURRENCY')}})</label>
                      <input type="text" name="payout_amount" value="{{number_format((float)($driver->total_amount), 2, '.', '') }}" class="form-control" readonly>
                      <label for="">Transaction Id:</label>
                      <input type="text" name="transaction_id" class="form-control" value="{{$transction_id}}" required="Enter the Transaction id">
                    </div>
                    <div class="modal-footer">
                      <button type="submit" class="btn btn-success">Pay Now</button>
                    </div>
                  </form>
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
                                    <th>Driver's earnings</th>
                                    <th>Order Type</th>
                                    <th>Order Date</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($driver->orders as $index => $order)
                                        <tr>
                                            <td>{{++$index}}</td>
                                            <td>LB# {{$order->id}}</td>
                                            <td>{{env('CURRENCY')}} {{$order->total}}</td>
                                            <td>{{$order->order_type}}</td>
                                            <td>{{date('d M h:i A', strtotime($order->created_at))}}</td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-primary">View order</a>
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