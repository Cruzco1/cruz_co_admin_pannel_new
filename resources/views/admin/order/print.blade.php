
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 4 -->

  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset(env('ASSET_URL') .'plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css'">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset(env('ASSET_URL') .'dist/css/adminlte.min.css')}}">

  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<body>
    <style media="print">
 @page {
 
  margin: 0;
       }
</style>
<div class="wrapper">
  <!-- Main content -->
  <section class="invoice">
    
    <div class="row justify-content-center invoice-info">

      <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header">
                <small class="float-right"><b>Date: {{date('d/m/y')}}</b></small>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 justify-content-center">
                <img class="mx-auto d-block" src="{{url('images/logo.png')}}" width="100">
                <h3 class="text-center font-weight-bolder">RushMeStuff</h3>
              </div>
              <div class="col-md-6 pl-5">
                <h3>{{$order[0]->restaurant->name}}</h3>
                <p>{{$order[0]->restaurant->phone}}</p>
                <p>Order: #<b>{{$order[0]->order_no}}</b></p>
                <p>Order placed on: <b>{{$order[0]->ordered_time}}</b></p>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 px-3">
                <div class="p-3" style="border: 2px solid black;">
                  <h3><strong>Delivery</strong></h3>
                  <h5><strong>Deliver by {{$order[0]->delivered_time}}</strong></h5>
                </div>
                <br>
                <p>1 Item Contain Special Instruction</p>
                <div class="row">
                  <div class="col-2">
                    <p>Qty</p>
                  </div>
                  <div class="col-7">
                    <p>Description</p>
                  </div>
                  <div class="col-3">
                    <p>Price</p>
                  </div>
                </div>
                <hr class="m-0 border-dark">
                @foreach($order as $key => $value)
                <div class="row">
                  <div class="col-2">
                    <p><b>{{$value->qty}}</b></p>
                  </div>
                  <div class="col-7">
                    <p class="m-0"><b>{{$value->product->name}} </b></p>
                    @foreach($addonTitle as $key1 => $addontitle)
                      @if($addontitle->addon->whereIn('id',$order_addon_id[$key])->count() > 0)
                        <small><b>{{$addontitle->title}}</b></small>
                      @endif
                      @foreach($addontitle->addon as $addon)
                      @foreach($order_addon_id[$key] as $id)
                        @if($addon->id == $id)
                          <ul>
                            <li><small>{{$addon->name}} <span class="float-right font-weight-bold">${{$addon->price}}</span></small></li>
                          </ul>
                        @endif
                      @endforeach
                      @endforeach
                    @endforeach
                  </div>
                  <div class="col-3 text-right">
                    <p><b>$ {{$value->qty * $value->product->price}}</b></p>
                  </div>
                </div>
                @endforeach
                <hr class="m-0 border-dark">
                <div class="row">
                  <div class="col-9 text-right">
                    <span>Subtotal</span>
                  </div>
                  <div class="col-3 text-right">
                    <span><b>$ {{$subtotal}}
                    </b></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-9 text-right">
                    <span>Delivery fee</span>
                  </div>
                  <div class="col-3 text-right">
                    <span><b>$ {{$order[0]->delivery_charges}}</b></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-9 text-right">
                    <span>Tax</span>
                  </div>
                  <div class="col-3 text-right">
                    <span><b>$ {{$order[0]->tax}}</b></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-9 text-right">
                    <span>Tip</span>
                  </div>
                  <div class="col-3 text-right">
                    <span><b>$ {{$order[0]->driver_tip}}</b></span>
                  </div>
                </div>
                <hr class="m-0 border-dark">
                <div class="row">
                  <div class="col-9 text-right">
                    <p>Restaurant Total</p>
                  </div>
                  <div class="col-3 text-right">
                    <p><b>$ {{$order[0]->total}}</b></p>
                  </div>
                </div>
              </div>
              <div class="col-md-6 px-3">
                <div class="p-3" style="border: 2px solid black;">
                  <p><strong>Delivery To:</strong> {{ucwords($order[0]->user->name)}}</p>
                  <p><strong>Address: </strong> {{$order[0]->delivery_address}}</p>
                  <p><strong>Phone: </strong> {{$order[0]->user->phone}}</p>
                </div>
                <div class="p-2 border-top-0" style="border: 2px solid black;">
                  <p><b>Delivery Instruction:</b> Check in with delivery boy.</p>
                </div>
              </div>
            </div>
            <div ></div>
          </div>
            <div class="card-footer text-muted">
                <p class="text-center font-weight-bolder">Software Developed By <a href="http://digixvalley.com/" class="text-dark">Digixvalley.com</a></p>
          </div>
        </div>
        </div>
      </div>
    </div>

  </section>
  <!-- /.content -->
</div>
<!-- ./wrapper -->

<script type="text/javascript"> 
  window.addEventListener("load", window.print());
</script>
</body>
</html>