@extends('layouts.app')
@section('title','Announcements')
@section('announcement_nav', 'active')
@section('style')
 <link rel="stylesheet" href="{{ asset(env('ASSET_URL') .'plugins/select2/css/select2.min.css')}}">
    <link rel="stylesheet"
          href="{{ asset(env('ASSET_URL') .'plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">

<style>
    .select2-selection{
        height: 38px !important;
    }
</style>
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
                    <h1 class="m-0 text-dark">Announcements</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('voucher.index')}}">Announcements</a></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row justify-content-center">
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5><b>Send Announcements</b></h5>
                        </div>
                        <div class="card-body">
                            <form action="{{route('send_announcements')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-12">
                                        <label>Announcements To:</label>
                                        <select name="type" class="form-control" required>
                                            <option value="">Select User</option>
                                            <option value="customers">All Customers</option>
                                            <option value="drivers">All Drivers</option>
                                            <option value="all">All Users</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-12">
                                        <label>Title:</label>
                                        <input type="text" name="title" value="" placeholder="Enter the title" required="" class="form-control">
                                    </div>
                                    <div class="form-group col-12">
                                        <label>Message:</label>
                                        <textarea name="message" required="" class="form-control"></textarea>
                                    </div>
                                </div>
                                <!--<div class="form-row">-->
                                <!--    <div class="form-group col-md-6">-->
                                <!--        <label for="file-input">Image: (Optional)</label>-->
                                <!--        <input type="file" id="file-input" name="image" value="" placeholder="" class="form-control" onchange="image1(this);">-->
                                <!--    </div>-->
                                <!--    <div class="form-group col-md-6">-->
                                <!--        <div style="min-height: auto;  box-shadow: 2px 0px 30px 5px rgba(0, 0, 0, 0.03); padding:25px; margin:0px 20px;">-->
                                <!--            <label for="file-input" class="hoviringdell uploadBox" id="uploadTrigger"-->
                                <!--                   style="height: 120px; text-align:center; width:100%; border:dotted 2px #cccccc;">-->
                                <!--                <img src="{{asset('images/default.jpg')}}" style="width: 100px; height:100px;" id="image" alt="image">-->
                                <!--            </label>-->
                                <!--        </div>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <div class="form-row">
                                    <div class="form-group col-12">
                                        <button type="submit" class="btn btn-success">Send</button>
                                        <button type="reset" class="btn btn-danger">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
    <script src="{{ asset(env('ASSET_URL') .'plugins/select2/js/select2.full.min.js')}}"></script>
<script>
    $(function () {
            $('.select2').select2();

            //Initialize Select2 Elements
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })
        });
  </script>
<script>
    function image1(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#image')
                        .attr('src', e.target.result);
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
</script>
@endsection
