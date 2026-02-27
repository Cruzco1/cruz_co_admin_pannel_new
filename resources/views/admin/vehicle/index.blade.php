@extends('layouts.app')
@section('title','Vehicles')
@section('vehicle_nav', 'active')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
    .vehicle-row:hover {
        cursor: move;
    }
    .table tbody tr:hover {
        cursor: move;
    }
</style>
@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">All Vehicles</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Vehicles</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Add Button -->
            <div class="card">
                <div class="card-body" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
                    <label>Add Vehicle</label>
                </div>
            </div>

            <!-- Vehicle List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Vehicles</h3>
                </div>
                <div class="card-body table-responsive">
                    <table id="vehicleTable" class="table table-head-fixed text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Basefare</th>
                                <th>TimeUnit</th>
                                <th>DistanceUnit</th>
                                <th>Driver Commission</th>
                                <th>Logo</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="vehicleTableBody">
                            @foreach($vehicles as $index => $vehicle)
                                <tr class="vehicle-row" data-id="{{ $vehicle->id }}">
                                    <td>{{ ++$index }}</td>
                                    <td>{{ $vehicle->name }}</td>
                                    <td>{{ $vehicle->fare?->base_fare ?? ''}}</td>
                                    <td>{{ $vehicle->fare?->time_unit ?? ''}}</td>
                                    <td>{{ $vehicle->fare?->distance_unit ?? ''}}</td>
                                    <td>{{ $vehicle->fare?->driver_commission ?? ''}}</td>
                                    <td>
                                        @if($vehicle->logo && file_exists(public_path($vehicle->logo)))
                                            <img src="{{ asset($vehicle->logo) }}" style="width: 100px; height: 100px;" alt="Vehicle Logo">
                                        @else
                                            <img src="{{ asset('images/default.jpg') }}" style="width: 100px; height: 100px;" alt="Default Logo">
                                        @endif
                                    </td>
                                    <td>
                                        <a href="javascript:void(0);" 
                                        class="btn btn-outline-primary btn-sm" 
                                        onclick="openFareModal(
                                            '{{ $vehicle->id }}', 
                                            '{{ $vehicle->name }}', 
                                            '{{ $vehicle->fare?->base_fare ?? '' }}', 
                                            '{{ $vehicle->fare?->distance_unit ?? '' }}', 
                                            '{{ $vehicle->fare?->time_unit ?? '' }}',
                                            '{{ $vehicle->fare?->driver_commission ?? '' }}'
                                        )">
                                            <i class="fa fa-dollar-sign"></i>
                                        </a>
                                        <form id="delete-vehicle-{{ $vehicle->id }}" action="{{ route('admin.vehicle.destroy', $vehicle->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <a href="javascript:void(0);" onclick="confirmDeleteVehicle({{ $vehicle->id }})" class="btn btn-outline-danger btn-sm">
                                                <i class="fa fa-trash-alt"></i>
                                            </a>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Add Modal -->
            <div class="modal fade" id="addVehicleModal" tabindex="-1" aria-labelledby="addVehicleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('admin.vehicle.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add Vehicle</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Vehicle Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Vehicle Logo</label>
                                    <input type="file" name="logo" class="form-control" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Fare Modal -->
            <div class="modal fade" id="fareModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <form action="{{route('admin.vehicle.store-fare')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header">
                        <h5 class="modal-title">Set Fare for <span id="vehicleName"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                        <input type="hidden" name="vehicle_id" id="vehicleId">

                        <div class="mb-3">
                            <label>Vehicle name</label>
                            <input type="text" name="vehicle_name" id="vehicleEditName" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Base Fare</label>
                            <input type="number" name="base_fare" id="fareBase" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Distance Unit</label>
                            <input type="text" name="distance_unit" id="distanceUnit" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Time Unit</label>
                            <input type="text" name="time_unit" id="timeUnit" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Driver Commission</label>
                            <input type="text" name="driver_commission" id="driverCommission" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>vehicle Image</label>
                            <input type="file" name="logo"  class="form-control">
                        </div>
                        </div>
                        <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</section>
@endsection

@section('script')
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmDeleteVehicle(vehicleId) {
        Swal.fire({
            title: "Are you sure?",
            text: "Do you really want to delete this vehicle?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-vehicle-' + vehicleId).submit();
            }
        });
    }

    new Sortable(document.getElementById('vehicleTableBody'), {
        animation: 150,
        onEnd: function(evt) {
            let order = [];
            document.querySelectorAll('#vehicleTableBody tr').forEach((row, index) => {
                order.push({ id: row.dataset.id, position: index + 1 });
            });

            fetch("{{ route('admin.vehicle.sort.update') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ order: order })
            }).then(response => {
                if (response.ok) {
                    console.log('Order updated');
                }
            });
        }
    });

    function openFareModal(id, name, baseFare, distanceUnit, timeUnit , driverCommission) {
        document.getElementById('vehicleId').value  = id;
        document.getElementById('vehicleName').innerText = name;
        document.getElementById('vehicleEditName').value = name;
        document.getElementById('fareBase').value = baseFare;
        document.getElementById('distanceUnit').value = distanceUnit;
        document.getElementById('timeUnit').value = timeUnit;
        document.getElementById('driverCommission').value = driverCommission;
        
        var myModal = new bootstrap.Modal(document.getElementById('fareModal'));
        myModal.show();
    }
    $(function() {
        $("#vehicleTable").DataTable();
    });
</script>
@endsection
