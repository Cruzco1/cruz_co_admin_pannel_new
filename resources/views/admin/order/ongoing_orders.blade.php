@extends('layouts.app')
@section('title','Ongoing Orders')

@section('style')
<link rel="stylesheet" href="{{ asset(env('ASSET_URL') . '/plugins/datatables-bs4/css/dataTables.bootstrap4.css') }}">
<link rel="stylesheet" href="{{ asset(env('ASSET_URL') . '/plugins/sweetalert2/sweetalert2.css') }}">
@endsection

@section('order_nav', 'active')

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
                <h1 class="m-0 text-dark">Ongoing Orders</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Ongoing Orders</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body table-responsive p-2">
                        <table class="table table-head-fixed text-nowrap" id="ongoingOrdersTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer Name</th>
                                    <th>Store Name</th>
                                    <th>Total Price</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                <tr>
                                    <th scope="row">Order # {{ $order->id }}</th>
                                    <td>{{ $order->user->first_name ?? '' }} {{ $order->user->last_name ?? '' }}</td>
                                    <td>{{ $order->restaurant->name ?? '-' }}</td>
                                    <td>{{ App\Models\Setting::first()->currency }} {{ number_format($order->total ?? 0, 2) }}</td>
                                    <td>{{ ucfirst($order->status) }}</td>
                                    <td>
                                        <a href="{{ route('admin.order_detail', ['id' => $order->id]) }}" class="btn btn-outline-warning" title="View">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No ongoing orders found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div> <!-- /.card-body -->
                </div> <!-- /.card -->
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script src="{{ asset(env('ASSET_URL') . 'plugins/datatables/jquery.dataTables.js') }}"></script>
<script src="{{ asset(env('ASSET_URL') . 'plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
<script>
    $(function () {
        $('#ongoingOrdersTable').DataTable();
    });
</script>
@endsection
