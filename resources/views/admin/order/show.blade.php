@extends('layouts.app')
@section('title','Order Details')
@section('style')
<link rel="stylesheet" href="{{asset(env('ASSET_URL') .'/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/sweetalert2/sweetalert2.css')}}">
<link rel="stylesheet" href="{{asset(env('ASSET_URL').'/plugins/toastr/toastr.min.css')}}">
@endsection
@section('order_nav', 'active')

@section('content')
<section class="content">
  <div class="container-fluid">
    <div class="content-header">
        @if(session()->has('alert'))
            <div class="alert alert-{{ session()->get('alert.type') }}">
                {{ session()->get('alert.message') }}
            </div>
        @endif
        <!-- /.container-fluid -->
    </div>
    <button data-toggle="modal" data-target="#chatmodel" class="btn btn-primary">Chat</button>
    <button class="btn btn-primary" onclick="delete_chat()">Delete Chat</button>
    <div class="modal fade right" id="chatmodel">
        <div class="modal-dialog modal-side modal-top-right">
            <div class="modal-content pb-5">
                <div class="modal-header">
                    <img src="{{asset('images/avatar.png')}}" width="70">
                    <span class="btn btn-danger float-right" data-dismiss="modal"><i class="fa fa-times"></i></span>
                </div>
                <div class="modal-body" id="messagesToShow">
                </div>
                <div class="modal-footer">
                    <input type="text" id="message" class="form-control w-75">
                    <button class="btn btn-primary w-25" onclick="sendOrderMessage()">Send</button>
                </div>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-md-9 mt-5">
        <!-- <div class="row">
          <div class="col">
            <a class="btn btn-primary text-white"><i class="fa fa-pencil-alt"></i> Edit Order</a>
            <a class="btn btn-danger text-white float-right"><i class="fa fa-trash-alt"></i> Delete Order</a>
          </div>
        </div> -->
        <div class="card">
          
          <input type="hidden" id="order_no" value="{{$order[0]->order_no}}">
          <input type="hidden" id="_token" value="{{csrf_token()}}">
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 ">
                <h3><strong>RUSHMESTUFF <br>FOR STORE</strong></h3>
                
              </div>
              <div class="col-md-6 pl-5">
                <h3>{{$order[0]->restaurant->name}}</h3>
                <p>{{$order[0]->restaurant->phone}}</p>
                <p>Order: #<b>{{$order[0]->order_no}}</b></p>
                <p>Order placed on: <b>{{date('d M h:i A', strtotime($order[0]->created_at))}}</b></p>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 px-3">
                <div class="p-3" style="border: 2px solid black;">
                  <h3><strong>Delivery</strong></h3>
                  <h5><strong>Deliver by {{$order[0]->delivered_time}}</strong></h5>
                </div>
                <br>
                <p>Items may contain special instruction</p>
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
                    <p class="m-0"><b>{{$value->product->name}} </b>
                      <!--@if($order[0]->status != 'completed' && $order[0]->status != 'cancelled')-->
                      <!--<a href="{{route('restaurant.delete_item',$value->id)}}"><small><i class="fa fa-trash-alt text-danger" title="Remove Product"></i></small></a>-->
                      <!--@endif-->
                    </p>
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
                   <!--  <small><b>Add On Title:</b></small>
                    <ul>
                      <li><small>Remove Onions</small></li>
                      <li><small>Remove Onions</small></li>
                    </ul> -->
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
                    <span><b>{{env('CURRENCY')}} {{$subtotal}}
                    </b></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-9 text-right">
                    <span>Delivery fee</span>
                  </div>
                  <div class="col-3 text-right">
                    <span><b>{{env('CURRENCY')}} {{$order[0]->delivery_charges}}</b></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-9 text-right">
                    <span>Driver Tip</span>
                  </div>
                  <div class="col-3 text-right">
                    <span><b>{{env('CURRENCY')}} {{$order[0]->driver_tip}}</b></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-9 text-right">
                    <span>Tax</span>
                  </div>
                  <div class="col-3 text-right">
                    <span><b>{{env('CURRENCY')}} {{$order[0]->tax}}</b></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-9 text-right">
                    <span>Discount</span>
                  </div>
                  <div class="col-3 text-right">
                    <span><b>{{env('CURRENCY')}} {{$order[0]->offer_discount}}</b></span>
                  </div>
                </div>
                <hr class="m-0 border-dark">
                <div class="row">
                  <div class="col-9 text-right">
                    <p>Total Amount</p>
                  </div>
                  <div class="col-3 text-right">
                    <p><b>{{env('CURRENCY')}} {{$order[0]->total}}</b></p>
                  </div>
                </div>
              </div>
              <div class="col-md-6 px-3">
                <div class="p-3" style="border: 2px solid black;">
                  <p><strong>Delivery To: </strong>
                    <!--@if($order[0]->status != 'completed' && $order[0]->status != 'cancelled')-->
                    <!--<a onclick="edit_address()"><i class="fa fa-edit text-primary"></i></a>-->
                    <!--@endif-->
                  </p>
                  <!--<input type="text" class="w-100 border-0 " id="del_add_input" value="{{$order[0]->delivery_address}}" >-->
                  <P>{{$order[0]->delivery_address}}</P>
                  <p>{{$order[0]->user->name}}</p>
                  <p>{{$order[0]->user->phone}}</p>
                </div>
                <div class="p-2 border-top-0" style="border: 2px solid black;">
                  <p><b>Delivery Instruction:</b> Check in with delivery boy.</p>
                  <p><b>Driver Name:</b> {{$order[0]->driver->name??'---'}}</p>
                  <p><b>Driver Phone:</b> {{$order[0]->driver->phone??'---'}}</p>
                </div>
                <div class="p-2 border-top-0" style="border: 2px solid black;">
                  <p><b>Status:</b> <span class="badge badge-danger">{{strToUpper($order[0]->status)}}</span></p>
                  @if($order[0]->status == 'assign' || $order[0]->status == 'pickup')
                  <form action="{{route('admin.reassign_driver')}}"  method="post">
                    @csrf
                    <input type="hidden" name="order_no" value="{{$order[0]->order_no}}">
                    <button class="btn btn-primary btn-sm" type="submit">Reassign Order</a>
                  </form>
                  @elseif($order[0]->status == 'pending')
                  <form action="{{route('admin.prepaire_order')}}" method="post">
                    @csrf
                    <input type="hidden" name="id[]" value="{{$order[0]->id}}">
                    <button type="submit" class="btn btn-outline-success btn-sm" >Prepare Orders</button>
                  </form>
                  @endif
                </div>
                @if($order[0]->status == 'pickup' || $order[0]->status == 'completed')
                <div class="p-2 border-top-0" style="border: 2px solid black;">
                  <p><b>Pickup Image:</b></p>
                  <img src="{{asset('images/order_images').'/'.$order[0]->image}}" width="100%">
                </div>
                @endif
                @if($order[0]->status == 'completed')
                <div class="p-2 border-top-0" style="border: 2px solid black;">
                  <p><b>Delivery Image:</b></p>
                  <img src="{{asset('images/order_images').'/'.$order[0]->deliver_image}}" width="100%">
                </div>
                @endif
              </div>
            </div>
          </div>
          <div class="card-body text-right">
            <a target="_blank" href="{{route('admin.print_order',$order[0]->order_no)}}" class="btn btn-secondary float-left">Print Order</a>  
            @if($order[0]->status == 'pending')
            <!--<a class="btn btn-outline-primary" data-toggle="modal" data-target="#add-product" href="#"><i class="fa fa-pen"></i> Add Product To Order</a>-->
            <a href="{{route('admin.cancel_order',$order[0]->order_no)}}" class="btn btn-outline-danger "><i class="fa fa-trash-alt"></i> Cancel Order
            </a>
            @endif
          </div>
          <div class="modal fade" id="add-product" tabindex="-1" role="dialog" aria-labelledby = "editcategoryLabel" aria-hidden ="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content rounded">
                <div class="modal-body">
                  <div class="card">
                    <div class="card-header">
                      <h4 class="text-center"><b>Add the product to this order</b></h4>
                    </div>
                    <div class="card-body">
                      <div id="img">
                        <!-- <img src="" alt="sdas"> -->
                      </div>
                      <label>Select Product</label>
                      <select id="prod" class="form-control" onchange="addons()">
                        <option value="">Select product...</option>
                        @foreach($product as $key => $prod)
                        <option value="{{$prod->id}}">{{$prod->name}}</option>
                        @endforeach
                      </select>
                      <form class="" id="form" action="{{route('restaurant.add_prod_order')}}" method="post">
                        
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal fade" id="set_time">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <form action="{{route('admin.prepaire_order')}}"  method="post">
                @csrf
              <div class="modal-header">
                <h4 class="d-inline">Enter the preparing time for Order No <b>{{$order[0]->order_no}}</b></h4>
                <span class="fa fa-times" data-dismiss="modal"></span>
              </div>
              <div class="modal-body">
                <input type="hidden" name="id[]" value="{{$order[0]->id}}">
                <div class="row">
                  <div class="col-md-4 col-xs-6">
                    <div class="card" onclick="set_time(10)">
                      <div class="card-body text-center">
                        <h6><b>10 Mins</b></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4 col-xs-6">
                    <div class="card" onclick="set_time(15)">
                      <div class="card-body text-center">
                        <h6><b>15 Mins</b></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4 col-xs-6">
                    <div class="card" onclick="set_time(20)">
                      <div class="card-body text-center">
                        <h6><b>20 Mins</b></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4 col-xs-6">
                    <div class="card" onclick="set_time(25)">
                      <div class="card-body text-center">
                        <h6><b>25 Mins</b></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4 col-xs-6">
                    <div class="card" onclick="set_time(30)">
                      <div class="card-body text-center">
                        <h6><b>30 Mins</b></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4 col-xs-6">
                    <div class="card" onclick="set_time('Enter the value manually')">
                      <div class="card-body text-center">
                        <h6><b>Others</b></h6>
                      </div>
                    </div>
                  </div>
                </div>
                <input type="number" name="preparing_time" value="" id="preparing_time" required="" class="form-control" min="0" max="60">
              </div>
              <div class="modal-footer">
                <button class="btn bg-gradient-success">Submit</button>
              </div>
            </form>
          </div>
        </div>
      </div>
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

      var id = '{{$order[0]->order_no}}';
      var sender='{{auth()->user()->id}}';
      var count=0;
			   var chatArry=[];
				var query = firebase.database().ref("FireChatFire/OrderChat/Order_No_"+id);

				query.on('value', (snapshot) => {

					var key = Object.keys(snapshot.val())[0];

					if (id==snapshot.val()[key].receiver_id) {//this receiver_id==sender_id
						chatArry=[];
						  snapshot.forEach(function(childSnapshot) {
						    var childData = childSnapshot;
						      chatArry.push(childData.val());
						  });
					}else{
						console.log('Keep going');
					}
					var value='';
					chatArry.forEach(function(element,index){
					    if(element.sender_id == sender){
					        value += `
    					        <div class="row justify-content-end">
                                    <div class="col-8">
                                        <p class="p-2 bg-danger mr-2 rounded">`+element.message+`</p>
                                        
                                    </div>
                                </div>
    					    `;
					    }else{
					        value += `
    					        <div class="row">
                                    <div class="col-8">
                                        <p class="p-2 bg-danger ml-2 rounded">`+element.message+`</p>
                                    </div>
                                </div>
    					    `;
					    }
					    
					});
					$('#messagesToShow').html(value);
					if(value != '' && count==0){
					    toastr.success('You have messages on this order');    
					}
					count += 1;
				});
				
	function sendOrderMessage(){
        
        var dateandtime = "{{date('Y-m-d H:i:s')}}";
        var message = $('#message').val();
            if(message == ''){
                toastr.error('Enter the message');
                return;
            }
            firebase.database()
              .ref("FireChatFire/OrderChat/Order_No_"+id).push().set({
                        sender_id:sender,
                        receiver_id:id,
                        is_image:false,
                        image_name:'',
                        message:message,
                        dateandtime:dateandtime,
                    });
            $('#message').val('');
      }			

