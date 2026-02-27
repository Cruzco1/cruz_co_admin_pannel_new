@extends('layouts.app')
@section('title','Vehicles')
@section('vehicle_nav', 'active')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .vehicle-row:hover {
        /* cursor: move; */
    }
    .table tbody tr:hover {
        /* cursor: move; */
    }
    [class*=sidebar-light] .brand-link {
        border-bottom: 1px solid #dee2e6;
        color: white !important;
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
                <div class="card-body" data-bs-toggle="modal" data-bs-target="#addVehicleModal" style="cursor: pointer;">
                    <label><i class="fa fa-plus"></i> Add Vehicle</label>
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
                                <th>Category</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="vehicleTableBody">
                            @foreach($vehicles as $index => $vehicle)
                                <tr class="vehicle-row" data-id="{{ $vehicle->id }}">
                                    <td>{{ ++$index }}</td>
                                    <td>{{ $vehicle->type }}</td>
                                    <td>
                                        <button type="button" 
                                                class="btn btn-outline-primary btn-sm" 
                                                onclick="openFareModal('{{ $vehicle->id }}', '{{ $vehicle->type }}')">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <form id="delete-vehicle-{{ $vehicle->id }}" action="{{ route('admin.vehicle_category.destroy', $vehicle->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDeleteVehicle({{ $vehicle->id }})" class="btn btn-outline-danger btn-sm">
                                                <i class="fa fa-trash-alt"></i>
                                            </button>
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
                    <div class="modal-content">
                        <form action="{{ route('admin.vehicle_category.store') }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="addVehicleModalLabel">Add Vehicle Category</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Vehicle Type <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="e.g., Sedan, SUV, Van" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit/Fare Modal -->
            <div class="modal fade" id="fareModal" tabindex="-1" aria-labelledby="fareModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{route('admin.vehicle_category.update')}}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="fareModalLabel">Edit Vehicle: <span id="vehicleType"></span></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="vehicle_category_id" id="vehicleId">

                                <div class="mb-3">
                                    <label>Vehicle Name <span class="text-danger">*</span></label>
                                    <input type="text" name="vehicle_category_name" id="vehicleEditName" class="form-control" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">Update</button>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
    // Success/Error Messages
    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @endif

    @if(session('error'))
        toastr.error("{{ session('error') }}");
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            toastr.error("{{ $error }}");
        @endforeach
    @endif

    // Delete Confirmation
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

    // Open Edit Modal
    function openFareModal(id, name) {
        // Set values
        document.getElementById('vehicleId').value = id;
        document.getElementById('vehicleType').innerText = name;
        document.getElementById('vehicleEditName').value = name;
        
        // Close any open modals first
        const openModals = document.querySelectorAll('.modal.show');
        openModals.forEach(modal => {
            const modalInstance = bootstrap.Modal.getInstance(modal);
            if (modalInstance) {
                modalInstance.hide();
            }
        });

        // Wait a bit then open the edit modal
        setTimeout(() => {
            const fareModalElement = document.getElementById('fareModal');
            const fareModal = new bootstrap.Modal(fareModalElement, {
                backdrop: true,
                keyboard: true
            });
            fareModal.show();
        }, 300);
    }

    // Drag & Drop Sorting
    document.addEventListener('DOMContentLoaded', function() {
        new Sortable(document.getElementById('vehicleTableBody'), {
            animation: 150,
            handle: '.vehicle-row',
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
                        toastr.success('Order updated successfully!');
                    }
                }).catch(error => {
                    toastr.error('Failed to update order');
                });
            }
        });
    });

    // DataTable Initialization
    $(document).ready(function() {
        $("#vehicleTable").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "ordering": false,
        });
    });

    // Clean up modals on hide to prevent backdrop issues
    document.querySelectorAll('.modal').forEach(modalEl => {
        modalEl.addEventListener('hidden.bs.modal', function () {
            // Remove any lingering backdrops
            document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                backdrop.remove();
            });
            // Remove modal-open class from body
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('overflow');
            document.body.style.removeProperty('padding-right');
        });
    });
</script>
@endsection