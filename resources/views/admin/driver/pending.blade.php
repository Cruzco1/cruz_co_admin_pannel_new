
@extends('layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
@endsection
@section('driver_nav', 'active')
@section('driver_nav_open', 'menu-open')
@section('driver_pending', 'active')
@section('title','Pending Driver')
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
                    <h1 class="m-0 text-dark">Pending Driver</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{url('driver.index')}}">Driver</a></li>
                        <li class="breadcrumb-item active">pending</li>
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
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($drivers as $index => $driver)
                                    <tr>
                                        <td>{{ ++$index }}</td>
                                        @if($driver->image)
                                        <td><img src="{{url('images/driver_images',$driver->image)}}" class="direct-chat-img"></td>
                                        @else
                                        <td><img src="{{url('images/avatar.png')}}" class="direct-chat-img"></td>
                                        @endif
                                        <td>{{$driver->first_name}}</td>
                                        <td>{{$driver->email}}</td>
                                        <td>{{$driver->phone}}</td>
                                        <td>
                                            <a href="{{ route('admin.change_driver_active_status', $driver->id) }}">
                                                <span
                                                    class="badge badge-{{ $driver->approved ? 'success' : 'danger' }}">{{ $driver->approved ? 'Active' : 'Inactive' }}</span>
                                            </a>
                                        </td>
                                        <td>
                                             <button type="button" class="btn btn-outline-success btn-sm" data-toggle="modal" data-target="#modal-lg-{{$driver->id}}"><i class="fa fa-eye"></i></button>
                                            <a href="{{ route('admin.driver.edit', $driver->id) }}"
                                               class="btn btn-outline-info btn-sm"><i class="fa fa-edit"></i></a>
                                            <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                               class="btn btn-outline-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                                <form action="{{ route('admin.driver.destroy', $driver->id) }}"
                                                      method="post"
                                                      onsubmit="return confirm('Do you really want to delete this driver?');">
                                                    @csrf
                                                    @method('delete')
                                                </form>
                                            </a>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="modal-lg-{{$driver->id}}">
                                    <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                        <h4 class="modal-title">{{$driver->name}}</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        </div>
                                        <div class="modal-body">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-6">

            <!-- Profile Image -->
            <div class="card shadow">
              <div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle"
                       src="@if($driver->image) {{ asset(env('ASSET_URL') .'/images/driver_images/'. $driver->image) }} @else {{ asset(env('ASSET_URL') .'/images/avatar.png') }}  @endif"
                       alt="User profile picture" style="width:150px; height:150px;">
                </div>

                <h3 class="profile-username text-center">{{$driver->name}}</h3>

                <p class=" text-center"><!-- <img src="{{url('images/diamond.svg')}}" style="width:16px" class="fa"> --><i class="far fa-gem"></i> Points:{{$driver->diamond}}</p>

                <ul class="list-group list-group-unbordered mb-3">
                  <li class="list-group-item">
                    <b>Total Orders</b> <a class="float-right">{{$driver->history->count()}}</a>
                  </li>
                  <li class="list-group-item">
                    <b>Cancel Orders</b> <a class="float-right">{{$driver->reject->count()}}</a>
                  </li>
                  <li class="list-group-item">
                    <b>Total Earnings</b> <a class="float-right"><b>{{env('CURRENCY')}}</b> {{number_format($driver->history->sum('driver_earning'), 2)}}</a>
                  </li>
                  <li class="list-group-item">
                    <b>Last Month Earnings</b> <a class="float-right"><b>{{env('CURRENCY')}}</b> {{number_format($driver->history->where('created_at', '>=', $date)->sum('driver_earning'), 2)}}</a>
                  </li>
                </ul>
                <p class="text-center " >
                <b class="badge badge-{{ $driver->approved == 0 ? 'danger' : 'success' }}">{{ $driver->approved == 0 ? 'Inactive' : 'Active' }}</b>
                </p>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
          <div class="col-md-6">
          <div class="card shadow">
              <div class="card-header">
                <h3 class="card-title"><b>About {{$driver->name}}</b></h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">

              <strong><i class="fas fa-envelope mr-1"></i> Email</strong>

                <p class="text-muted">{{$driver->email}}</p>

                <hr>

                <strong><i class="fas fa-phone mr-1"></i> Phone</strong>

                <p class="text-muted">{{$driver->phone}}</p>

                <hr>

                <strong><i class="fas fa-map-marker-alt mr-1"></i> Location</strong>

                <p class="text-muted">{{$driver->address}}</p>

                <hr>

                <strong><i class="far fa-image mr-1"></i> Licence</strong>

                <p class="text-muted">
                    @if($driver->licence_image)
                    <img src="{{url('images/driver_images', $driver->licence_image)}}" style="width:330px; height:180px;">
                    @else
                    <img src="{{url('images/default.jpg')}}" style="width:330px; height:180px;">
                    @endif
                </p>
              </div>
              <!-- /.card-body -->
            </div>
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                    </div>
                                    <!-- /.modal-dialog -->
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