<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class ProfileController extends Controller
{
    public function index(Request $request, $id){
        $profile = Profile::find($id);

        return view('myprofile', compact('profile'));
    }

    public function update(Request $request, $id){
        $profile = Profile::findOrFail($id);

        $profile->name = $request->fullname;
        $profile->username = $request->username;
        $profile->email = $request->email;
        $profile->contact_number = $request->contact;
        $profile->address = $request->address;

        if ($request->filled('new_password')){
            if ($request->new_password !== $request->confirm_password) {
                return back()
                    ->withErrors([
                        'confirm_password' => 'New password and confirmation password do not match.'
                    ])
                    ->withInput();
            }
            if (!Hash::check($request->current_password, $profile->password)) {
                return back()->withErrors([
                    'current_password' => 'Current password is incorrect.'
                ]);
            }

            if ($request->new_password !== $request->confirm_password) {
                return back()->withErrors([
                    'confirm_password' => 'Passwords do not match.'
                ]);
            }

            $profile->password = Hash::make($request->new_password);
        }
        $profile->save();

        return back()->with('success', 'Profile updated successfully.');
    }
}
