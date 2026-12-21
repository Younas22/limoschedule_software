<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    /**
     * The admin panel's own dark/light preference, kept in session and
     * separate from Setting::theme_mode (the public website's theme) — an
     * admin flipping their own view must never change what customers see.
     */
    public function toggle(Request $request): RedirectResponse|JsonResponse
    {
        $current = session('admin_theme_mode', setting('theme_mode', 'dark'));

        $mode = $current === 'light' ? 'dark' : 'light';
        session(['admin_theme_mode' => $mode]);

        // The topbar toggle switches the theme in the browser and only saves
        // it here, so answer with JSON instead of redirecting (no reload).
        if ($request->expectsJson()) {
            return response()->json(['theme' => $mode]);
        }

        return back();
    }
}
