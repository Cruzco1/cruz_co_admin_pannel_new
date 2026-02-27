@extends('layouts.app')
@section('title', 'Add New Driver')
@section('driver_nav', 'active')
@section('driver_nav_open', 'menu-open')
@section('driver_create', 'active')
@section('style')
<style>
    .phone-group {
        display: flex;
        align-items: center;
    }

    .phone-flag {
        display: flex;
        align-items: center;
        padding: 0 10px;
        background: #f9f9f9;
        border: 1px solid #ced4da;
        border-right: none;
        border-radius: 0.375rem 0 0 0.375rem;
        height: 38px;
    }

    .phone-flag img {
        width: 20px;
        height: 14px;
        margin-right: 5px;
    }

    .phone-input {
        flex: 1;
    }

    .phone-input input {
        border-radius: 0 0.375rem 0.375rem 0;
        border-left: none;
    }

</style>
@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Drivers</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                    <li class="breadcrumb-item"><a href="">Home</a></li>
                    <li class="breadcrumb-item "><a href="">Drivers</a></li>
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<section class="content" style="padding: 20px; ">
    <div class="container-fluid main-content">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-primary ">
                    <div class="card-header text-center">
                        <h3 class="card-title ">Send Email To: {{$user->email}} </h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form role="form" method="post" action="{{ route('admin.driver.send_email') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <input type="hidden" name="user_id" value="{{$user->id}}">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea id="description" name="description" class="form-control" required></textarea>
                                    @if ($errors->has('description'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                            
                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <div class="d-flex justify-content-end">
                                <button class="btn-gold text-white px-4 py-2 rounded">
                                    Add Driver
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /.row (main row) -->
    </div><!-- /.container-fluid -->
</section>

@endsection
@section('script')
<script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
<script>
    // Initialize CKEditor on the textarea
     CKEDITOR.replace('description', {
        versionCheck: false,
        removePlugins: 'about',  // Remove about dialog
        extraPlugins: 'notification',
        notification_duration: 0  // Disable notifications
    });
</script>
@endSection