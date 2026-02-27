@extends('layouts.app')
@section('title','Reasons')
@section('reason_nav', 'active')
@section('style')
<link rel="stylesheet" href="{{asset('assets/plugins/toastr/toastr.min.css')}}">
@endsection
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
                    <h1 class="m-0 text-dark">All Reasons</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Reasons</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <label>Add New Reason</label>
                            <div class="form-inline justify-content-center">
                            <input type="hidden" value="{{ csrf_token() }}" id="_token">
                                
                                <div class="form-group">
                                    <input required name="title" id="title" type="text" placeholder="Title"  value="" class="rounded-0 form-control {{ $errors->has('title') ? ' is-invalid' : ''}}" />
                                </div>
                                <div class="form-group">
                                    <button type="button" onclick="add_title()" class="rounded-0 btn btn-outline-danger">Add</button>
                                    
                                </div>
                                @if($errors->has('name'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                    @endif
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Reasons</h3>
                        </div>

                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table  id="example1" class="table table-head-fixed text-nowrap">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Reason</th>
                                    <th>Created At</th>
                                    <th>Action</th>

                                </tr>
                                </thead>
                                <tbody id="t_body">
                                     @foreach($reasons as $index=> $reason)
                                    <tr>
                                        <td>{{++$index}}</td>
                                        <td><span>{{$reason->reason}}</span>
                                            
                                        </td>
                                        <td>{{$reason->created_at}}</td>
                                        <td>
                                            <a  onclick="delete_title({{$reason->id}})" class='btn text-danger btn-outline-danger'><i class='fa fa-trash-alt'></i></a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>

            </div>
        </div>
    </section>
@endsection
@section('script')
<script src="{{asset('assets/plugins/sweetalert2/sweetalert2.min.js')}}"></script>
<script src="{{asset('assets/plugins/toastr/toastr.min.js')}}"></script>
 
<script>
    $(function () {
      $("#example1").DataTable()
    });
  </script>
<script>
    function add_title()
    {
        var _token = document.getElementById('_token').value;
        var title = document.getElementById('title').value;
        // alert(title);
        if(title != null && title != ''){
            var send_data = {_token:_token, reason:title};
            $.ajax({
            type: "POST",
            url: "{{url('/')}}/admin/reason",
            dataType:'json',
            data:send_data,
            success: function(data){
              console.log(data);
              var value="";
              data.forEach( function(element, index) {
                  value += "<tr>";
                  value += "<td>"+(++index)+"</td>";
                  value += "<td><span >"+element.reason+"</span></td>";
                  value += "<td>"+element.created_at+"</td>";
                  value += "<td> <a onclick='delete_title("+element.id+")' class='btn text-danger btn-outline-danger'><i class='fa fa-trash-alt'></i></a></td>";
                  value += "</tr>";
              });
              $('#t_body').html(value);
            }  

            });
            $(function () {
              $("#example1").DataTable()
            });
        }else{
            alert('Please Enter the Title')
        }
    }
    function edit_title(id){
        var _token = document.getElementById('_token').value;
        var title = document.getElementById('addon_title'+id).value;
        var send_data = {_token:_token, title:title, id:id};
        $.ajax({
        type: "POST",
        url: "{{url('/')}}/restaurant/add-on/update",
        dataType:'json',
        data:send_data,
        success: function(data){
          console.log(data);
          var value="";
              data.forEach( function(element, index) {
                  value += "<tr>";
                  value += "<td>"+(++index)+"</td>";
                  value += "<td><span class='d-none'>"+element.title+"</span><input class='border-0' onfocusout='edit_title("+element.id+")' type='text' id='addon_title"+element.id+"' value='"+element.title+"'></td>";
                  value += "<td>"+element.created_at+"</td>";
                  value += "<td> <a onclick='delete_title("+element.id+")' class='btn text-danger btn-outline-danger'><i class='fa fa-trash-alt'></i></a></td>";
                  value += "</tr>";
              });
              $('#t_body').html(value);
        }  

        });
        $(function () {
          $("#example1").DataTable()
        });
    }
    function delete_title(id)
    {
        var _token = document.getElementById('_token').value;
        var send_data = {_token:_token, id:id};
        $.ajax({
        type: "POST",
        url: "{{url('/')}}/admin/reason/"+id,
        dataType:'json',
        data:send_data,
        success: function(data){
            console.log(data);
            var value="";
              data.forEach( function(element, index) {
                  value += "<tr>";
                  value += "<td>"+(++index)+"</td>";
                  value += "<td><span>"+element.reason+"</span></td>";
                  value += "<td>"+element.created_at+"</td>";
                  value += "<td> <a onclick='delete_title("+element.id+")' class='btn text-danger btn-outline-danger'><i class='fa fa-trash-alt'></i></a></td>";
                  value += "</tr>";
              });
              $('#t_body').html(value);
        }
        });
        $(function () {
          $("#example1").DataTable()
        });
    }
</script>
@endsection
