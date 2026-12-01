@extends('layouts.master')
@section('title')
    Update Profile
@endsection

@section('content')
    @session('success')
        <div class="alert alert-success">{{$value}}</div>
    @endsession

    <form action="/profile" method="POST">
        @csrf
        @method("PUT")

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
            <label class="form-label">Age</label>
            <input name="age" class="form-control" type="number" value="{{old('age') ?: $profile->age}}">
        </div>
        <div class="mb-3">
            <label class="form-label">Biodata</label>
            <textarea class="form-control" name="bio" id="" cols="30" rows="10">{{old('bio') ?: $profile->bio}}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection