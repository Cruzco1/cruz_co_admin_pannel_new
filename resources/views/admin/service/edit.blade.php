@extends('layouts.app')

@section('title', 'Edit  Service')
@section('service_nav', 'active')

@section('content')
    <div class="content-header">
       <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Service</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item "><a href="{{route('service.index')}}">Service</a></li>
                    <li class="breadcrumb-item"><a href="">Edit</a></li>
                    <li class="breadcrumb-item active">{{$service->service_name}}</li>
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
                        <form role="form" method="post" action="{{route('service.update',$service->id)}}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="service_name">Service Name</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="text" name="service_name" class="form-control" placeholder="Service Name" value="{{$service->service_name}}" required>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="hidden" name="id" value="{{$service->id}}" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="image">Image</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                @if($service->image)
                                <img width="130" src="{{url('/')}}/images/service_images/{{$service->image}}"/>
                                @else
                                <img width="130" src="{{url('/')}}/images/default.jpg"/>
                                @endif
                                    <input type="file" name="image" class="form-control" placeholder="Choose Image"  style="height: 200px; ">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="base_price">Base Price($0.0)</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="text" name="base_price" class="form-control" value="{{$service->base_price}}" placeholder="Base Price" required >
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="unit_distance_price">Unit Distance Price($0.0)</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="text" name="unit_distance_price" class="form-control" placeholder="Unit Price" value="{{$service->unit_distance_price}}" required >
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="capacity">Capacity(Kg)</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="text" name="capacity" class="form-control" placeholder="Capacity" value="{{$service->capacity}}" required >
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="capacity">Unit Time Price</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="text" value="{{$service->unit_time_price}}" name="unit_time_price" class="form-control" placeholder="Unit Price" required >
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="capacity">Commission(%)</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="number" value="{{$service->commission}}" min="0" max="100" step="0.01" name="commission" class="form-control" placeholder="Commission" required >
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 col-xs-12">
                                    <label for="description">Description</label>
                                </div>
                                <div class="form-group col-md-10 col-xs-12">
                                    <input type="text" name="description" class="form-control" placeholder="Description" value="{{$service->description}}" required >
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
