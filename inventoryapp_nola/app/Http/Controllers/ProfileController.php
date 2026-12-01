<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Profile;

class ProfileController extends Controller
{
    public function getProfile() {
        $profile = Auth::user()->profile;

        if($profile) {
            return view('profile.edit', ["profile" => $profile]);
        } else {
            return view('profile.create');
        }
    }

    public function store(Request $request) {
        $request->validate([
            "age" => ["required"],
            "bio" => ["required"],
        ]);

        $currentUser = Auth::user();

        $profile =  new Profile;
        $profile->age = $request->input("age");
        $profile->bio = $request->input("bio");
        $profile->user_id = $currentUser->id;
        $profile->save();

        return redirect("/profile")->with("success", "Berhasil buat profile!");
    }

    public function update(Request $request) {
        $request->validate([
            "age" => ["required"],
            "bio" => ["required"],
        ]);

        $profile = Auth::user()->profile;

        $profile->age = $request->input("age");
        $profile->bio = $request->input("bio");
        $profile->save();

        return redirect("/profile")->with("success", "Berhasil update profile!");
    }
}
