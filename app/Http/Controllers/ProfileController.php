<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load('profile');

        $kecamatans = [
            'Pamekasan', 'Pademawu', 'Galis', 'Larangan', 'Tlanakan',
            'Proppo', 'Palengaan', 'Pegantenan', 'Kadur', 'Pakong',
            'Waru', 'Batumarmar', 'Pasean',
        ];

        return view('profile.edit', [
            'user' => $user,
            'kecamatans' => $kecamatans,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->profile;

        DB::transaction(function () use ($request, $user, $profile) {
            $user->update([
                'name' => $request->string('name')->trim()->toString(),
                'email' => $request->string('email')->lower()->trim()->toString(),
                'phone' => $request->string('phone')->trim()->toString(),
            ]);

            $avatarPath = $profile?->avatar_path;
            if ($request->hasFile('avatar')) {
                if ($avatarPath && Storage::disk('public')->exists($avatarPath)) {
                    Storage::disk('public')->delete($avatarPath);
                }
                $file = $request->file('avatar');
                $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                $avatarPath = $file->storeAs('avatars', $filename, 'public');
            }

            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'business_name' => $request->string('business_name')->trim()->toString() ?: $user->name,
                    'whatsapp_number' => $request->string('whatsapp_number')->trim()->toString() ?: $user->phone,
                    'avatar_path' => $avatarPath,
                    'address' => $request->string('address')->trim()->toString(),
                    'kecamatan' => $request->string('kecamatan')->toString(),
                    'kabupaten' => $request->string('kabupaten')->trim()->toString(),
                    'business_description' => $request->string('business_description')->trim()->toString(),
                ]
            );
        });

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
