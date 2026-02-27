@extends('layouts.app')
@section('title','Orders History')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/toastr/toastr.min.css')}}">

@endsection
@section('order_history_nav', 'active')

@section('content')
    <div class="content-header">
        @if(session()->has('alert'))
            <div class="alert alert-{{ session()->get('alert.type') }}">
                {{ session()->get('alert.message') }}
            </div>
        @endif
        <!-- /.container-fluid -->
    </div>
    <section class="content">
<div class="container-fluid"> 
<div class="row">
          <div class="col-12 col-lg-12">
            <div class="card  card-tabs">
              <div class="card-header p-0 pt-1" >
                <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="custom-tabs-one-assign-tab" data-toggle="pill" href="#custom-tabs-one-assign" role="tab" aria-controls="custom-tabs-one-assign" aria-selected="false">Ongoing Orders</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-one-complete-tab" data-toggle="pill" href="#custom-tabs-one-complete" role="tab" aria-controls="custom-tabs-one-complete" aria-selected="false">Completed</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-one-cancel-tab" data-toggle="pill" href="#custom-tabs-one-cancel" role="tab" aria-controls="custom-tabs-one-cancel" aria-selected="false">Canceled</a>
                  </li>
                </ul>
              </div>
              <div class="card-body pt-0">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    
                    

<!-------------------------------------------------------------------assign---------------------------------------------------------------------->

<div class="tab-pane fade show active" id="custom-tabs-one-assign" role="tabpanel" aria-labelledby="custom-tabs-one-assign-tab">
<div class="row">
<div class="col-3 p-0 border-right">
    <form action="" method="get">
        <label>Filter From:</label>
        <input type="date" class="form-control" name="from" value="{{$from}}">
        <label>Till:</label>
        <input type="date" class="form-control" name="till" value="{{$till}}">
        <button class="btn btn-success w-100 mt-2">Find</button>
    </form>
    <hr>
    @if($orders->count() > 0)
    <input type="text" placeholder="Enter Order no" class="form-control mt-4 pb-3 border-top-0 border-left-0 border-right-0 border-bottom w-100">
    @foreach($orders->groupBy('order_no') as $index => $order)
    <div class="card m-0" id="orderCard{{$order[0]->order_no}}">
        <div class="card-body pb-0"  onclick="getAssOrderDetail({{$order[0]->id}}, '{{$order[0]->order_no}}')">
            <h6><b>Order No: {{$order[0]->order_no}}</b></h6>
            <h6>{{$order->count()}} Items for {{env('CURRENCY')}} {{$order[0]->sub_total}}</h6>
            <h6>{{date('d M h:i A', strtotime($order[0]->created_at))}}</h6>
        </div>
    </div>
    @endforeach
    {{$orders->links()}}
    @else
    <div class="text-center mt-5 pt-5">
        <h5>No Order Available</h5>
    </div>
    @endif
    
</div>

