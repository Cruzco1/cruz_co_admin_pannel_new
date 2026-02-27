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
                        <h3 class="card-title ">Personal Information</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form role="form" method="post" action="{{ route('admin.driver.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <!-- Profile Image at Top -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-group d-flex align-items-center" style="gap: 20px;">
                                        <!-- Profile Image -->
                                        <div class="position-relative">
                                            <img src="{{ asset('images/default.jpg') }}" style="width: 120px; height:120px; border-radius:50%; object-fit:cover;" id="profileImage" alt="profile image">
                                            <button type="button" class="btn btn-danger btn-xs position-absolute" style="top: -5px; right: -5px; display: none;" id="removeProfileImage" onclick="removeImage('profileImage', 'upload_files')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>

                                        <!-- Upload Button -->
                                        <div>
                                            <input type="file" id="upload_files" name="image" onchange="previewProfileImage(this);" accept=".jpg,.jpeg,.png" style="display: none;">
                                            <label for="upload_files" class="btn btn-sm btn-success">
                                                Upload Profile Image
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
                                        <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control {{ $errors->has('first_name') ? ' is-invalid' : '' }}" id="first_name" placeholder="First Name" required>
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
                                        <input type="text" name="middle_name" value="{{ old('middle_name') }}" class="form-control {{ $errors->has('middle_name') ? ' is-invalid' : '' }}" id="middle_name" placeholder="Middle Name">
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
                                        <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control {{ $errors->has('last_name') ? ' is-invalid' : '' }}" id="last_name" placeholder="Last Name" required>
                                        @if ($errors->has('last_name'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('last_name') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="dob">Date of Birth*</label>
                                        <input type="date" name="dob" value="{{ old('dob') }}" class="form-control {{ $errors->has('dob') ? ' is-invalid' : '' }}" id="dob" placeholder="Date of Birth" required>
                                        @if ($errors->has('dob'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('dob') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email*</label>
                                        <input type="email" name="email" value="{{ old('email') }}" class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}" id="email" placeholder="Email Address" required>
                                        @if ($errors->has('email'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group position-relative">
                                        <label for="password">Password*</label>
                                        <div class="input-group">
                                            <input 
                                                type="password" 
                                                name="password" 
                                                class="form-control {{ $errors->has('password') ? ' is-invalid' : '' }}" 
                                                id="password" 
                                                placeholder="Password" 
                                                required
                                            >
                                            <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                                                <i class="fa fa-eye" id="togglePasswordIcon"></i>
                                            </span>
                                        </div>

                                        @if ($errors->has('password'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('password') }}</strong>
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
                                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required class="form-control {{ $errors->has('phone') ? ' is-invalid' : '' }}" placeholder="Enter phone number" oninput="this.value = this.value.replace(/[^0-9]/g, '')">

                                        </div>
                                    </div>
                                    @if($errors->has('phone'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('phone') }}</strong>
                                    </span>
                                    @endif
                                </div>

                                <!-- License Images Section - Separated Front and Back -->
                                <div class="col-md-12 mt-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Driver's License Front Image*</label>
                                                <div class="border p-3 rounded">
                                                    <div id="frontLicensePreviewContainer" class="d-flex flex-wrap mb-3">
                                                        <!-- Preview image will appear here -->
                                                    </div>
                                                    <input type="file" id="upload_front_license" name="front_licence_image" onchange="previewLicenseImage(this, 'frontLicensePreviewContainer');" accept=".jpg,.jpeg,.png" class="form-control-file">
                                                    <small class="text-muted">Upload clear image of the front side of your driver's license</small>
                                                    @if ($errors->has('front_licence_image'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('front_licence_image') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Driver's License Back Image*</label>
                                                <div class="border p-3 rounded">
                                                    <div id="backLicensePreviewContainer" class="d-flex flex-wrap mb-3">
                                                        <!-- Preview image will appear here -->
                                                    </div>
                                                    <input type="file" id="upload_back_license" name="back_licence_image" onchange="previewLicenseImage(this, 'backLicensePreviewContainer');" accept=".jpg,.jpeg,.png" class="form-control-file">
                                                    <small class="text-muted">Upload clear image of the back side of your driver's license</small>
                                                    @if ($errors->has('back_licence_image'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('back_licence_image') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-header form-group mb-3">
                                Address Information
                                </h4>
                            </div>
                            <!-- Address Section -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="address">Address*</label>
                                        <input type="text" name="address" value="{{ old('address') }}" class="form-control {{ $errors->has('address') ? ' is-invalid' : '' }}" id="address" placeholder="Street Address" required autocomplete="off">
                                        @if ($errors->has('address'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('address') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="apt">Apt #/P.O. Box (optional)</label>
                                        <input type="text" name="apt" value="{{ old('apt') }}" class="form-control {{ $errors->has('apt') ? ' is-invalid' : '' }}" id="apt" placeholder="Apt or P.O. Box">
                                        @if ($errors->has('apt'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('apt') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="city">City*</label>
                                        <input type="text" name="city" value="{{ old('city') }}" class="form-control {{ $errors->has('city') ? ' is-invalid' : '' }}" id="city" placeholder="City" required>
                                        @if ($errors->has('city'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('city') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="state">State*</label>
                                        <input type="text" name="state" value="{{ old('state') }}" class="form-control {{ $errors->has('state') ? ' is-invalid' : '' }}" id="state" placeholder="State" required>
                                        @if ($errors->has('state'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('state') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="country">Country*</label>
                                        <input type="text" name="country" value="{{ old('country') }}" class="form-control {{ $errors->has('country') ? ' is-invalid' : '' }}" id="country" placeholder="Country" required>
                                        @if ($errors->has('country'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('country') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="zip_code">Zip Code*</label>
                                        <input type="text" name="zip_code" value="{{ old('zip_code') }}" class="form-control {{ $errors->has('zip_code') ? ' is-invalid' : '' }}" id="zip_code" placeholder="Zip Code" required>
                                        @if ($errors->has('zip_code'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('zip_code') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $driver->driverAdress->latitude ?? '') }}">
                                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $driver->driverAdress->longitude ?? '') }}">
                            </div>

                            <!-- Vehicle Information Section -->
                            <div class="card-header form-group mb-3">
                                Vehicle Information
                                </h4>
                            </div>
                            <div class="row mb-4">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="vehicle_id">Select Vehicle Type*</label>
                                        <select name="vehicle_id" class="form-control" required>
                                            <option value="">Select Vehicle</option>
                                            @foreach($vehicle as $v)
                                            <option value="{{ $v->id }}">{{ $v->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="vehicle_number">Vehicle Registration Number*</label>
                                        <input type="text" name="vehicle_number" value="{{ old('vehicle_number') }}" class="form-control {{ $errors->has('vehicle_number') ? ' is-invalid' : '' }}" id="vehicle_number" placeholder="Vehicle Registration Number" required>
                                        @if ($errors->has('vehicle_number'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('vehicle_number') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Vehicle Images*</label>
                                        <div class="border p-3 rounded">
                                            <div id="vehiclePreviewContainer" class="d-flex flex-wrap gap-3 mb-3">
                                                <!-- Preview images will appear here -->
                                            </div>
                                            <input type="file" id="upload_vehicle_images" name="vehicle_images[]" onchange="previewMultipleVehicleImages(this);" accept=".jpg,.jpeg,.png" multiple class="form-control-file">
                                            <small class="text-muted">Upload clear images from various angles including license plate</small>
                                            @if ($errors->has('vehicle_images'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('vehicle_images') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Proof of Insurance</label>
                                        <div class="border p-3 rounded">
                                            <div id="incurancePreviewContainer" class="d-flex flex-wrap gap-3 mb-3">
                                                <!-- Preview images will appear here -->
                                            </div>
                                            <input type="file" id="upload_insurance_image" name="insurance_image" onchange="previewMultipleInsuranceImages(this);" accept=".jpg,.jpeg,.png" multiple class="form-control-file" required>
                                            <small class="text-muted">Prof of insurance according to georgia law </small>
                                            @if ($errors->has('insurance_image'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('insurance_image') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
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
        document.getElementById(imageId).src = "{{ asset('images/default.jpg') }}";
        document.getElementById(inputId).value = '';
        document.getElementById('removeProfileImage').style.display = 'none';
    }

    // License image preview for front and back (single image each)
    function previewLicenseImage(input, previewContainerId) {
        const previewContainer = document.getElementById(previewContainerId);
        previewContainer.innerHTML = ''; // Clear previous preview

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                const previewDiv = document.createElement('div');
                previewDiv.className = 'position-relative mx-1';
                previewDiv.style.width = '150px';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail';
                img.style.width = '100%';
                img.style.height = '100px';
                img.style.objectFit = 'cover';

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'btn btn-danger btn-xs position-absolute';
                removeBtn.style.top = '-5px';
                removeBtn.style.right = '-5px';
                removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                removeBtn.onclick = function() {
                    removeLicenseImage(input, previewContainerId);
                };

                previewDiv.appendChild(img);
                previewDiv.appendChild(removeBtn);
                previewContainer.appendChild(previewDiv);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    // Remove license image from preview and reset input
    function removeLicenseImage(input, previewContainerId) {
        input.value = ''; // Clear the file input
        document.getElementById(previewContainerId).innerHTML = ''; // Clear the preview
    }

    // Vehicle images preview with delete option
    function previewMultipleVehicleImages(input) {
        const previewContainer = document.getElementById('vehiclePreviewContainer');
        previewContainer.innerHTML = ''; // Clear previous previews

        if (input.files) {
            for (let i = 0; i < input.files.length; i++) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const previewDiv = document.createElement('div');
                    previewDiv.className = 'position-relative mx-1';
                    previewDiv.style.width = '150px';

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'img-thumbnail';
                    img.style.width = '100%';
                    img.style.height = '100px';
                    img.style.objectFit = 'cover';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-danger btn-xs position-absolute';
                    removeBtn.style.top = '-5px';
                    removeBtn.style.right = '-5px';
                    removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                    removeBtn.onclick = function() {
                        removeVehicleImage(input, i);
                    };

                    previewDiv.appendChild(img);
                    previewDiv.appendChild(removeBtn);
                    previewContainer.appendChild(previewDiv);
                }

                reader.readAsDataURL(input.files[i]);
            }
        }
    }

    // Remove vehicle image from preview and file list
    function removeVehicleImage(input, index) {
        const dt = new DataTransfer();
        const files = input.files;

        // Add all files except the one to be removed
        for (let i = 0; i < files.length; i++) {
            if (index !== i) {
                dt.items.add(files[i]);
            }
        }

        // Update the file input
        input.files = dt.files;

        // Refresh the preview
        previewMultipleVehicleImages(input);
    }


        // Vehicle images preview with delete option
    function previewMultipleInsuranceImages(input) {
        const previewContainer = document.getElementById('incurancePreviewContainer');
        previewContainer.innerHTML = ''; // Clear previous previews

        if (input.files) {
            for (let i = 0; i < input.files.length; i++) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const previewDiv = document.createElement('div');
                    previewDiv.className = 'position-relative mx-1';
                    previewDiv.style.width = '150px';

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'img-thumbnail';
                    img.style.width = '100%';
                    img.style.height = '100px';
                    img.style.objectFit = 'cover';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-danger btn-xs position-absolute';
                    removeBtn.style.top = '-5px';
                    removeBtn.style.right = '-5px';
                    removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                    removeBtn.onclick = function() {
                        removeVehicleImage(input, i);
                    };

                    previewDiv.appendChild(img);
                    previewDiv.appendChild(removeBtn);
                    previewContainer.appendChild(previewDiv);
                }

                reader.readAsDataURL(input.files[i]);
            }
        }
    }


    
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const toggleIcon = document.getElementById('togglePasswordIcon');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Toggle the icon
            toggleIcon.classList.toggle('fa-eye');
            toggleIcon.classList.toggle('fa-eye-slash');
        });
    });
</script>

<script>
    function initAutocomplete() {
        const addressInput = document.getElementById('address');

        if (!addressInput) return;

        const autocomplete = new google.maps.places.Autocomplete(addressInput, {
            // Removed country restrictions to allow worldwide locations
            fields: ['address_components', 'formatted_address', 'geometry'],
            types: ['address']
        });

        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();

            if (!place.geometry || !place.address_components) {
                console.warn('No geometry or address components available');
                return;
            }

            // Update lat/lng hidden fields
            document.getElementById('latitude').value = place.geometry.location.lat();
            document.getElementById('longitude').value = place.geometry.location.lng();

            // Parse address components
            let address1 = '';
            let apt = '';
            let city = '';
            let state = '';
            let country = '';
            let zipCode = '';

            place.address_components.forEach(component => {
                const componentType = component.types[0];

                switch (componentType) {
                    case 'street_number':
                        address1 = component.long_name;
                        break;
                    case 'route':
                        address1 = address1 ? `${address1} ${component.long_name}` : component.long_name;
                        break;
                    case 'subpremise':
                        apt = component.long_name;
                        break;
                    case 'locality':
                    case 'postal_town':
                        city = component.long_name;
                        break;
                    case 'administrative_area_level_1':
                        state = component.short_name;
                        break;
                    case 'country':
                        country = component.long_name;
                        break;
                    case 'postal_code':
                        zipCode = component.long_name;
                        break;
                }
            });

            // Update form fields
            if (address1) document.getElementById('address').value = address1;
            if (apt) document.getElementById('apt').value = apt;
            if (city) document.getElementById('city').value = city;
            if (state) document.getElementById('state').value = state;
            if (country) document.getElementById('country').value = country;
            if (zipCode) document.getElementById('zip_code').value = zipCode;
        });

        // Optional: Reverse geocode existing address on edit
        @if(isset($driver -> driverAdress) && $driver -> driverAdress -> address)
        const geocoder = new google.maps.Geocoder();
        geocoder.geocode({
                address: "{{ $driver->driverAdress->address }}"
            }
            , (results, status) => {
                if (status === 'OK' && results[0]) {
                    document.getElementById('latitude').value = results[0].geometry.location.lat();
                    document.getElementById('longitude').value = results[0].geometry.location.lng();
                }
            }
        );
        @endif
    }

    document.addEventListener('DOMContentLoaded', initAutocomplete);
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{\App\Models\Setting::first()->google_api_key}}&libraries=places&callback=initAutocomplete" async defer></script>

@endsection
