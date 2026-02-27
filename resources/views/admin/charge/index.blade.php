
@extends('layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
@endsection
@section('charge_nav', 'active')

@section('title', 'Add Charges')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">All Charges</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="">Home</a></li>
                    @if(!$charge)
                      <li class="breadcrumb-item " ><a href="{{route('admin.charge.index')}}">Charges</a></li>
                      <li class="breadcrumb-item active">Add</li>
                    @else
                      <li class="breadcrumb-item active">Charges</li>
                    @endif
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<section class="content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-11">
        @if(!$charge)
        <div class="row justify-content-center">
          <div class="col-md-6">
            <div class="card ">
              <div class="card-header text-center">
                <h4><b>Add Your Charges</b></h4>
              </div>
              <div class="card-body">
                <form role="form" method="post" action="{{route('admin.charge.store')}}">
                  @csrf
                  <div class="form-group">
                    <label for="service_fee">Service Charges</label>
                    <input type="text" class="form-control" name="service_fee" id="service_fee" />
                  </div>
                  <div class="form-group">
                    <label for="tax">Tax </label>
                    <input type="text" class="form-control" name="tax" id="tax" />
                  </div>
                  <div class="form-group">
                    <label for="delivery_fee">Delivery Charges</label>
                    <input type="text" class="form-control" name="delivery_fee" id="delivery_fee" />
                  </div>
                  <div class="form-group">
                    <button type="reset" class="btn bg-gradient-info">Cancel</button>
                    <button type="submit" class="btn bg-gradient-danger">Submit</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="col-md-5 align-self-center ">
            <div class="card py-5">
              <div class="card-body my-4">
                <img class="w-100" src="{{asset(env('ASSET_URL') .'images/banner-in-gif.gif')}}" />
              </div>
            </div>
          </div>
        </div>
        @else
        <div class="row">
          <div class="col-12">
            <div class="card">
                <form role="form" method="post" action="{{ route('admin.charge.update', $charge) }}">
                @csrf
                @method('PUT')
              <div class="card-header text-center">
                <h3><b>Charges Management</b></h3>
                <button type="submit" class="btn btn-success float-right">Update</button>
              </div>
                <div class="card-body">
                    <!--<div class="row justify-content-center">-->
                    <!--   <div class="col-sm-12 text-center pb-4"><h4><b>Delivery Charges Managment</b></h4></div>-->

                    <!--    <div class="col-md-4">-->
                    <!--        <div class="card shadow">-->
                    <!--            <div class="card-body">-->
                    <!--              <div class="row">-->
                    <!--                <div class="col-4">-->
                    <!--                  <img src="{{asset('images/icons/delivery.svg')}}" class="w-100">-->
                    <!--                </div>-->
                    <!--                <div class="col-8">-->
                    <!--                  <p>Fixed Delivery Charges</p>-->
                    <!--                  <input class="border-0 w-100" type="text" name="delivery_fee" value="{{$charge->delivery_fee}}"/>-->
                    <!--                </div>-->
                    <!--              </div>-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--    <div class="col-md-4">-->
                    <!--        <div class="card shadow">-->
                    <!--            <div class="card-body">-->
                    <!--              <div class="row">-->
                    <!--                <div class="col-4">-->
                    <!--                  <img src="{{asset('images/icons/delivery.svg')}}" class="w-100">-->
                    <!--                </div>-->
                    <!--                <div class="col-8">-->
                    <!--                  <p>Initial Distance (Km)</p>-->
                    <!--                  <input class="border-0 w-100" type="text" name="distance" value="{{$charge->distance}}"/>-->
                    <!--                </div>-->
                    <!--              </div>-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--    <div class="col-md-4">-->
                    <!--        <div class="card shadow">-->
                    <!--            <div class="card-body">-->
                    <!--              <div class="row">-->
                    <!--                <div class="col-4">-->
                    <!--                  <img src="{{asset('images/icons/delivery.svg')}}" class="w-100">-->
                    <!--                </div>-->
                    <!--                <div class="col-8">-->
                    <!--                  <p>Charges Per Extra Distance</p>-->
                    <!--                  <input class="border-0 w-100" type="text" name="increment" value="{{$charge->increment}}"/>-->
                    <!--                </div>-->
                    <!--              </div>-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--    </div>-->
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-sm-12 text-center pb-4"><h4><b>Service & Tax Charges Managment</b></h4></div>
                            <div class="col-md-4">
                                <div class="card shadow">
                                    <div class="card-body">
                                      <div class="row">
                                        <div class="col-4">
                                          <img src="{{asset('images/icons/tax.svg')}}" class="w-100">
                                        </div>
                                        <div class="col-8">
                                          <p>Tax (%)</p>
                                          <input class="border-0 w-100" type="text" name="tax" value="{{$charge->tax}}" />
                                        </div>
                                      </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card shadow">
                                    <div class="card-body">
                                      <div class="row">
                                        <div class="col-4">
                                          <img src="{{asset('images/icons/cost.svg')}}" class="w-100">
                                        </div>
                                        <div class="col-8">
                                          <p>Service Charges (%)</p>
                                          <input class="border-0 w-100" type="text" name="service_fee" value="{{$charge->service_fee}}" />
                                        </div>
                                      </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-sm-12 text-center pb-4"><h4><b>Store Charges Managment</b></h4></div>

                            <div class="col-md-4">
                                <div class="card shadow">
                                    <div class="card-body">
                                      <div class="row">
                                        <div class="col-4">
                                          <img src="{{asset('images/icons/sell.svg')}}" class="w-100">
                                        </div>
                                        <div class="col-8">
                                          <p>Store Delivery Commision(%)</p>
                                          <input class="border-0 w-100" type="text" name="restaurant_commission_delivery" value="{{$charge->restaurant_commission_delivery}}"/>
                                        </div>
                                      </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card shadow">
                                    <div class="card-body">
                                      <div class="row">
                                        <div class="col-4">
                                          <img src="{{asset('images/icons/sell.svg')}}" class="w-100">
                                        </div>
                                        <div class="col-8">
                                          <p>Store Pickup Commision(%)</p>
                                          <input class="border-0 w-100" type="text" name="restaurant_commission_pickup" value="{{$charge->restaurant_commission_pickup}}"/>
                                        </div>
                                      </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center">
                       <div class="col-sm-12 text-center pb-4"><h4><b>Driver Commission Managment</b></h4></div>
                        <div class="col-md-4">
                            <div class="card shadow">
                                <div class="card-body">
                                  <div class="row">
                                    <div class="col-4">
                                      <img src="{{asset('images/icons/sell.svg')}}" class="w-100">
                                    </div>
                                    <div class="col-8">
                                      <p>Driver Commission(%)</p>
                                      <input class="border-0 w-100" type="text" name="driver_commission" value="{{$charge->driver_commission}}"/>
                                    </div>
                                  </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                          <div class="col-sm-12 text-center pb-4"><h4><b>Paypal Charges Managment</b></h4></div>
                          <div class="col-md-4">
                              <div class="card shadow">
                                  <div class="card-body">
                                    <div class="row">
                                      <div class="col-4">
                                        <img src="{{asset('images/icons/paypal.svg')}}" class="w-100">
                                      </div>
                                      <div class="col-8">
                                        <p>Paypal Comision(%)</p>
                                        <input class="border-0 w-100" type="text" name="paypal_commission" value="{{$charge->paypal_commission}}"/>
                                      </div>
                                    </div>
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-4">
                              <div class="card shadow">
                                  <div class="card-body">
                                    <div class="row">
                                      <div class="col-4">
                                        <img src="{{asset('images/icons/paypal.svg')}}" class="w-100">
                                      </div>
                                      <div class="col-8">
                                        <p>Paypal Charges</p>
                                        <input class="border-0 w-100" type="text" name="paypal_charges" value="{{$charge->paypal_charges}}"/>
                                      </div>
                                    </div>
                                  </div>
                              </div>
                          </div>
                        </div>
                </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        @endif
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
