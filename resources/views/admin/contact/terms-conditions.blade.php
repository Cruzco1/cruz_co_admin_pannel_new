@extends('layouts.app')

@section('title', 'Terms & Conditions')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Terms & Conditions</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">Terms</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <form method="POST" action="{{ route('admin.terms.store') }}">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Terms and Conditions</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="terms">Description</label>
                        <textarea class="textarea form-control {{ $errors->has('terms') ? 'is-invalid' : '' }}" id="terms" name="terms" placeholder="Enter terms and conditions here..." rows="8">{!! old('terms', $setting->terms_conditions ?? '') !!}</textarea>
                        @if ($errors->has('terms'))
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('terms') }}</strong>
                        </span>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success float-right">Save</button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
