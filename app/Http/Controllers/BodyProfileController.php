<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BodyProfileController extends Controller
{
    public function edit()
    {
        $profile = Auth::user()->bodyProfile;
        return view('user.wardrobe.body-profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'height_cm' => ['nullable', 'integer', 'min:100', 'max:250'],
            'weight_kg' => ['nullable', 'integer', 'min:30', 'max:250'],
            'usual_size' => ['nullable', 'string', 'max:20'],
            'fit_preference' => ['nullable', 'in:slim,regular,oversized,relaxed'],
            'silhouette_notes' => ['nullable', 'string', 'max:255'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->bodyProfile()->updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return redirect()->route('body-profile.edit')->with('success', 'Profil tubuh & preferensi gaya berhasil disimpan.');
    }

    public function destroy()
    {
        if (Auth::user()->bodyProfile) {
            Auth::user()->bodyProfile->delete();
        }

        return redirect()->route('body-profile.edit')->with('success', 'Data profil tubuh berhasil dihapus dari sistem.');
    }
}
