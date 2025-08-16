<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        return view('profile');
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user_id = auth()->user()->id;
        $user    = User::query()->findOrFail($user_id);

        $user->name      = $request->input('name');
        $user->email     = $request->input('email');
        $user->password  = Hash::make($request->input('password'));

        $user->update();
        return back()->with('success', '.پروفایل شما با موفقیت بروزرسانی شد');
    }
}

