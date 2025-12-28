<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        a.navbar-brand {
            color: blueviolet;
            font-size: 25px;
            font-weight: 900;
        }
        li.nav-item.mb-2.active {
            background: #8a2be2;
        }
        .loader-div{
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255,255,255,0.6);
            z-index: 9999;
        }
        .loader-div>div{
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100%;
        }
        .validation-error-block {
            color: red;
        }
    </style>

    @yield('styles')
</head>
<body class="bg-light">

    <div class="loader-div" style="display: none;"><div><img src="{{asset('default/page-loader.gif') }}" width="100"></div></div>

    <!-- Navbar (Optional) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid mx-4">
            <a class="navbar-brand" href="#">{{ config('app.name') }}</a>

            <!-- Right Side Username -->
            <div class="ms-auto text-white">
                {{ auth()->user()->name ?? '' }}
            </div>
        </div>
    </nav>

    
    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            @include('layouts.partials.sidebar')

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if (session()->has('status'))
            toasterAlert('success',"{{ session()->get('status') }}");
        @endif

        @if (session()->has('success'))
            toasterAlert('success',"{{ session()->get('success') }}");
        @endif

        @if (session()->has('error'))
            toasterAlert('error',"{{ session()->get('error') }}");
        @endif

        @if (session()->has('warning'))
            toasterAlert('warning',"{{ session()->get('warning') }}");
        @endif

        @if (session()->has('info'))
            toasterAlert('info',"{{ session()->get('info') }}");
        @endif
        
        function toasterAlert(status, message) {

            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                // showCancelButton :true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });

            Toast.fire({
                icon: status,
                title: message
            });

        }

        function fireSuccessSwal(title,message){
            Swal.fire({
                title: title, 
                text: message, 
                type: "success",
                icon: "success",
                confirmButtonText: "Okay",
                confirmButtonColor: "#04a9f5"
            });
        }

        function fireWarningSwal(title,message){
        Swal.fire({
                title: title, 
                text: message, 
                type: "warning",
                icon: "warning",
                confirmButtonText: "Okay",
                confirmButtonColor: "#04a9f5"
            });
        }

        function fireErrorSwal(title,message){
            Swal.fire({
                title: title, 
                text: message, 
                type: "error",
                icon: "error",
                confirmButtonText: "Okay",
                confirmButtonColor: "#04a9f5"
            });
        }
    </script>

    @yield('_scripts')
</body>
</html>
