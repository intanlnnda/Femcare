<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($user->id)],
            'age' => ['nullable', 'integer', 'min:15', 'max:100'],
            'current_kb' => ['nullable', 'string', 'max:255'],
            'is_breastfeeding' => ['nullable', 'boolean'],
            'education_notifications_enabled' => ['nullable', 'boolean'],
        ]);

        $user->update([
            ...$validated,
            'is_breastfeeding' => $request->boolean('is_breastfeeding'),
            'education_notifications_enabled' => $request->boolean('education_notifications_enabled'),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
