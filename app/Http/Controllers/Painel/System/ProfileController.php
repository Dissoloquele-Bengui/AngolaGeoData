<?php

namespace App\Http\Controllers\Painel\System;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Exibe o perfil do utilizador autenticado.
     */
    public function show(): View
    {
        $user = auth()->user();

        return view('system.profile.show', compact('user'));
    }

    /**
     * Actualiza os dados básicos do perfil.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'                 => ['required', 'string', 'max:255'],
            'email'                => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'vc_preferred_language'=> ['nullable', 'string', 'max:5'],
            'vc_timezone'          => ['nullable', 'string', 'max:50'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Perfil actualizado com sucesso.');
    }

    /**
     * Actualiza a password do utilizador.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::defaults()],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password alterada com sucesso.');
    }

    /**
     * Actualiza a foto de perfil.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:2048'],
        ]);

        $user = auth()->user();

        // Remover foto anterior se existir
        if ($user->fp_profile_photo_path) {
            Storage::disk('public')->delete($user->fp_profile_photo_path);
        }

        $path = $request->file('photo')->store('profile-photos', 'public');

        $user->update(['fp_profile_photo_path' => $path]);

        return back()->with('success', 'Foto de perfil actualizada.');
    }

    /**
     * Remove a foto de perfil.
     */
    public function deletePhoto(): RedirectResponse
    {
        $user = auth()->user();

        if ($user->fp_profile_photo_path) {
            Storage::disk('public')->delete($user->fp_profile_photo_path);
            $user->update(['fp_profile_photo_path' => null]);
        }

        return back()->with('success', 'Foto de perfil removida.');
    }
}