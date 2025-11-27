@extends('global.layouts')

@section('main_contents')
    <div class="row min-vh-100 d-flex justify-content-center align-items-center">
        <div class="col-md-5 h-100">
            <div class="d-flex justify-content-center align-items-center min-vh-100"
                style="background: linear-gradient(135deg, rgba(87,242,247,1) 0%, rgba(87,211,230,1) 50%, rgba(250,127,215,1) 100%);">
                {{-- Letak gambar untuk register --}}
                {{-- <img src="{{ asset('images/logo.png') }}" alt=""> --}}
            </div>
        </div>
        <div class="col-md-7">
            <div class="d-flex justify-content-center py-3">
                <div class="card border-2">
                    <div class="card-title text-center">
                        <h3><strong>Register</strong></h3>
                    </div>
                    <hr>
                    <form action="{{ route('register.auth') }}" method="post">
                        @csrf
                        <div class="card-body">
                            <div class="mb-2" id="fullname_input">
                                <label for="fullname" class="mb-2">Full Name:</label>
                                <input type="text" name="fullname" class="form-control" placeholder="Enter here....">
                            </div>
                            <div class="mb-2" id="email_input">
                                <label for="email" class="mb-2">Email:</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter email...">
                            </div>
                            <div class="mb-2" id="password_input">
                                <label for="password" class="mb-2">Password:</label>
                                <input type="text" name="password" class="form-control" placeholder="Enter password...">
                            </div>
                            <div class="text-center" style="font-size: x-small;">
                                <div class="row">
                                    <a href="{{ route('login') }}" class="col link-opacity-10-hover">Sign in</a>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end m-2">
                            <button class="btn btn-success" type="submit">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
