@extends('global.layouts')

@section('main_contents')
    <div class="row min-vh-100 d-flex justify-content-center align-items-center">
        <div class="col-md-7">
            <div class="d-flex justify-content-center py-3">
                <div class="card border-2 w-50">
                    <div class="card-title text-center">
                        <h3><strong>LOGIN</strong></h3>
                    </div>
                    <hr>
                    <form action="{{ route('login.auth') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="mb-2" id="email_input">
                            <label for="email" class="mb-2">Email:</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter here....">
                        </div>
                        <div class="mb-2" id="password_input">
                            <label for="password" class="mb-2">Password:</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Enter password...">
                        </div>
                        <div class="text-center" style="font-size: x-small;">
                            <div class="row">
                                <a href="#" class="col link-opacity-10-hover">Forgot password?</a>
                                <a href="{{ route('register') }}" class="col link-opacity-10-hover">Sign up</a>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end m-2">
                        <button class="btn btn-success" type="submit">Login</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-5 h-100">
            <div class="d-flex justify-content-center align-items-center min-vh-100"
                style="background: linear-gradient(135deg, rgba(87,242,247,1) 0%, rgba(87,211,230,1) 50%, rgba(250,127,215,1) 100%);">
                <img src="{{ asset('images/logo.png') }}" alt="">
            </div>
        </div>
    </div>
@endsection
