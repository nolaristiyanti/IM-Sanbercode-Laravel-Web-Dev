@extends('layouts.master')

@section('title')
    Detail Category
@endsection

@section('content')
    <h1 class="text-primary">{{$category->name}}</h1>
    <p>{{$category->description}}</p>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Stock</th>
                @if (Auth::check() && Auth::user()->role === "admin")
                <th scope="col">Action</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <th scope="row">{{$loop->iteration}}</th>
                    <td>{{$product->name}}</td>
                    <td>{{$product->stock}}</td>
                    @if (Auth::check() && Auth::user()->role === "admin")
                    <td>
                        <a href="/product/{{$product->id}}" class="btn btn-info btn-sm">Detail</a>
                    </td>
                     @endif
                </tr>
            @empty
                <tr>
                    <td>Tidak ada product</td>
                </tr>
            @endforelse
            
        </tbody>
    </table>

    <a href="/category" class="btn btn-secondary">Kembali</a>
@endsection