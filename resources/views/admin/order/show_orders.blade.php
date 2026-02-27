@extends('layouts.app')
@section('title','Order Details')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
@endsection
@section('order_nav', 'active')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Orders</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item "><a href="">Orders</a></li>
                        <li class="breadcrumb-item active">{{$order->id}}</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center" >
                <div class="col-11">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card card-primary card-outline">
                              <div class="card-body box-profile">
                                <div class="text-center">
                                  <img class="rounded-circle" style="border: 2px solid #007bff;" width="75" height="75" src="{{asset(env('ASSET_URL') .'images/restaurant_images/'.$order->restaurant->logo)}}" alt="User profile picture">
                                </div>

                                <h3 class="profile-username text-center">{{$order->restaurant->name}}</h3>

                                <p class="text-muted text-center"><b>Services: </b> {{$order->restaurant->services}}</p>

                                <ul class="list-group list-group-unbordered mb-3">
                                  <li class="list-group-item">
                                    <b>Email</b> <a class="float-right">{{$order->restaurant->email}}</a>
                                  </li>
                                  <li class="list-group-item">
                                    <b>Phone</b> <a class="float-right">{{$order->restaurant->phone}}</a>
                                  </li>
                                  <li class="list-group-item">
                                    <b>Address</b> <a class="float-right">{{$order->restaurant->address}}</a>
                                  </li>
                                </ul>

                                <a href="" class="btn bg-gradient-primary btn-block"><b>Restaurant</b></a>
                              </div>
                              <!-- /.card-body -->
                            </div>
                        </div>
                        <div class="col-md-4">
                        	@if($order->driver)
                            <div class="card card-warning card-outline">
                              <div class="card-body box-profile">
                                <div class="text-center">
                                    @if($order->driver->image)
                                    <img class="rounded-circle" style="border: 2px solid #ffc107;" width="75" height="75" src="{{asset(env('ASSET_URL') .'images/driver_images/'.$order->driver->image)}}" alt="User profile picture">
                                    @else
                                    <img class="rounded-circle" style="border: 2px solid #ffc107;" width="75" height="75" src="{{asset(env('ASSET_URL') .'images/avatar.png')}}" alt="User profile picture">
                                    @endif
                                </div>

                                <h3 class="profile-username text-center">{{$order->driver->name}}</h3>

                                <p class="text-muted text-center">{{$order->driver->user_name}}</p>

                                <ul class="list-group list-group-unbordered mb-3">
                                  <li class="list-group-item">
                                    <b>Email</b> <a class="float-right">{{$order->driver->email}}</a>
                                  </li>
                                  <li class="list-group-item">
                                    <b>Phone</b> <a class="float-right">{{$order->driver->phone}}</a>
                                  </li>
                                  <li class="list-group-item">
                                    <b>Address</b> <a class="float-right">{{$order->driver->address}}</a>
                                  </li>
                                </ul>

                                <a href="" class="btn bg-gradient-warning btn-block"><b>Driver</b></a>
                              </div>
                              <!-- /.card-body -->
                            </div>
                            @else
                            <div class="card card-warning card-outline">
                              <div class="card-body box-profile">
                                <div class="text-center">
                                    <img class="rounded-circle" style="border: 2px solid #ffc107;" width="75" height="75" src="{{asset(env('ASSET_URL') .'images/avatar.png')}}" alt="User profile picture">
                                </div>

                                <h3 class="profile-username text-center">Driver Name</h3>

                                <p class="text-muted text-center">Driver's user name</p>

                                <ul class="list-group list-group-unbordered mb-3">
                                  <li class="list-group-item">
                                    <b>Email</b> <a class="float-right">xxxxxx</a>
                                  </li>
                                  <li class="list-group-item">
                                    <b>Phone</b> <a class="float-right">xxxxxx</a>
                                  </li>
                                  <li class="list-group-item">
                                    <b>Address</b> <a class="float-right">xxxxxx</a>
                                  </li>
                                </ul>

                                <a href="" class="btn bg-gradient-warning btn-block"><b>Driver Not Assigned</b></a>
                              </div>
                              <!-- /.card-body -->
                            </div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <div class="card card-success card-outline">
                              <div class="card-body box-profile">
                                <div class="text-center">
                                    @if($order->user->image)
                                    <img class="rounded-circle" style="border: 2px solid #28a745;" width="75" height="75" src="{{asset(env('ASSET_URL') .'images/'.$order->user->image)}}" alt="User profile picture">
                                    @else
                                    <img class="rounded-circle" style="border: 2px solid #28a745;" width="75" height="75" src="{{asset(env('ASSET_URL') .'images/avatar.png')}}" alt="User profile picture">
                                    @endif
                                </div>

                                <h3 class="profile-username text-center">{{$order->user->name}}</h3>

                                <p class="text-muted text-center">user name</p>

                                <ul class="list-group list-group-unbordered mb-3">
                                  <li class="list-group-item">
                                    <b>Email</b> <a class="float-right">{{$order->user->email}}</a>
                                  </li>
                                  <li class="list-group-item">
                                    <b>Phone</b> <a class="float-right">{{$order->user->phone}}</a>
                                  </li>
                                  <li class="list-group-item">
                                    <b>Address</b> <a class="float-right">{{$order->user->address}}</a>
                                  </li>
                                </ul>

                                <a href="" class="btn bg-gradient-success btn-block"><b>User</b></a>
                              </div>
                              <!-- /.card-body -->
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                  <div class="card-header border-0">
                                    <div class="d-flex justify-content-between">
                                      <h3 class="card-title">Information</h3>
                                      <a href="javascript:void(0);">View Report</a>
                                    </div>
                                  </div>
                                  <div class="card-body">
                                    <!-- /.d-flex -->

                                    <div class="position-relative mb-4">
                                      <canvas id="sales-chart" height="200"></canvas>
                                    </div>
                                  </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card ">
                                <div class="card-body">
                                    <div class="small-box ">
                                        <div class="inner">

                                            <h3>Status</h3>
                                        </div>
                                        <a class=" text-white bg-gradient-danger small-box-footer">{{$order->status}}</a>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="small-box ">
                                        <div class="inner">

                                            <h3>Ordered Date</h3>
                                        </div>
                                        <a class=" text-white bg-gradient-success small-box-footer">{{$order->ordered_time}}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4><b>Commissions</b></h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="small-box ">
                                            <div class="inner">

                                                    <h5><b>Admin</b> </h5>
                                                </div>
                                                <a class=" text-white bg-gradient-info small-box-footer">{{$order->admin_commission}}</a>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="small-box ">
                                                <div class="inner">

                                                    <h5><b>Restaurant</b> </h5>
                                                </div>
                                                <a class=" text-white bg-gradient-info small-box-footer">{{$order->restaurant_commission}}</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="small-box ">
                                            <div class="inner">

                                                    <h5><b>Driver</b> </h5>
                                                </div>
                                                <a class=" text-white bg-gradient-info small-box-footer">{{$order->driver_tip}}</a>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="small-box ">
                                                <div class="inner">

                                                    <h5><b>Delivery Address</b></h5>
                                                </div>
                                                <a class=" text-white bg-gradient-info small-box-footer">{{$order->delivery_address}}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4><b>Destination</b></h4>
                                </div>
                                <div class="card-body">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3403.1727395115304!2d74.24167311465558!3d31.46443405705119!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39190354d1b26e45%3A0x8847a66d4be8a3ae!2sSigi%20Technologies!5e0!3m2!1sen!2s!4v1585387383308!5m2!1sen!2s"  frameborder="0" style="border:0; width: 100%; height:200px;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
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

  'use strict'

  var ticksStyle = {
    fontColor: '#495057',
    fontStyle: 'bold'
  }

  var mode      = 'index'
  var intersect = true

  var $salesChart = $('#sales-chart')
  var salesChart  = new Chart($salesChart, {
    type   : 'bar',
    data   : {
      labels  : ['offer_discount', 'tax', 'delivery_charges', 'sub_total', 'Total'],
      datasets: [
        {
          backgroundColor: '#ff5c33',
          borderColor    : '#ff5c33',
          data           : [{{$order->offer_discount}},{{$order->tax}},{{$order->delivery_charges}},{{$order->sub_total}},{{$order->total}}]
        }
      ]
    },
    options: {
      maintainAspectRatio: false,
      tooltips           : {
        mode     : mode,
        intersect: intersect
      },
      hover              : {
        mode     : mode,
        intersect: intersect
      },
      legend             : {
        display: false
      },
      scales             : {
        yAxes: [{
          // display: false,
          gridLines: {
            display      : true,
            lineWidth    : '4px',
            color        : 'rgba(0, 0, 0, .2)',
            zeroLineColor: 'transparent'
          },
          ticks    : $.extend({
            beginAtZero: true,

            // Include a dollar sign in the ticks
            callback: function (value, index, values) {
              if (value >= 1000) {
                value /= 1000
                value += 'k'
              }
              return value
            }
          }, ticksStyle)
        }],
        xAxes: [{
          display  : true,
          gridLines: {
            display: false
          },
          ticks    : ticksStyle
        }]
      }
    }
  })
    });
  </script>
@endsection