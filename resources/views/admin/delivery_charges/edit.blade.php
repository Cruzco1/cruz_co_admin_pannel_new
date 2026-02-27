@extends('layouts.app')
@section('title','Edit Delivery Charges')
@section('delivery_charges_nav', 'active')
@section('content')

<section class="content" >
  <div class="row justify-content-center">
    <div class="col-md-6 mt-5">
      <div class="card">
        <div class="card-header text-center">
          <h3 ><b>Edit Delivery Charges</b></h3>
        </div>
        <div class="card-body">
            <form action="{{route('admin.delivery_charges.update',$charge->id)}}" method="post" role="form" onsubmit="return validation()">
              @csrf
              @method('PUT')
              <div class="form-row">
                <div class="form-group col-4">
                  <label for="min_distance">Minimum Distance:</label>
                </div>
                <div class="form-group col-6">
                  <input type="range"  onchange="document.getElementById('min_distance_number').value = this.value" value="{{$charge->min_distance}}" id="min_distance" class="form-control" placeholder="" min="0" max="20">
                  <span id="error" class="text-danger"></span>
                </div>
                <div class="form-group col-2">
                  <input type="number" name="min_distance" value="{{$charge->min_distance}}" id="min_distance_number" class="form-control" min="0" max="20" onchange="document.getElementById('min_distance').value = this.value">
                </div>
              </div>
              <div class="form-row">
                <div class="form-group col-4">
                  <label for="max_distance">Maximum Distance:</label>
                </div>
                <div class="form-group col-6">
                  <input type="range"  value="{{$charge->max_distance}}" onchange="document.getElementById('max_distance_number').value = this.value" id="max_distance" class="form-control " placeholder="" min="0" max="20">
                </div>
                <div class="form-group col-2">
                  <input type="number" value="{{$charge->max_distance}}" name="max_distance" id="max_distance_number" class="form-control" min="0" max="20" onchange="document.getElementById('max_distance').value = this.value">
                </div>
              </div>
              <div class="form-row">
                <div class="form-group col-4">
                  <label for="charges">Delivery Charges:</label>
                </div>
                <div class="form-group col-8">
                  
                  <input type="number" name="charges" step="0.01" value="{{$charge->charges}}" id="charges" class="form-control" placeholder="" min="0">
                </div>
              </div>
              <button class="btn btn-success float-right" type="submit">Update</button>
            </form>
        </div>
      </div>
    </div>
  </div>        
</section>
@endsection
@section('script')
<script>
    function validation(){
      var min = document.getElementById('min_distance').value
      var max = document.getElementById('max_distance').value
      if(min >= max){
        document.getElementById('error').innerHTML = 'Value must be less than max';
        return false;
      }else{
        return true;
      }
    }
  </script>

@endsection