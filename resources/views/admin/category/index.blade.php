@extends('layouts.app')
@section('title','Service')
@section('category_nav', 'active')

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
    .toggle-status {
        display: inline-block;
        cursor: pointer;
        width: 60px;
        height: 34px;
        position: relative;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 100%;
        height: 100%;
        background-color: #bd3434;
        border-radius: 34px;
        transition: background-color 0.3s;
    }

    .switch.on {
        background-color: #4CAF50; /* Green color for active */
    }

    .circle {
        position: absolute;
        top: 50%;
        left: 4px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background-color: white;
        transform: translateY(-50%);
        transition: left 0.3s;
    }

    .switch.on .circle {
        left: 30px; /* Move to the right when active */
    }
</style>
@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">All Service</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Service</li>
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
                    <label>Add Service</label>
                </div>
            </div>

            <!-- Vehicle List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Service</h3>
                </div>
                <div class="card-body table-responsive">
                    <table id="vehicleTable" class="table table-head-fixed text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Logo</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="vehicleTableBody">
                            @foreach($category as $index => $vehicle)
                                <tr class="vehicle-row" data-id="{{ $vehicle->id }}">
                                    <td>{{ ++$index }}</td>
                                    <td>{{ $vehicle->name }}</td>
                                    <td>
                                        @if($vehicle->image && file_exists(public_path($vehicle->image)))
                                            <img src="{{ asset($vehicle->image) }}" style="width: 100px; height: 100px;" alt="Vehicle Logo">
                                        @else
                                            <img src="{{ asset('images/default.jpg') }}" style="width: 100px; height: 100px;" alt="Default Logo">
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.category.updatestatus', $vehicle->id) }}" 
                                        class="toggle-status {{ $vehicle->status ? 'active' : 'inactive' }}">
                                            <span class="switch {{ $vehicle->status ? 'on' : 'off' }}">
                                                <span class="circle"></span>
                                            </span>
                                        </a>
                                    </td>

                                    <td>
                                        <a href="javascript:void(0);" 
                                            class="btn btn-outline-primary btn-sm edit-category-btn"
                                            data-id="{{ $vehicle->id }}"
                                            data-name="{{ $vehicle->name }}"
                                            data-description="{{ $vehicle->description ?? '' }}">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                        <form id="delete-vehicle-{{ $vehicle->id }}" action="{{ route('admin.category.destroy', $vehicle->id) }}" method="POST" class="d-inline">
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
                    <form action="{{ route('admin.category.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add Service</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Service Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control" rows="4" required></textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Service Logo</label>
                                    <input type="file" name="image" class="form-control" required accept="image/*">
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

            <!-- Edit Category Modal -->
            <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="editCategoryForm" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Service</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="category_id" id="editCategoryId">

                                <div class="mb-3">
                                    <label>Name</label>
                                    <input type="text" name="name" id="editCategoryName" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control" id="editCategoryDescription" rows="4" required></textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Service Image (Optional)</label>
                                    <input type="file" name="image" class="form-control">
                                    <small class="text-muted">Leave empty to keep current image</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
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
    function confirmDeleteVehicle(categoryId) {
        Swal.fire({
            title: "Are you sure?",
            text: "Do you really want to delete this Service?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-vehicle-' + categoryId).submit();
            }
        });
    }

    // Sortable functionality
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

    // Open Edit Modal using event listener (Better approach)
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.edit-category-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const description = this.getAttribute('data-description');
                
                // Debug - Check values
                console.log('ID:', id);
                console.log('Name:', name);
                console.log('Description:', description);
                
                // Set form values
                document.getElementById('editCategoryId').value = id;
                document.getElementById('editCategoryName').value = name;
                document.getElementById('editCategoryDescription').value = description;
                
                // Update form action with category ID
                const form = document.getElementById('editCategoryForm');
                form.action = "{{ route('admin.category.update', ':id') }}".replace(':id', id);
                
                // Show modal
                var editModal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
                editModal.show();
            });
        });
    });

    // DataTable initialization
    $(function() {
        $("#vehicleTable").DataTable();
    });

    // Show success/error messages
    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @endif

    @if(session('error'))
        toastr.error("{{ session('error') }}");
    @endif
</script>
@endsection