<div class="col-9 pt-3">
    @if($orders->count() == 0)
    <div class="text-center">
        <img src="{{asset('images/nostore.png')}}" width="60%" class="d-sm-inline d-none">
        <img src="{{asset('images/nostore.png')}}" width="100%" class="d-sm-none d-block">
    </div>
    @else
    <div id="assActionBtn">
        @foreach($orders->groupBy('order_no') as $index => $order)
        @if($order[0]->status == 'pending' || $order[0]->status == 'prepairing')
        <a class="btn btn-danger mx-2" href="{{route('admin.delete_order',$order[0]->order_no)}}">Cancel</a>
        @endif
        <a target="_blank" href="{{route('admin.print_order',$order[0]->order_no)}}" class="btn btn-secondary">Print Order</a>
             <div class="row pt-3">
                 <div class="col-md-4">
                     <h5 class=""><b>User Info</b></h5>
                     <h5 class="">{{$orders[0]->user->name}}</h5>
                     <h5 class="">{{$orders[0]->user->phone}}</h5>
                 </div>
          
                @if($orders[0]->driver)
                     <div class="col-md-4">
                         <h5 class=""><b>Driver Info</b></h5>
                         <h5 class="">{{$orders[0]->driver->name}}</h5>
                         <h5 class="">{{$orders[0]->driver->phone}}</h5>
                     </div>
                @endif     
                 <div class="col-md-4">
                     <h5 class=""><b>Merchant Info</b></h5>
                     <h5 class="">{{$orders[0]->restaurant->name}}</h5>
                     <h5 class="">{{$orders[0]->restaurant->phone}}</h5>
                 </div>
            </div>    
        @break
        @endforeach
    </div>
    <hr>
    <div class="row">
        <div class="col-12">
            <h4>Store Items</h4>
            <table class="table table-head-fixed text-nowrap" id="example1">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Addon</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                @foreach($orders->groupBy('order_no') as $index => $order)
 
                <tbody id="assTableBody">
                    @foreach($order as $index1 => $singleOrder)
                        <tr>
                            <td>
                                <div class="row">
                                    
                                    <div class="col-3">
                                                                            @if($singleOrder->product->image)
                                                                            <img src="{{asset('images/product/small').'/'.$singleOrder->product->image}}" width="96">
                                                                            @else
                                                                            <img src="{{asset('images/default.jpg')}}" width="96">
                                                                            @endif
                                                                        </div>
                                    
                                    <div class="col-9">
                                        <h5>{{$singleOrder->product->name}}</h5>
                                        <p> <b>Special Instructions:</b><br> {{$singleOrder->product_instruction!=null ?  $singleOrder->product_instruction : "Not available" }}</p>
                                        @foreach($singleOrder->order_addon as $addonss)
                                            {{$addonss->addon->add_on_title->title}}
                                                <ul>
                                                    <li>
                                                    <span> <small> {{$addonss->addon->name}} </span>   
                                                    @if($addonss->addon->is_required==1)
                                                        ( Required )
                                                    @else
                                                        ( Optional )
                                                    @endif
                                                    =  ${{$addonss->addon->price}}
                                                    </br></small>    
                                                    </li>
                                                </ul>
                                        @endforeach
                                    </div>
                                    
                                </div>
                            
                            </td>
                            
                            @php
                            $price = 0;
                            foreach($singleOrder->order_addon as $addonss){
                                $price += $addonss->addon->price;
                            }
                            @endphp
                            <td>{{$singleOrder->qty}}</td>
                            <td>{{env('CURRENCY')}} {{$singleOrder->product->price + $price}}</td>
                            <td>{{env('CURRENCY')}} {{$price}}</td>
                            <td>{{env('CURRENCY')}} {{number_format((($singleOrder->product->price + $price) * $singleOrder->qty),2)}}</td>
                        </tr>
                        @endforeach
                </tbody>
                <tfoot id="assTotalBill">
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Sub total</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->sub_total, 2, '.', '') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Delivery fee</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->delivery_charges, 2, '.', '') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Discount</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->offer_discount, 2, '.', '') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Driver Tip</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->driver_tip, 2, '.', '') }}</td>
                                                            </tr>
                                                            
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Service Fee</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->service_fee, 2, '.', '') }}</td>
                                                            </tr>
                                                            
                                                             <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Tax({{($order[0]->tax)}}%)</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)((($order[0]->tax) * ($order[0]->sub_total))/100), 2, '.', '') }}</td>
                                                            </tr>
                                                            
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Total Bill</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->total, 2, '.', '') }}</td>
                                                            </tr>
                                                        </tfoot>
                
                @break
                @endforeach
            </table>
        </div>
    </div>
    @endif
</div>

</div>
</div>

<!-------------------------------------------------------------------complete---------------------------------------------------------------------->

<div class="tab-pane fade" id="custom-tabs-one-complete" role="tabpanel" aria-labelledby="custom-tabs-one-complete-tab">
<div class="row">
<div class="col-3 p-0 border-right">
    <form action="" method="get">
        <label>Filter From:</label>
        <input type="date" class="form-control" name="from" value="{{$from}}">
        <label>Till:</label>
        <input type="date" class="form-control" name="till" value="{{$till}}">
        <button class="btn btn-success w-100 mt-2">Find</button>
    </form>
    <hr>
    @if($completedOrders->count() > 0)
    <input type="text" placeholder="Enter Order no" class="form-control mt-4 pb-3 border-top-0 border-left-0 border-right-0 border-bottom w-100">
    @foreach($completedOrders->groupBy('order_no') as $index => $order)
    <div class="card m-0" id="orderCard{{$order[0]->order_no}}">
        <div class="card-body pb-0"  onclick="getCompOrderDetail({{$order[0]->id}}, '{{$order[0]->order_no}}')">
            <h6><b>Order No: {{$order[0]->order_no}}</b></h6>
            <h6>{{$order->count()}} Items for {{env('CURRENCY')}} {{$order[0]->sub_total}}</h6>
            <h6>{{date('d M h:i A', strtotime($order[0]->created_at))}}</h6>
        </div>
    </div>
    @endforeach
    @else
    <div class="text-center mt-5 pt-5">
        <h5>No Order Available</h5>
    </div>
    @endif
    