</script>
<script>
    function delete_chat(){
        var id = '{{$order[0]->order_no}}';
        var query = firebase.database().ref("FireChatFire/OrderChat/Order_No_"+id);
        
        query.remove()
          .then(function() {
            alert("Remove succeeded.");
            $('#messagesToShow').html('');
          })
          .catch(function(error) {
            alert("Remove failed: " + error.message)
          });
    }
</script>
<script>
function addons(){
  var prod_id = document.getElementById('prod').value;
  if(prod_id != ''){
  {!!$product!!}.forEach( function(element, index) {
    if(element.id == prod_id){
      document.getElementById('img').innerHTML = "<img src='{{url('/')}}/images/product_images/"+element.image+"' width='400' class='rounded'> <p>"+element.description+"</p>"; 
    }
  });
  var value = "";
  value += "<input type='hidden' name='_token' value='{{csrf_token()}}'>";
  value += "<input type='hidden' name='prod_id' value='"+prod_id+"'>";
  value += "<label class='mr-5 mt-3'>Select Quantity:</label><input class='mt-3' type='number' name='prod_qty' value='1'>";
  value += "<input type='hidden' name='order_no' value='"+document.getElementById('order_no').value+"'>";
  document.getElementById('form').innerHTML = value;
  $.ajax({
        type: "GET",
        url: "{{url('/')}}/restaurant/order/get_addon",
        dataType:'json',
        data:{id:prod_id},
        success: function(data){
          console.log(data)
          if(data.status && data.data != null){
            data.data.forEach( function(element, index) {
              value += "<div class='form-row'>";
              value += "<div class='form-group col-12'>";
              value += "<label>"+element.title+"</label></div>";
              element.addon.forEach( function(addon, index1) {
                  value += "<div class='form-group col-12 ml-4'>";
                  value += "<input type='checkbox' name='addon_id[]' value='"+addon.id+"'> "+addon.name+"</div>";
              });
              value += "</div>";
            });
            value += "<button type='submit' class='btn btn-outline-primary float-right'>Add Product</button>";
            document.getElementById('form').innerHTML = value;
          }else{
            document.getElementById('form').innerHTML += "<div class='text-center font-weight-bold'>No Addons Available</div><button type='submit' class='btn btn-outline-primary float-right'>Add Product</button>";

          }
          }
        });
  }
  else{
    document.getElementById('form').innerHTML = '';
    document.getElementById('img').innerHTML = '';
  }
}
</script>
<script>
function edit_address(){
  var del_add = document.getElementById('del_add_input').value;
  var order_no = document.getElementById('order_no').value;
  var _token = document.getElementById('_token').value;
  var send_data={id:order_no, add:del_add, _token:_token};
  // console.log(send_data)
  $.ajax({
        type: "POST",
        url: "{{url('/')}}/restaurant/order/edit_address",
        dataType:'json',
        data:send_data,
        success: function(data){
          console.log(data)
          if(data.status){
            alert(data.message)
          }else{
            alert('Address did not updated')
          }
          }
        });
}
</script>
@endsection