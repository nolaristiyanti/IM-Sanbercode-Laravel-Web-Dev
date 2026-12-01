@extends('layouts.master')
@section('title')
    Detail Product
@endsection

@section('content')
    <img src="{{asset('image/'.$product->image)}}" width="100%" height="400px" alt="...">

    <h5 class="text-primary">{{$product->name}}</h5>

    <p class="text-primary fw-bold">{{$product->price}}</p>
    <p class="text-primary">Stock: {{$product->stock}}</p>
    <p>{{$product->description}}</p>
    
    <a href="/product" class="btn btn-secondary btn-sm">Kembali</a>
@endsection