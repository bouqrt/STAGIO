<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        $files = \App\Models\Candidature::where('user_id', $user->id)
            ->orWhereHas('offre.entreprise', fn ($q) => $q->where('user_id', $user->id))
            ->whereNotNull('cv')->pluck('cv')->filter();
        Auth::logout();

        $user->delete();
        foreach ($files as $path) {
            if (str_starts_with($path, 'cvs/') && !str_contains($path, '..') &&
                !\App\Models\Candidature::where('cv', $path)->exists()) {
                \Illuminate\Support\Facades\Storage::disk('local')->delete($path);
                \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
