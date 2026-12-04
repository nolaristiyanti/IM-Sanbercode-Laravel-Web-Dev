@extends('layouts.master')
@section('title')
    Detail Product
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row g-4 align-items-center">
            <div class="col-md-5">
                <img
                    src="{{asset('image/'.$product->image)}}"
                    class="img-fluid rounded-3"
                    style="width: 100%; height: 380px; object-fit: contain;"
                    alt="{{ $product->name }}"
                >
            </div>

            <div class="col-md-7">
                <h3 class="fw-bold mb-2">{{$product->name }}</h3>
                <h3 class="text-primary fw-bold mb-4">{{$product->formattedPrice}}</h3>
                <p class="fw-semibold mb-4">Stock : {{$product->stock}}</p>

                <hr>

                <div class="mb-4">
                    <h6 class="fw-semibold mb-2">Product Description :</h6>
                    <p class="text-muted lh-lg">{{$product->description}}</p>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="/product" class="btn btn-secondary px-4">Kembali</a>
        </div>
    </div>
@endsection