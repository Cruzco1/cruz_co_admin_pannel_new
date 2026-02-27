<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Forget Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="{{asset('images/logo3.png').'/'}}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            overflow-x: hidden;
            background-color: #E6E6E6;
        }

        .container-fluid {
            height: 100vh;
        }

        .left-panel {
            background-color: #E6E6E6;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .left-panel img {
            max-width: 90%;
            height: 95%;
            border-radius: 6%;
        }

        .right-panel {
            background-color: #FFE399;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .form-wrapper {
            width: 100%;
            max-width: 450px;
        }

        .form-control {
            font-size: 16px;
        }

        .btn-toggle-password {
            background-color: #000;
            color: #fff;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-toggle-password:hover {
            background-color: #000;
            color: white;

        }

        button.singup_btn {
            background-color: #000;
            color: white;
            padding: 10px;
        }

        button.singup_btn:hover {
            background-color: #000;
            color: white;
        }

        @media (max-width: 768px) {
            .left-panel {
                display: none;
            }
        }

    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row h-100 no-gutters">
            <!-- Left Image Panel -->
            @if ($type === 'admin')
                <div class="col-lg-6 left-panel">
                    <img src="{{ asset('images/admin.png') }}" alt="Forget Password">
                </div>
                @else
                <div class="col-lg-6 left-panel">
                    <img src="{{ asset('images/main_screen_logo.jpg') }}" alt="Forget Password">
                </div>
            @endif

            <!-- Right Form Panel -->
            <div class="col-lg-6 right-panel">
                <div class="form-wrapper">
                    <form action="{{ route('send_forget_email') }}" method="POST">
                        @csrf
                        {{-- Session alert message --}}
                        @if(session('alert'))
                        <div class="alert alert-{{ session('alert.type') ?? 'danger' }} alert-dismissible fade show" role="alert">
                            <strong>{{ session('alert.heading') ?? 'Alert' }}</strong><br>
                            {{ session('alert.message') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif
                        <input type="hidden" name="user-type" id="user-type" value="admin">

                        <div class="text-center mb-4">
                            <img src="{{ asset('images') }}/{{ \App\Models\Setting::first()->logo ?? '' }}" style="height: 80px;" class="mb-3" />
                            <h2 style="color: black; font-weight: 700;">Forget Password</h2>
                        </div>

                        <div class="form-group">
                            <label style="color: black;">Email Address</label>
                            <input id="email" type="email" class="form-control" name="email" required autocomplete="email" autofocus>
                        </div>


                        <div class="form-group">
                            <button class="singup_btn btn btn-block" type="submit">Send Email</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JS scripts -->
    <!-- jQuery (required for Bootstrap 4) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 4.6 JS (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.innerHTML = 'Hide';
            } else {
                passwordInput.type = 'password';
                toggleButton.innerHTML = 'Show';
            }
        }

    </script>

</body>
</html>
