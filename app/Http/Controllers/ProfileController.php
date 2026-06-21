<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('v_profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'store_name'        => 'nullable|string|max:255',
            'store_description' => 'nullable|string|max:1000',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'store_name'            => $request->store_name,
            'store_description'     => $request->store_description,
            'rajaongkir_city_id'    => $request->rajaongkir_city_id    ?: $user->rajaongkir_city_id,
        'rajaongkir_city_label' => $request->rajaongkir_city_label ?: $user->rajaongkir_city_label,
        ]);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}