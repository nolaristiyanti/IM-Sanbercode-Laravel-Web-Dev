@extends('layouts.master')
@section('title')
    Transaction
@endsection

@section('content')
    <form action="/transaction" method="POST">
        @csrf

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Product</label>
            <select name="product_id" class="form-control">
                <option value="">--Select a Product--</option>
                @forelse ($products as $product)
                    <option value="{{$product->id}}">{{$product->name}}</option>
                @empty
                    <option value="">Product Kosong</option>
                @endforelse
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Type</label>
            <select name="type" class="form-control">
                <option value="">--Select Type--</option>
                <option value="in">Product Masuk</option>
                <option value="out">Product Keluar</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Amount</label>
            <input type="numer" name="amount" class="form-control" min="1">
        </div>
        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea class="form-control" name="notes" id="" cols="30" rows="10"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection