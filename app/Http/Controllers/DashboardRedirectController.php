<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardRedirectController extends Controller
{
    /**
     * Redirect authenticated user to the dashboard for their assigned role.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        $user = $request->user();

        if ($user?->hasRole('admin_tu')) {
            return redirect()->route('admin.dashboard');
        }
        if ($user?->hasRole('waka_kurikulum')) {
            return redirect()->route('waka.dashboard');
        }
        if ($user?->hasRole('guru')) {
            return redirect()->route('guru.dashboard');
        }
        if ($user?->hasRole('siswa')) {
            return redirect()->route('siswa.dashboard');
        }

        return view('dashboard');
    }
}
