@extends('main')

@section('main-content')
<div class="container my-4">
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach ($products as $product)
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->tile }}</h5>
                        <hr>
                        <img src="{{ asset('images/image_example.png') }}" class="img-thumbnail" alt="...">
                        <a href="{{ route('product.index') }}" class="stretched-link"></a>
                    </div>
                    <div class="card-footer">
                        <p class="text-lg-center"><strong>RM1000.00</strong></p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
<div class="d-flex justify-content-center mt-4 ml-2">
    {{ $products->onEachSide(1)->links('pagination::bootstrap-5') }}
</div>
@endsection