</div>
<div class="col-9 pt-3">
    @if($completedOrders->count() == 0)
    <div class="text-center">
        <img src="{{asset('images/nostore.png')}}" width="60%" class="d-sm-inline d-none">
        <img src="{{asset('images/nostore.png')}}" width="100%" class="d-sm-none d-block">
    </div>
    @else
    <div id="compActionBtn">
        @foreach($completedOrders->groupBy('order_no') as $index => $order)
        <a target="_blank" href="{{route('admin.print_order',$order[0]->order_no)}}" class="btn btn-secondary">Print Order</a>
             <div class="row pt-3">
                 <div class="col-md-4">
                     <h5 class=""><b>User Info</b></h5>
                     <h5 class="">{{$orders[0]->user->name}}</h5>
                     <h5 class="">{{$orders[0]->user->phone}}</h5>
                 </div>
          
                @if($orders[0]->driver)
                     <div class="col-md-4">
                         <h5 class=""><b>Driver Info</b></h5>
                         <h5 class="">{{$orders[0]->driver->name}}</h5>
                         <h5 class="">{{$orders[0]->driver->phone}}</h5>
                     </div>
                @endif     
                 <div class="col-md-4">
                     <h5 class=""><b>Merchant Info</b></h5>
                     <h5 class="">{{$orders[0]->restaurant->name}}</h5>
                     <h5 class="">{{$orders[0]->restaurant->phone}}</h5>
                 </div>
            </div>
        @break
        @endforeach
    </div>
    <hr>
    <div class="row">
        <div class="col-12">
            <h4>Store Items</h4>
            <table class="table table-head-fixed text-nowrap" id="example1">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Addon</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                @foreach($completedOrders->groupBy('order_no') as $index => $order)

                <tbody id="compTableBody">
                    @foreach($order as $index1 => $singleOrder)
                        <tr>
                            <td>
                                <div class="row">
                                    
                                    <div class="col-3">
                                                                            @if($singleOrder->product->image)
                                                                            <img src="{{asset('images/product/small').'/'.$singleOrder->product->image}}" width="96">
                                                                            @else
                                                                            <img src="{{asset('images/default.jpg')}}" width="96">
                                                                            @endif
                                                                        </div>
                                    
                                    <div class="col-9">
                                        <h5>{{$singleOrder->product->name}}</h5>
                                        <p> <b>Special Instructions:</b><br> {{$singleOrder->product_instruction!=null ?  $singleOrder->product_instruction : "Not available" }}</p>
                                        @foreach($singleOrder->order_addon as $addonss)
                                            {{$addonss->addon->add_on_title->title}}
                                                <ul>
                                                    <li>
                                                    <span> <small> {{$addonss->addon->name}} </span>   
                                                    @if($addonss->addon->is_required==1)
                                                        ( Required )
                                                    @else
                                                        ( Optional )
                                                    @endif
                                                    =  ${{$addonss->addon->price}}
                                                    </br></small>    
                                                    </li>
                                                </ul>
                                        @endforeach
                                    </div>
                                    
                                </div>
                            
                            </td>
                            
                            @php
                            $price = 0;
                            foreach($singleOrder->order_addon as $addonss){
                                $price += $addonss->addon->price;
                            }
                            @endphp
                            <td>{{$singleOrder->qty}}</td>
                            <td>{{env('CURRENCY')}} {{$singleOrder->product->price + $price}}</td>
                                                        <td>{{env('CURRENCY')}} {{ $price}}</td>
                            <td>{{env('CURRENCY')}} {{number_format((($singleOrder->product->price + $price) * $singleOrder->qty),2)}}</td>
                        </tr>
                        @endforeach
                </tbody>
                <tfoot id="compTotalBill">
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Sub total</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->sub_total, 2, '.', '') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Delivery fee</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->delivery_charges, 2, '.', '') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Discount</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->offer_discount, 2, '.', '') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Driver Tip</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->driver_tip, 2, '.', '') }}</td>
                                                            </tr>
                                                            
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Service Fee</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->service_fee, 2, '.', '') }}</td>
                                                            </tr>
                                                            
                                                             <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Tax({{($order[0]->tax)}}%)</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)((($order[0]->tax) * ($order[0]->sub_total))/100), 2, '.', '') }}</td>
                                                            </tr>
                                                            
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Total Bill</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->total, 2, '.', '') }}</td>
                                                            </tr>
                                                        </tfoot>
                                                        
                      @break
                @endforeach
            </table>
            
                <div class="row pt-3" id="completeorderimage">
                    @if($order[0]->image)
                    <div class="col-md-6">
                         <h3>Pickup Image</h3>
                         <img src="{{url('/')}}/images/order_images/{{$order[0]->image}}" class="w-100 img-fluid">
                    </div>
                    @endif
                    @if($order[0]->deliver_image)
                    <div class="col-md-6">
                         <h3>Drop Image</h3>
                         <img src="{{url('/')}}/images/order_images/{{$order[0]->deliver_image}}" class="w-100 img-fluid">
                    </div>
                     @endif
                </div>
           
        </div>
    </div>
    @endif
</div>
</div>
</div>

<!-------------------------------------------------------------------cancel---------------------------------------------------------------------->

<div class="tab-pane fade" id="custom-tabs-one-cancel" role="tabpanel" aria-labelledby="custom-tabs-one-cancel-tab">
<div class="row">
<div class="col-3 p-0 border-right">
    <form action="" method="get">
        <label>Filter From:</label>
        <input type="date" class="form-control" name="from" value="{{$from}}">
        <label>Till:</label>
        <input type="date" class="form-control" name="till" value="{{$till}}">
        <button class="btn btn-success w-100 mt-2">Find</button>
    </form>
    <hr>
    @if($cancelledOrders->count() > 0)
    <input type="text" placeholder="Enter Order no" class="form-control mt-4 pb-3 border-top-0 border-left-0 border-right-0 border-bottom w-100">
    @foreach($cancelledOrders->groupBy('order_no') as $index => $order)
    <div class="card m-0" id="orderCard{{$order[0]->order_no}}">
        <div class="card-body pb-0"  onclick="getCancOrderDetail({{$order[0]->id}}, '{{$order[0]->order_no}}')">
            <h6><b>Order No: {{$order[0]->order_no}}</b></h6>
            <h6>{{$order->count()}} Items for {{env('CURRENCY')}} {{$order[0]->sub_total}}</h6>
            <h6>{{date('d M h:i A', strtotime($order[0]->created_at))}}</h6>
        </div>
    </div>
    @endforeach
    @else
    <div class="text-center mt-5 pt-5">
        <h5>No Order Available</h5>
    </div>
    @endif
    
