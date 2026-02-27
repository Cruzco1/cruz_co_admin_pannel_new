@extends('layouts.app')
@section('title', 'Users')
@section('user_nav', 'active')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
@endsection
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
                <h1 class="m-0 text-dark">All Users</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Users</li>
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
                <div class="card shadow">
                    <!-- /.card-header -->
                    <div class="card-body table-responsive p-3">
                        <table class="table table-head-fixed text-nowrap" id="example1">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Image</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $index=> $user)
                                <tr>
                                    <td>{{++$index}}</td>
                                    <td>{{ $user->first_name . ' ' . $user->last_name }}</td>
                                    <td>{{$user->email}}</td>
                                    <td><img src="@if($user->image) {{ asset($user->image) }} @else {{ asset( $user->image ?? 'images/default.jpg') }}  @endif" class="direct-chat-img" alt="Image"></td>
                                    <td>{{$user->phone}}</td>
                                    <td>
                                        <a href="{{ route('admin.change_block_status', $user->id) }}">
                                             <span class="badge badge-{{ $user->is_verified == 1 ? 'success' : 'danger' }}">
                                                {{ $user->is_verified == 1 ? 'Active' : 'Inactive' }}
                                            </span>
                                        </a>
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-outline-info btn-sm"><i class="fa fa-edit"></i></a>
                                        <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modal-lg-{{$user->id}}"><i class="fa fa-eye"></i></button>
                                        <form id="delete-driver-{{ $user->id }}" action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <a href="javascript:void(0);" onclick="confirmDeleteDriver({{ $user->id }})" class="btn btn-outline-danger btn-sm" title="Delete Driver">
                                                <i class="fa fa-trash-alt"></i>
                                            </a>
                                        </form>
                                    </td>
                                </tr>
                                <div class="modal fade" id="modal-lg-{{$user->id}}">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">{{$user->name}}</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="col-md-6">

                                                            <!-- Profile Image -->
                                                            <div class="card card-primary card-outline">
                                                                <div class="card-body box-profile">
                                                                    <div class="text-center">
                                                                        <img class="profile-user-img img-fluid img-circle" src="@if($user->image) {{ asset($user->image) }} @else {{ asset( $user->image ?? 'images/default.jpg') }}  @endif" alt="User profile picture" style="width:150px; height:150px;">
                                                                    </div>

                                                                    <p class="text-muted text-center">{{$user->first_name}}</p>

                                                                    <ul class="list-group list-group-unbordered mb-3">
                                                                        <li class="list-group-item">
                                                                            <b>Total Orders</b> <a class="float-right">{{$user['total_orders']}}</a>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <b>Active Order</b> <a class="float-right">{{$user['active_orders']}}</a>
                                                                        </li>
                                                                        <li class="list-group-item">
                                                                            <b>Canceled Order</b> <a class="float-right">{{$user['cancel_orders']}}</a>
                                                                        </li>
                                                                    </ul>
                                                                    <a class="btn btn-{{ $user->blocked ? 'danger' : 'success' }} btn-block" href="{{ route('admin.change_block_status', $user->id) }}">
                                                                        <b>{{ $user->blocked ? 'Blocked' : 'Active' }}</b>
                                                                    </a>
                                                                </div>
                                                                <!-- /.card-body -->
                                                            </div>
                                                            <!-- /.card -->
                                                        </div>
                                                        <!-- /.col -->
                                                        <div class="col-md-6">
                                                            <div class="card card-primary card-outline">
                                                                <div class="card-header">
                                                                    <h3 class="card-title">About Me</h3>
                                                                </div>
                                                                <!-- /.card-header -->
                                                                <div class="card-body">

                                                                    <strong><i class="fas fa-envelope mr-1"></i> Email</strong>

                                                                    <p class="text-muted">{{$user->email}}</p>

                                                                    <hr>

                                                                    <strong><i class="fas fa-phone mr-1"></i> Phone</strong>

                                                                    <p class="text-muted">{{$user->phone}}</p>


                                                                    <!--   <hr>

                <strong><i class="far fa-file-alt mr-1"></i> Notes</strong>

                <p class="text-muted">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam fermentum enim neque.</p> -->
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
<script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script>
    $(function() {
        $("#example1").DataTable({
            , buttons: [

                {
                    extend: 'excelHtml5'
                    , exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
                    , title: 'Customer Details'
                }
                // 'colvis'
            ]
            , "pageLength": 50
        });

    });

</script>

<script>
    function confirmDeleteDriver(id) {
        Swal.fire({
            title: 'Are you sure?'
            , text: 'Do you really want to delete this user?'
            , icon: 'warning'
            , showCancelButton: true
            , confirmButtonColor: '#3085d6', // Blue confirm
            cancelButtonColor: '#d33', // Red cancel
            confirmButtonText: 'Yes, delete it!'
            , cancelButtonText: 'Cancel'
            , reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-driver-' + id).submit();
            }
        });
    }

</script>
@endsection
