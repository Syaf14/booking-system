<div class="row">
    <div class="col-md-6 d-flex justify-content-center align-items-center bg-info">
        <div class="card my-4">
            <div class="card-title text-center"><strong>LOGIN</strong></div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="floatingUsername">Username  :</label>
                    <input type="text" class="form-control" id="floatingUsername">
                </div>
                <div class="mb-3">
                    <label for="floatingPassword">Password  :</label>
                    <input type="text" class="form-control" id="floatingPassword">
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <a href="{{ route('dashboard.index') }}" class="btn btn-success">Login</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 bg-light">
        <div class="d-flex justify-content-center">
            <img src="{{ asset('images/booking_logo.png') }}" alt="" class="img-fluid w-50">
        </div>
    </div>
</div>