</div>
<div class="col-9 pt-3">
    @if($cancelledOrders->count() == 0)
    <div class="text-center">
        <img src="{{asset('images/nostore.png')}}" width="60%" class="d-sm-inline d-none">
        <img src="{{asset('images/nostore.png')}}" width="100%" class="d-sm-none d-block">
    </div>
    @else
    <div id="cancActionBtn">
        @foreach($cancelledOrders->groupBy('order_no') as $index => $order)
        <a target="_blank" href="{{route('admin.print_order',$order[0]->order_no)}}" class="btn btn-secondary">Print Order</a>
              <div class="row pt-3">
                 <div class="col-md-4">
                     <h5 class=""><b>User Info</b></h5>
                     <h5 class="">{{$orders[0]->user->name}}</h5>
                     <h5 class="">{{$orders[0]->user->phone}}</h5>
                 </div>
          
                @if($orders[0]->driver)
                     <div class="col-md-4">
                         <h5 class=""><b>Driver Info</b></h5>
                         <h5 class="">{{$orders[0]->driver->name}}</h5>
                         <h5 class="">{{$orders[0]->driver->phone}}</h5>
                     </div>
                @endif     
                 <div class="col-md-4">
                     <h5 class=""><b>Merchant Info</b></h5>
                     <h5 class="">{{$orders[0]->restaurant->name}}</h5>
                     <h5 class="">{{$orders[0]->restaurant->phone}}</h5>
                 </div>
            </div>
        @break
        @endforeach
    </div>
    <hr>
    <div class="row">
        <div class="col-12">
            <h4>Store Items</h4>
            <table class="table table-head-fixed text-nowrap" id="example1">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Addon</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                @foreach($cancelledOrders->groupBy('order_no') as $index => $order)
                
                <tbody id="cancTableBody">
                    @foreach($order as $index1 => $singleOrder)
                        <tr>
                            <td>
                                <div class="row">
                                    
                                    <div class="col-3">
                                        @if($singleOrder->product->image)
                                        <img src="{{asset('images/product/small').'/'.$singleOrder->product->image}}" width="96">
                                        @else
                                        <img src="{{asset('images/default.jpg')}}" width="96">
                                        @endif
                                    </div>
                                    
                                    <div class="col-9">
                                        <h5>{{$singleOrder->product->name}}</h5>
                                        <p> <b>Special Instructions:</b><br> {{$singleOrder->product_instruction!=null ?  $singleOrder->product_instruction : "Not available" }}</p>
                                        @foreach($singleOrder->order_addon as $addonss)
                                            {{$addonss->addon->add_on_title->title}}
                                                <ul>
                                                    <li>
                                                    <span> <small> {{$addonss->addon->name}} </span>   
                                                    @if($addonss->addon->is_required==1)
                                                        ( Required )
                                                    @else
                                                        ( Optional )
                                                    @endif
                                                    =  ${{$addonss->addon->price}}
                                                    </br></small>    
                                                    </li>
                                                </ul>
                                        @endforeach
                                    </div>
                                    
                                </div>
                            
                            </td>
                            
                            @php
                            $price = 0;
                            foreach($singleOrder->order_addon as $addonss){
                                $price += $addonss->addon->price;
                            }
                            @endphp
                            <td>{{$singleOrder->qty}}</td>
                            <td>{{env('CURRENCY')}} {{$singleOrder->product->price + $price}}</td>
                                                        <td>{{env('CURRENCY')}} {{$price}}</td>
                            <td>{{env('CURRENCY')}} {{number_format((($singleOrder->product->price + $price) * $singleOrder->qty),2)}}</td>
                        </tr>
                        @endforeach
                </tbody>
                <tfoot id="cancTotalBill">
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Sub total</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->sub_total, 2, '.', '') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Delivery fee</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->delivery_charges, 2, '.', '') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Discount</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->offer_discount, 2, '.', '') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Driver Tip</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->driver_tip, 2, '.', '') }}</td>
                                                            </tr>
                                                            
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Service Fee</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->service_fee, 2, '.', '') }}</td>
                                                            </tr>
                                                            
                                                             <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Tax({{($order[0]->tax)}}%)</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)((($order[0]->tax) * ($order[0]->sub_total))/100), 2, '.', '') }}</td>
                                                            </tr>
                                                            
                                                            <tr>
                                                                <td></td>
                                                                <td></td>
                                                                <td class="edit-order d-none"></td>
                                                                <td class="edit-order d-none"></td>
                                                                <th>Total Bill</th>
                                                                <td>{{env('CURRENCY')}} {{number_format((float)$order[0]->total, 2, '.', '') }}</td>
                                                            </tr>
                                                        </tfoot>
                      @break
                @endforeach
            </table>
        </div>
    </div>
    @endif
