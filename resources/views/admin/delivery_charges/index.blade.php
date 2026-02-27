@extends('layouts.app')
@section('title','Delivery Charges')
@section('delivery_charges_nav', 'active')
@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12 mt-5">
            <div class="card">
                <div class="card-header">
                    <h3 class="d-inline"><b>Delivery Charges</b></h3>
                    <a href="#" class="btn btn-success float-right" data-toggle="modal" data-target="#add_charge"> + Add Charges</a>
                </div>
                <div class="card-body">
                    <table id="example1" class="table table-head-fixed  text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Min Distance</th>
                                <th>Max Distance</th>
                                <th>Delivery Charges</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($charges as $index => $charge)
                            <tr>
                                <td><span>{{++$index}}</span></td>
                                <td><span class="shadow-sm p-2 rounded d-block">{{$charge->min_distance}} MI</span></td>
                                <td><span class="shadow-sm p-2 rounded d-block">{{$charge->max_distance}} MI</span></td>
                                <td><span class="shadow-sm p-2 rounded d-block">{{env('CURRENCY')}} {{(number_format($charge->charges,2))}} </span></td>
                                <td>
                                    <a class="btn btn-outline-info btn-sm" href="{{route('admin.delivery_charges.edit',$charge->id)}}"><i class="far fa-edit"></i></a>
                                    <form id="delete-charge-{{ $charge->id }}" action="{{ route('admin.delivery_charges.destroy', $charge->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <a href="javascript:void(0);" onclick="confirmDeleteCharge({{ $charge->id }})" class="btn btn-outline-danger btn-sm" title="Delete">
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
        </div>
    </div>
    <div class="modal fade" id="add_charge">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4><b>Add Charges</b></h4>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.delivery_charges.store')}}" method="post" role="form" onsubmit="return validation()">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-4">
                                <label for="min_distance">Minimum Distance:</label>
                            </div>
                            <div class="form-group col-6">
                                <input type="range" onchange="document.getElementById('min_distance_number').value = this.value" value="0" id="min_distance" class="form-control" placeholder="" min="0" max="20" required>
                                <span id="error" class="text-danger"></span>
                            </div>
                            <div class="form-group col-2">
                                <input type="number" name="min_distance" value="0" onchange="document.getElementById('min_distance').value = this.value" id="min_distance_number" class="form-control" min="0" max="20" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-4">
                                <label for="max_distance">Maximum Distance:</label>
                            </div>
                            <div class="form-group col-6">
                                <input type="range" value="0" onchange="document.getElementById('max_distance_number').value = this.value" id="max_distance" class="form-control " placeholder="" min="0" max="20" required>
                            </div>
                            <div class="form-group col-2">
                                <input type="number" value="0" name="max_distance" id="max_distance_number" onchange="document.getElementById('max_distance').value = this.value" class="form-control" min="0" max="20" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-4">
                                <label for="charges">Delivery Charges:</label>
                            </div>
                            <div class="form-group col-8">
                                <input type="number" name="charges" value="0.00" step="0.01" id="charges" class="form-control" placeholder="" min="0" required>
                            </div>
                        </div>
                        <button class="btn btn-success float-right" type="submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('script')
<script>
    $(function() {
        $("#example1").DataTable();
    });

    function validation() {
        var min = document.getElementById('min_distance').value
        var max = document.getElementById('max_distance').value
        if (min >= max) {
            document.getElementById('error').innerHTML = 'Value must be less than max';
            return false;
        } else {
            return true;
        }
    }

</script>
<script>
    function confirmDeleteCharge(id) {
        Swal.fire({
            title: "Are you sure?"
            , text: "Do you really want to delete this charge?"
            , icon: "warning"
            , showCancelButton: true
            , confirmButtonColor: "#3085d6", // Blue
            cancelButtonColor: "#d33", // Red
            confirmButtonText: "Yes, delete it!"
            , cancelButtonText: "Cancel"
            , reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-charge-' + id).submit();
            }
        });
    }

</script>



@endsection
