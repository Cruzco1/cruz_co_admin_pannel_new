@extends('layouts.app')
@section('title', 'Edit Driver')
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
                <h1 class="m-0 text-dark">Edit User</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right breadcrumb-yellow">
                    <li class="breadcrumb-item">Home</li>
                    <li class="breadcrumb-item">Users</li>
                    <li class="breadcrumb-item active">Edit</li>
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
                        <h3 class="card-title ">Personal Information</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form role="form" method="post" action="{{ route('admin.user.update', $user->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <!-- Profile Image at Top -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-group d-flex align-items-center" style="gap: 20px;">
                                        <!-- Profile Image -->
                                        <div class="position-relative">
                                            <img src="{{ $user->image ? asset($user->image) : asset('images/default.jpg') }}" style="width: 120px; height:120px; border-radius:50%; object-fit:cover;" id="profileImage" alt="profile image">
                                            <button type="button" class="btn btn-danger btn-xs position-absolute" style="top: -5px; right: -5px; display: none;" id="removeProfileImage" onclick="removeImage('profileImage', 'upload_files')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>

                                        <!-- Upload Button -->
                                        <div>
                                            <input type="file" id="upload_files" name="image" onchange="previewProfileImage(this);" accept=".jpg,.jpeg,.png" style="display: none;">
                                            <label for="upload_files" class="btn btn-sm btn-success">
                                                Change Profile Image
                                            </label>
                                            @if ($errors->has('image'))
                                            <div class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $errors->first('image') }}</strong>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Personal Information Section -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="first_name">Legal First Name*</label>
                                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" class="form-control {{ $errors->has('first_name') ? ' is-invalid' : '' }}" id="first_name" placeholder="First Name" required>
                                        @if ($errors->has('first_name'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('first_name') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="middle_name">Legal Middle Name</label>
                                        <input type="text" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}" class="form-control {{ $errors->has('middle_name') ? ' is-invalid' : '' }}" id="middle_name" placeholder="Middle Name">
                                        @if ($errors->has('middle_name'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('middle_name') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="last_name">Legal Last Name*</label>
                                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="form-control {{ $errors->has('last_name') ? ' is-invalid' : '' }}" id="last_name" placeholder="Last Name" required>
                                        @if ($errors->has('last_name'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('last_name') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date_of_birth">Date of Birth*</label>
                                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth) }}" class="form-control {{ $errors->has('date_of_birth') ? ' is-invalid' : '' }}" id="date_of_birth" placeholder="Date of Birth" required>
                                        @if ($errors->has('date_of_birth'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('date_of_birth') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email*</label>
                                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}" id="email" placeholder="Email Address" required>
                                        @if ($errors->has('email'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="phone">Phone <span>*</span></label>
                                    <div class="phone-group">
                                        <div class="phone-flag">
                                            <img src="https://flagcdn.com/us.svg" alt="US Flag">
                                            +1
                                        </div>
                                        <div class="phone-input">
                                            <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" required class="form-control {{ $errors->has('phone') ? ' is-invalid' : '' }}" placeholder="Enter phone number" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>

                                    @if($errors->has('phone'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('phone') }}</strong>
                                    </span>
                                    @endif
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="password">password*</label>
                                        <input type="password" name="password"  class="form-control {{ $errors->has('password') ? ' is-invalid' : '' }}" id="password" placeholder="password" required>
                                        @if ($errors->has('password'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                

                            </div>

                            

                            <div class="card-footer">
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn-gold text-white px-4 py-2 rounded">Update Driver</button>
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /.row (main row) -->
    </div><!-- /.container-fluid -->
</section>

<script>
    // Phone number validation - only numbers allowed
    document.getElementById('phone').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Profile image preview with remove button
    function previewProfileImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const profileImage = document.getElementById('profileImage');
                profileImage.src = e.target.result;
                document.getElementById('removeProfileImage').style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Remove profile image and reset input
    function removeImage(imageId, inputId) {
        document.getElementById(imageId).src = "{{ $user->image ? asset($user->image) : asset('images/default.jpg') }}";
        document.getElementById(inputId).value = '';
        document.getElementById('removeProfileImage').style.display = 'none';
    }

  


    // Remove existing license image
    function removeExistingLicenseImage(button, key) {
        const removedInput = document.getElementById('removedLicenseImages');
        let removed = removedInput.value ? removedInput.value.split(',') : [];
        if (!removed.includes(key)) {
            removed.push(key);
        }
        removedInput.value = removed.join(',');
        button.parentElement.remove();
    }


</script>

@endsection
