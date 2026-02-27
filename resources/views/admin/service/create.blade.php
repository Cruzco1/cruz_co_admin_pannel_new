@extends('layouts.app')

@section('title', 'Add Service Types')
@section('service_nav', 'active')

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
                <h1 class="m-0 text-dark">Service</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item "><a href="{{route('service.index')}}">Service</a></li>
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="d-md-inline"><i class="fas fa-plus text-info"></i> Add New Service</h4>
                        <a href="{{route('service.index')}}" class="float-right"><i class="fa fa-angle-left"></i> Back</a>
                    </div>
                    <div class="card-body">
                        <form role="form" method="post" action="{{route('service.store')}}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="service_name">Service Name</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="text" name="service_name" class="form-control" placeholder="Service Name" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="service_name">Service Type</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <select name="service_type" class="form-control" required>
                                        <option value="">Service Type</option>
                                        <option value="small">Small</option>
                                        <option value="medium">Medium</option>
                                        <option value="heavy">Heavy</option>

                                    </select>

                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="image">Image</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="file" name="image" class="form-control" placeholder="Choose Image"  style="height: 200px; ">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="base_price">Base Price($0.0)</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="number" step=0.00 name="base_price" class="form-control" placeholder="Base Price" required >
                                </div>
                            </div>
                           
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="unit_distance_price">Unit Distance Price($0.0)</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="text" name="unit_distance_price" class="form-control" placeholder="Unit Price" required >
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="capacity">Capacity(Kg)</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="text" name="capacity" class="form-control" placeholder="Capacity" required >
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="capacity">Unit Time Price</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="text" name="unit_time_price" class="form-control" placeholder="Unit Price" required >
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="capacity">Commission(%)</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="number" min="0" max="100" step="0.01" name="commission" class="form-control" placeholder="Commission" required >
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="description">Description</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="text" name="description" class="form-control" placeholder="Description" required >
                                </div>
                            </div>
                            <div class="form-row">
                                <button type="submit" class="btn bg-gradient-warning">Add Service</button>
                                <button type="reset" class="btn bg-gradient-danger ml-3">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
