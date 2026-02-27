@extends('layouts.app')

@section('service_nav', 'active')
@section('title', 'Service Types')

@section('content')
    <div class="content-header">
        @if(session()->has('alert'))
            <div class="alert alert-{{ session()->get('alert.type') }}">
                {{ session()->get('alert.message') }}
            </div>
        @endif
        @foreach($errors->all() as $error)
            <p class="alert alert-danger">{{$error}}</p>
        @endforeach
        <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Service</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Service</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card table-responsive">
                        <div class="card-header">
                            <h4 class="d-inline">Services</h4>
                            <a href="{{route('service.create')}}" class="float-right btn bg-gradient-primary"><i class="fa fa-plus"></i> Add Service</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped text-nowrap table-head-fixed" id="example1" >
                            <thead>
                              <tr>
                                    <th>ID</th>
                                    <th>Service Name</th>
                                    <th>Service Type</th>
                                    <th>Service Image</th>
                                    <th>Capacity</th>
                                    <th>Base Price</th>
                                    <th>Unit Distance</th>
                                    <th>Unit Time</th>
                                    <th>Commission</th>
                                    <th>Description</th>
                                    <th>Action</th>

                              </tr>
                            </thead>
                        <tbody>
                            @foreach($services as $index => $service)
                          <tr>
                            <td>{{++$index}}</td>
                            <td>{{$service->service_name}}</td>
                            <td>{{$service->service_type}}</td>
                            <td>
                                @if($service->image)
                                    <img width="130" src="{{asset(env('ASSET_URL').'images/service_images/'.$service->image)}}"/>
                                @else
                                    <img width="130" src="{{asset('images/default.jpg')}}"/>
                                @endif
                            </td>
                            <td>{{$service->capacity}} lbs</td>
                            <td><?php echo env('sign') ?>{{$service->base_price}}</td>
                            <td><?php echo env('sign') ?>{{$service->unit_distance_price}}</td>
                            <td><?php echo env('sign') ?>{{$service->unit_time_price}}</td>
                            <td>{{$service->commission}}%</td>
                            
                            <td>{{$service->description}}</td>
                            
                            <td>
                                <a href="{{route('service.edit',$service->id)}}" class="btn btn-sm btn-outline-info" title="Edit"><i class="fa fa-edit"></i></a>
                                <a href="javascript:void(0);" onclick="$(this).find('form').submit();" class=" btn btn-sm btn-outline-danger" title="Delete">
                             <i class="fas fa-trash-alt"></i>
                              <form action="{{ route('service.destroy', $service->id) }}"
                                    method="post"
                                    onsubmit="return confirm('Do you really want to delete this service?');">
                                  @csrf
                                  @method('delete')
                              </form>
                          </a>
                            </td>
                        </tr>
                        @endforeach
                         </tbody>
                         
                      </table>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('script')
<script>
    $(function () {
      $("#example1").DataTable({

      });

    });
</script>
@endsection
