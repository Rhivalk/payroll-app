<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\AppSetting;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = AppSetting::first();
        return view('settings.app', compact('settings'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required'     => 'Password baru wajib diisi.',
            'new_password.min'          => 'Password baru minimal 6 karakter.',
            'new_password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah.');
    }

    public function updateTheme(Request $request)
    {
        $request->validate(['theme' => 'required|in:light,dark']);
        $user = Auth::user();
        $user->theme = $request->theme;
        $user->save();
        return back()->with('success', 'Tema berhasil diubah.');
    }

    public function updateLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'logo.required' => 'File logo wajib dipilih.',
            'logo.image'    => 'File harus berupa gambar.',
            'logo.mimes'    => 'Format logo harus PNG, JPG, atau JPEG.',
            'logo.max'      => 'Ukuran logo maksimal 2MB.',
        ]);

        $path = $request->file('logo')->store('logos', 'public');

        $settings = AppSetting::firstOrCreate([]);
        $settings->logo_path = $path;
        $settings->save();

        return back()->with('success', 'Logo berhasil diupload.');
    }

    public function updateCompany(Request $request)
    {
        $request->validate([
            'company_name'    => 'required|string|max:100',
            'company_address' => 'nullable|string|max:255',
            'company_email'   => 'nullable|email|max:100',
            'company_phone'   => 'nullable|string|max:30',
        ]);

        $settings = AppSetting::firstOrCreate([]);
        $settings->fill($request->only('company_name', 'company_address', 'company_email', 'company_phone'));
        $settings->save();

        return back()->with('success', 'Informasi perusahaan berhasil disimpan.');
    }
}
