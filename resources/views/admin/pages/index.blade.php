@extends('layouts.app')
@section('title','Frontend Settings')
@section('pages_nav', 'active')
@section('style')
    <link rel="stylesheet"
          href="{{ asset('plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css')}}">
    <link rel="stylesheet"
          href="{{ asset('plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css')}}">
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css')}}">
    <link rel="stylesheet"
          href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
          <link rel="stylesheet" href="{{asset('plugins/toastr/toastr.min.css')}}">

    <style>
        .note-table, .note-insert {
            display: none;
        }
    </style>
@endsection
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Frontend Settings</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Frontend Settings</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row justify-content-center">
                <div class="col-md-11">
                    <form role="form" method="post" action="{{ route('pages.update') }}"
                              enctype="multipart/form-data">
                            @csrf
                    <div class="card shadow">
                        <div class="card-header">
                            <h3 class="card-title">Frontend Settings</h3>

                            <div class="card-tools">
                                <button type="submit" class="btn btn-outline-success"
                                        style="float:right; ">Update Settings
                                </button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        
                            <div class="card-body">
                                <div class="row">

                                    <div class="form-group col-12">
                                        <label for="description">About Us</label>
                                        <div class="card-body px-0">
                                            <div class="mb-3">
                            <textarea
                                class="textarea form-control "
                                placeholder="Place some text here"
                                style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"
                                id="description" name="about">{{$setting->about}}</textarea>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="description">Contact Us</label>
                                        <div class="card-body px-0">
                                            <div class="mb-3">
                            <textarea
                                class="textarea form-control "
                                placeholder="Place some text here"
                                style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"
                                id="description" name="contact">{{$setting->contact}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="description">Privacy and policy</label>
                                        <div class="card-body px-0">
                                            <div class="mb-3">
                            <textarea
                                class="textarea form-control "
                                placeholder="Place some text here"
                                style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"
                                id="description" name="privacy">{{$setting->privacy}}</textarea>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="description">Cookies</label>
                                        <div class="card-body px-0">
                                            <div class="mb-3">
                            <textarea
                                class="textarea form-control "
                                placeholder="Place some text here"
                                style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"
                                id="description" name="cookies">{{$setting->cookies}}</textarea>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="description">Terms and conditions</label>
                                        <div class="card-body px-0">
                                            <div class="mb-3">
                            <textarea
                                class="textarea form-control "
                                placeholder="Place some text here"
                                style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"
                                id="description" name="terms_and_condition">{{$setting->terms_and_condition}}</textarea>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="description">Frequently Asked Questions</label>
                                        <div class="card-body px-0">
                                            <div class="mb-3">
                            <textarea
                                class="textarea form-control "
                                placeholder="Place some text here"
                                style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"
                                id="description" name="faq">{{$setting->faq}}</textarea>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.row -->
                            </div>
                            
        
                    </div>
                        </form>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')

@endsection
