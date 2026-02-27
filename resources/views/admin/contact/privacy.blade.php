@extends('layouts.app')

@section('title', 'Privacy')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Privacy Description</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">Privacy</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <form method="POST" action="{{ route('admin.privacy.store') }}">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Privacy Description</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for=" description">Description</label>
                        <textarea class="textarea form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" id="description" name="description" placeholder="Enter privacy policy details here..." rows="8">{!!$setting->privacy_policy !!}</textarea>
                        @if ($errors->has('description'))
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('description') }}</strong>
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
