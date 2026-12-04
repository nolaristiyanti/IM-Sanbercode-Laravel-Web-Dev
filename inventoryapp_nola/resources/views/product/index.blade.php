@extends('layouts.master')
@section('title')
    List Product
@endsection

@section('content')
    @if (Auth::check() && Auth::user()->role === "admin")
    <a href="/product/create" class="btn btn-primary my-3">Tambah</a>
    @endif

    @session('success')
        <div class="alert alert-success">{{$value}}</div>
    @endsession

    <div class="row">
        @forelse ($products as $product)
        <div class="col-4">
            <div class="card">
                <img src="{{asset('image/'.$product->image)}}" class="card-img-top" alt="...">
                <div class="card-body">
                    <span class="badge bg-primary my-3">{{$product->category->name}}</span>
                    <h5 class="card-title">{{Str::limit($product->name, 20, '...')}}</h5>
                    <p class="text-primary fw-bold">{{$product->formattedPrice}}</p>
                    <p class="text-primary">Jumlah Stock: {{$product->stock}}</p>
                    <p class="card-text">{{Str::limit($product->description, 100, '...')}}</p>
                    <div class="d-grid">
                        <a href="/product/{{$product->id}}" class="btn btn-primary">Read More</a>
                    </div>
                    @if (Auth::check() && Auth::user()->role === "admin")
                    <div class="row my-3">
                        <div class="col">
                            <div class="d-grid">
                                <a href="/product/{{$product->id}}/edit" class="btn btn-warning">Edit</a>
                            </div>
                        </div>
                        <div class="col">
                            <form action="/product/{{$product->id}}" method="POST">
                                @csrf
                                @method("DELETE")
                                <div class="d-grid">
                                    <input type="submit" value="Delete" class="btn btn-danger">
                                </div>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <p>Belum ada data product</p>
        @endforelse
    </div>
@endsection