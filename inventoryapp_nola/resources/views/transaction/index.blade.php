@extends('layouts.master')
@section('title')
    Tampil Transaction
@endsection

@section('content')
    <a href="/transaction/create" class="btn btn-primary my-3">Input Transaction</a>

    @session('success')
        <div class="alert alert-success">{{$value}}</div>
    @endsession

    @session('error')
        <div class="alert alert-danger">{{$value}}</div>
    @endsession

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Product</th>
                <th scope="col">Type</th>
                <th scope="col">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <th scope="row">{{$loop->iteration}}</th>
                    <td>{{$transaction->user->name}}</td>
                    <td>{{$transaction->product->name}}</td>
                    <td>
                        @if($transaction->type === 'in')
                            <span class="badge bg-success">{{$transaction->type}}</span>
                        @else
                            <span class="badge bg-danger">{{$transaction->type}}</span>
                        @endif
                    </td>
                    <td>{{$transaction->amount}}</td>
                </tr>
            @empty
                <tr>
                    <td>Transaction masih kosong</td>
                </tr>
            @endforelse
            
        </tbody>
        </table>
@endsection