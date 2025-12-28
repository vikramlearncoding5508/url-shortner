@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-sm">
                <div class="card-header text-center bg-primary text-white">
                    <h4 class="mb-0">Login</h4>
                </div>

                <div class="card-body">
                    <form method="POST" id="loginForm">
                        @csrf

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="Enter email"
                                   required>

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Enter password"
                                   required>

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" class="form-check-input">
                            <label class="form-check-label">Remember Me</label>
                        </div>

                        <!-- Submit -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                Login

                                <img src="{{ asset('default/spinner.png') }}" alt="spinner-loader" class="d-none btn_loader sppiner" />
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection


@section('_scripts')
<script>
    // Login Ajax
    $(document).on('submit', '#loginForm', function(e){
        e.preventDefault();
        let formData = new FormData(this);

        $('.validation-error-block').remove();
        $('.btn_loader').removeClass('d-none');

        $.ajax({
            type: 'post',
            url: "{{route('login.submit')}}",
            data: formData,
            dataType: "json",
            processData: false, // Prevent jQuery from processing the data
            contentType: false, // Prevent jQuery from setting content type
            success: function(response, textStatus, jqXHR){
                window.location.href=response.redirect_url;
            },
            error: function(response, textStatus, jqXHR){
                if(response.status === 400){
                    toasterAlert('error',response.responseJSON.message);
                } else {                    
                    var errorLabelTitle = '';
                    $.each(response.responseJSON.errors, function (key, item) {
                        errorLabelTitle = '<span class="validation-error-block">'+item[0]+'</sapn>';
                        
                        let inputElmt = $(`input[name='${key}']`);
                    });
                }
            },
            complete: function(response){
                $('.btn_loader').addClass('d-none');
            }
        });
    });
</script>
@endsection