</div>
</div>
</div>

</div>
</div>
<!-- /.card -->
</div>
</div>
</div>
</div>
</section>
@endsection
@section('script')
<script src="{{asset(env('ASSET_URL') .'plugins/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset(env('ASSET_URL') .'plugins/datatables-bs4/js/dataTables.bootstrap4.js')}}"></script>
<script src="{{asset(env('ASSET_URL') .'plugins/toastr/toastr.min.js')}}"></script>
<script>
  setInterval(refresh,120000);
  function refresh(){
    location.reload();
  }

  </script>
<script>
    var currency = "{{env('CURRENCY')}}";
    var status = '';
    
    
    function getAssOrderDetail(id, order_no){
        var x = $('#orderCard'+order_no).siblings();
        for (i = 1; i < x.length; i++) {
            x[i].style.background = '#ffffff';
            x[i].style.color = '#000000';
            console.log(x[i]);
        }
        $('#orderCard'+order_no).css('background-color','#11bb71');
        $('#orderCard'+order_no).css('color','#ffffff');
        $('#assTableBody').html('<h4>Wait a second.....</h4>');
        $('#assTotalBill').html('');
        var pendTBody = '';
        var pendTFoot = '';
        var currency = "{{env('CURRENCY')}}";
        $.ajax({
            type: "GET",
            url: "{{url('admin/show_order/')}}/"+order_no,
            dataType:'json',
            success: function(data){
                // console.log(data);
                if(data.status){
                    data.order.forEach(function (element, index){
                        
                        
                        pendTBody += `
                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-3">`;
                                            if(element.product.image)
                        {pendTBody += `      <img src="{{asset('images/product/small')}}/`+element.product.image+`" width="96">`;}
                                            else
                        {pendTBody += `      <img src="{{asset('images/default.jpg')}}" width="96">`;}
                        
                        pendTBody += `  </div>
                                        <div class="col-9">
                                            <h5>`+element.product.name+`</h5>
                                            <p> <b>Special Instructions:</b><br>`;
                                            
                                            if(element.product_instruction!=null)
                        {pendTBody += element.product_instruction+`</p>`;}
                                            else
                        {pendTBody +=` Not available </p>`;}                    
                                            
                        
                        
                                            var price = 0;
                                            var addon = 0;
                                            element.order_addon.forEach(function (addonss,index1){
                                                addon = addon + Number(addonss.addon.price);
                                                price = Number(price) + Number(addonss.addon.price);

                        
                        pendTBody += addonss.addon.add_on_title.title;
                        pendTBody += `<ul>
                                        <li>
                                        <span><small>`+ addonss.addon.name +`</span>`;
                                        
                                              if(addonss.addon.is_required==1)
                                                
                        {pendTBody +=   `( Required ) = `;}
                                                else
                        {pendTBody +=   `( Optional ) = `;}    
                        
                        pendTBody +=            currency + addonss.addon.price;
                        pendTBody +=    `</br></small></li></ul>`;
                                                
                                                             
                                                                                
                                               
                                                                                
                                                                                
                                                                                
                                                                                
                                                
                        // pendTBody += `      <span><small><b>. </b> `+addonss.addon.name+` </small></span> `+ (addonss.addon.is_required) + `( Required )` +`( Optional )`;
                                            });
                        pendTBody += `  </div>
                                    </div>
                                </td>
                                <td>`+element.qty+`</td>
                                <td>`+currency+` `+(Number(element.product.price) )+`</td>
                                <td>`+currency+` `+( Number(addon))+`</td>
                                <td>`+currency+` `+((Number(element.product.price) + Number(price)) * element.qty).toFixed(2)+`</td>
                                <td class="edit-order d-none">
                                    <label class="switch">
                                      <input type="checkbox" onchange = "change_status(`+element.product_id+`)"`; 
                                            if(element.product.status == 1){ 
                        pendTBody += `        checked `; 
                                            }
                        pendTBody += `  >
                                      <span class="slider round"></span>
                                    </label>
                                </td>
                               <td class="edit-order d-none">
                                    <span class="btn btn-primary btn-sm" data-toggle="modal" data-target="#add-product" onclick="setOrderId(`+element.id+`)"><i class="fas fa-sync"></i></span>
                                    <a class="btn btn-danger btn-sm" href="{{url('admin/order/delete_item')}}/`+element.product_id+`"><i class="fa fa-trash-alt " title="Remove Product"></i></a>    
                                </td>
                            </tr>    
                        `; 
                    });
                    
                                        pendTFoot += `
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Sub total</th>
                            <td>`+currency+` `+parseFloat(data.order[0].sub_total).toFixed(2) +`</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Delivery fee</th>
                            <td>`+currency+` `+parseFloat(data.order[0].delivery_charges).toFixed(2)+`</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Discount</th>
                            <td>`+currency+` `+parseFloat(data.order[0].offer_discount).toFixed(2)+`</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Driver Tip</th>
                            <td>`+currency+` `+parseFloat(data.order[0].driver_tip).toFixed(2)+`</td>
                        </tr>
                        
                        
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Service Fee</th>
                            <td>`+currency+` `+parseFloat(data.order[0].service_fee).toFixed(2)+`</td>
                        </tr>
                        
                        
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Tax(` +data.order[0].tax +` %) </th>
                            <td>`+currency+` `+parseFloat((data.order[0].tax/100)*data.order[0].sub_total).toFixed(2)+`</td>
                        </tr>
                        
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Total Bill</th>
                            <td>`+currency+` `+parseFloat(data.order[0].total).toFixed(2)+`</td>
                        </tr>
                    `;
                    
                            var actBtn = `
                            <form action="{{route('admin.reassign_driver')}}"  method="post">
                                @csrf
                                <input type="hidden" name="order_no" value="`+data.order[0].order_no+`">
                                <button class="btn btn-primary btn-sm float-right" type="submit">Reassign Order</button>
                            </form>
                            <a target="_blank" href="{{url('admin/print_order')}}/`+order_no+`" class="btn btn-secondary">Print Order</a>
                            <div class="row pt-3">
                                 <div class="col-md-4">
                                     <h5 class=""><b>User Info</b></h5>
                                     <h5 class="">`+data.order[0].user.name+`</h5>
                                     <h5 class="">`+data.order[0].user.phone+`</h5>
                                       <h5 class=""><b>Delivery Address</b></h5>
                             <h5 class="">`+data.order[0].delivery_address+`</h5>
                                 </div>`;
                                 if(data.order[0].driver != null && data.order[0].driver){
                         actBtn += `  <div class="col-md-4">
                                     <h5 class=""><b>Driver Info</b></h5>
                                     <h5 class="">`+data.order[0].driver.name+`</h5>
                                     <h5 class="">`+data.order[0].driver.phone+`</h5>
                                 </div>`;
                                 }
                         actBtn += `  <div class="col-md-4">
                                     <h5 class=""><b>Merchant Info</b></h5>
                                     <h5 class="">`+data.order[0].restaurant.name+`</h5>
                                     <h5 class="">`+data.order[0].restaurant.phone+`</h5>
                                 </div>
                            </div>
        `;
        $('#assActionBtn').html(actBtn);
                    
                    $('#assTableBody').html(pendTBody);
                    $('#assTotalBill').html(pendTFoot);
                }else{
                    toastr.error('Invalid action performed');
                }
            },
            error: function(data){
                alert('Something went wrong. Try reloading the page or contact customer support center.');
            }
    
          });

    }
    function getCompOrderDetail(id, order_no){
        var x = $('#orderCard'+order_no).siblings();
        for (i = 1; i < x.length; i++) {
            x[i].style.background = '#ffffff';
            x[i].style.color = '#000000';
        }
        $('#orderCard'+order_no).css('background-color','#11bb71');
        $('#orderCard'+order_no).css('color','#ffffff');
        $('#compTableBody').html('<h4>Wait a second.....</h4>');
        $('#compTotalBill').html('');
        var pendTBody = '';
        var pendTFoot = '';
        var currency = "{{env('CURRENCY')}}";
        $.ajax({
            type: "GET",
            url: "{{url('admin/show_order/')}}/"+order_no,
            dataType:'json',
            success: function(data){
                if(data.status){
                    data.order.forEach(function (element, index){
                        pendTBody += `
                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-3">`;
                                            if(element.product.image)
                        {pendTBody += `      <img src="{{asset('images/product/small')}}/`+element.product.image+`" width="96">`;}
                                            else
                        {pendTBody += `      <img src="{{asset('images/default.jpg')}}" width="96">`;}
                        
                        pendTBody += `  </div>
                                        <div class="col-9">
                                            <h5>`+element.product.name+`</h5>
                                            <p> <b>Special Instructions:</b><br>`;
                                            
                                            if(element.product_instruction!=null)
                        {pendTBody += element.product_instruction+`</p>`;}
                                            else
                        {pendTBody +=` Not available </p>`;}                    
                                            
                        
                        
                                            var price = 0;
                                            var addon = 0;
                                            element.order_addon.forEach(function (addonss,index1){
                                                                                                addon = addon +Number(addonss.addon.price);
                                                price = Number(price) + Number(addonss.addon.price);

                        
                        pendTBody += addonss.addon.add_on_title.title;
                        pendTBody += `<ul>
                                        <li>
                                        <span><small>`+ addonss.addon.name +`</span>`;
                                        
                                              if(addonss.addon.is_required==1)
                                                
                        {pendTBody +=   `( Required ) = `;}
                                                else
                        {pendTBody +=   `( Optional ) = `;}    
                        
                        pendTBody +=            currency + addonss.addon.price;
                        pendTBody +=    `</br></small></li></ul>`;
                                                
                                                             
                                                                                
                                               
                                                                                
                                                                                
                                                                                
                                                                                
                                                
                        // pendTBody += `      <span><small><b>. </b> `+addonss.addon.name+` </small></span> `+ (addonss.addon.is_required) + `( Required )` +`( Optional )`;
                                            });
                        pendTBody += `  </div>
                                    </div>
                                </td>
                                <td>`+element.qty+`</td>
                                <td>`+currency+` `+(Number(element.product.price) )+`</td>
                                <td>`+currency+` `+(Number(addon))+`</td>
                                <td>`+currency+` `+((Number(element.product.price) + Number(price)) * element.qty).toFixed(2)+`</td>
                                <td class="edit-order d-none">
                                    <label class="switch">
                                      <input type="checkbox" onchange = "change_status(`+element.product_id+`)"`; 
                                            if(element.product.status == 1){ 
                        pendTBody += `        checked `; 
                                            }
                        pendTBody += `  >
                                      <span class="slider round"></span>
                                    </label>
                                </td>
                               <td class="edit-order d-none">
                                    <span class="btn btn-primary btn-sm" data-toggle="modal" data-target="#add-product" onclick="setOrderId(`+element.id+`)"><i class="fas fa-sync"></i></span>
                                    <a class="btn btn-danger btn-sm" href="{{url('admin/order/delete_item')}}/`+element.product_id+`"><i class="fa fa-trash-alt " title="Remove Product"></i></a>    
                                </td>
                            </tr>    
                        `; 
                    });
                    
                                        pendTFoot += `
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Sub total</th>
                            <td>`+currency+` `+parseFloat(data.order[0].sub_total).toFixed(2) +`</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Delivery fee</th>
                            <td>`+currency+` `+parseFloat(data.order[0].delivery_charges).toFixed(2)+`</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Discount</th>
                            <td>`+currency+` `+parseFloat(data.order[0].offer_discount).toFixed(2)+`</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Driver Tip</th>
                            <td>`+currency+` `+parseFloat(data.order[0].driver_tip).toFixed(2)+`</td>
                        </tr>
                        
                        
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Service Fee</th>
                            <td>`+currency+` `+parseFloat(data.order[0].service_fee).toFixed(2)+`</td>
                        </tr>
                        
                        
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Tax(` +data.order[0].tax +` %) </th>
                            <td>`+currency+` `+parseFloat((data.order[0].tax/100)*data.order[0].sub_total).toFixed(2)+`</td>
                        </tr>
                        
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Total Bill</th>
                            <td>`+currency+` `+parseFloat(data.order[0].total).toFixed(2)+`</td>
                        </tr>
                    `;
                    
                         var actBtn = `
                            <a target="_blank" href="{{url('admin/print_order')}}/`+order_no+`" class="btn btn-secondary">Print Order</a>
                            <div class="row pt-3">
                                 <div class="col-md-4">
                                     <h5 class=""><b>User Info</b></h5>
                                     <h5 class="">`+data.order[0].user.name+`</h5>
                                     <h5 class="">`+data.order[0].user.phone+`</h5>
                                       <h5 class=""><b>Delivery Address</b></h5>
                             <h5 class="">`+data.order[0].delivery_address+`</h5>
                                 </div>`;
                                 if(data.order[0].driver != null && data.order[0].driver){
                         actBtn += `  <div class="col-md-4">
                                     <h5 class=""><b>Driver Info</b></h5>
                                     <h5 class="">`+data.order[0].driver.name+`</h5>
                                     <h5 class="">`+data.order[0].driver.phone+`</h5>
                                 </div>`;
                                 }
                         actBtn +=`   <div class="col-md-4">
                                     <h5 class=""><b>Merchant Info</b></h5>
                                     <h5 class="">`+data.order[0].restaurant.name+`</h5>
                                     <h5 class="">`+data.order[0].restaurant.phone+`</h5>
                                 </div>
                            </div>
                        `;
        
        var orderimages = `<div class="col-md-6">
                                 <h3>Pickup Image</h3>
                                 <img src="{{url('/')}}/images/order_images/`+data.order[0].image+`" class="w-100 img-fluid">
                            </div>
                            <div class="col-md-6">
                                 <h3>Drop Image</h3>
                                 <img src="{{url('/')}}/images/order_images/`+data.order[0].deliver_image+`" class="w-100 img-fluid">
                            </div>`;
        $('#completeorderimage').html(orderimages);
        
        $('#compActionBtn').html(actBtn);
                    
                    $('#compTableBody').html(pendTBody);
                    $('#compTotalBill').html(pendTFoot);
                }else{
                    toastr.error('Invalid action performed');
                }
            },
            error: function(data){
                alert('Something went wrong. Try reloading the page or contact customer support center.');
            }
    
          });
   
    }
    function getCancOrderDetail(id, order_no){
        var x = $('#orderCard'+order_no).siblings();
        for (i = 1; i < x.length; i++) {
            x[i].style.background = '#ffffff';
            x[i].style.color = '#000000';
        }
        $('#orderCard'+order_no).css('background-color','#01b04e');
        $('#orderCard'+order_no).css('color','#ffffff');
        $('#cancTableBody').html('<h4>Wait a second.....</h4>');
        $('#cancTotalBill').html('');
        var pendTBody = '';
        var pendTFoot = '';
        var currency = "{{env('CURRENCY')}}";
        $.ajax({
            type: "GET",
            url: "{{url('admin/show_order/')}}/"+order_no,
            dataType:'json',
            success: function(data){
                if(data.status){
                    data.order.forEach(function (element, index){
                        pendTBody += `
                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-3">`;
                                            if(element.product.image)
                        {pendTBody += `      <img src="{{asset('images/product/small')}}/`+element.product.image+`" width="96">`;}
                                            else
                        {pendTBody += `      <img src="{{asset('images/default.jpg')}}" width="96">`;}
                        
                        pendTBody += `  </div>
                                        <div class="col-9">
                                            <h5>`+element.product.name+`</h5>
                                            <p> <b>Special Instructions:</b><br>`;
                                            
                                            if(element.product_instruction!=null)
                        {pendTBody += element.product_instruction+`</p>`;}
                                            else
                        {pendTBody +=` Not available </p>`;}                    
                                            
                        
                        
                                            var price = 0;
                                            var addon = 0;
                                            element.order_addon.forEach(function (addonss,index1){
                                                                                                addon = addon + Number(addonss.addon.price);
                                                price = Number(price) + Number(addonss.addon.price);

                        
                        pendTBody += addonss.addon.add_on_title.title;
                        pendTBody += `<ul>
                                        <li>
                                        <span><small>`+ addonss.addon.name +`</span>`;
                                        
                                              if(addonss.addon.is_required==1)
                                                
                        {pendTBody +=   `( Required ) = `;}
                                                else
                        {pendTBody +=   `( Optional ) = `;}    
                        
                        pendTBody +=            currency + addonss.addon.price;
                        pendTBody +=    `</br></small></li></ul>`;
                                                
                                                             
                                                                                
                                               
                                                                                
                                                                                
                                                                                
                                                                                
                                                
                        // pendTBody += `      <span><small><b>. </b> `+addonss.addon.name+` </small></span> `+ (addonss.addon.is_required) + `( Required )` +`( Optional )`;
                                            });
                        pendTBody += `  </div>
                                    </div>
                                </td>
                                <td>`+element.qty+`</td>
                                <td>`+currency+` `+(Number(element.product.price) )+`</td>
                                                                <td>`+currency+` `+( Number(addon))+`</td>
                                <td>`+currency+` `+((Number(element.product.price) + Number(price)) * element.qty).toFixed(2)+`</td>
                                <td class="edit-order d-none">
                                    <label class="switch">
                                      <input type="checkbox" onchange = "change_status(`+element.product_id+`)"`; 
                                            if(element.product.status == 1){ 
                        pendTBody += `        checked `; 
                                            }
                        pendTBody += `  >
                                      <span class="slider round"></span>
                                    </label>
                                </td>
                               <td class="edit-order d-none">
                                    <span class="btn btn-primary btn-sm" data-toggle="modal" data-target="#add-product" onclick="setOrderId(`+element.id+`)"><i class="fas fa-sync"></i></span>
                                    <a class="btn btn-danger btn-sm" href="{{url('admin/order/delete_item')}}/`+element.product_id+`"><i class="fa fa-trash-alt " title="Remove Product"></i></a>    
                                </td>
                            </tr>    
                        `; 
                    });
                    
                                        pendTFoot += `
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Sub total</th>
                            <td>`+currency+` `+parseFloat(data.order[0].sub_total).toFixed(2) +`</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Delivery fee</th>
                            <td>`+currency+` `+parseFloat(data.order[0].delivery_charges).toFixed(2)+`</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Discount</th>
                            <td>`+currency+` `+parseFloat(data.order[0].offer_discount).toFixed(2)+`</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Driver Tip</th>
                            <td>`+currency+` `+parseFloat(data.order[0].driver_tip).toFixed(2)+`</td>
                        </tr>
                        
                        
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Service Fee</th>
                            <td>`+currency+` `+parseFloat(data.order[0].service_fee).toFixed(2)+`</td>
                        </tr>
                        
                        
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Tax(` +data.order[0].tax +` %) </th>
                            <td>`+currency+` `+parseFloat((data.order[0].tax/100)*data.order[0].sub_total).toFixed(2)+`</td>
                        </tr>
                        
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="edit-order d-none"></td>
                            <td class="edit-order d-none"></td>
                            <th>Total Bill</th>
                            <td>`+currency+` `+parseFloat(data.order[0].total).toFixed(2)+`</td>
                        </tr>
                    `;
                    
                    $('#cancTableBody').html(pendTBody);
                    $('#cancTotalBill').html(pendTFoot);
                }else{
                    toastr.error('Invalid action performed');
                }
            },
            error: function(data){
                alert('Something went wrong. Try reloading the page or contact customer support center.');
            }
    
          });
        var actBtn = `
            <a target="_blank" href="{{url('restaurant/print_order')}}/`+order_no+`" class="btn btn-secondary">Print Order</a>
        `;
        $('#cancActionBtn').html(actBtn);
    }

</script>
@endsection