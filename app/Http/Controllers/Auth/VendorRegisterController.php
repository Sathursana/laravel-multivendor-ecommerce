<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Notifications\VendorWelcomeNotification;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VendorRegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.vendor-register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:99'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'logo' => ImageUploader::rules(required: false),
        ], ImageUploader::messages('logo'));

        $vendorRole = Role::firstOrCreate(['name' => 'vendor']);
        $password = Str::password(10);

        $vendor = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'logo' => ImageUploader::store($request->file('logo'), 'vendors'),
            'password' => $password,
            'role_id' => $vendorRole->id,
        ]);

        $vendor->notify(new VendorWelcomeNotification($password));

        return redirect()
            ->route('login')
            ->with('status', 'Check your email for your vendor password, then sign in.');
    }
}
