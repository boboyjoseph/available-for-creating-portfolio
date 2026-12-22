<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function show(string $username): View
    {
        $user = User::query()
            ->where('username', $username)
            ->where('is_active', true)
            ->firstOrFail();

        $projects = $user->projects()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        $skills = $user->skills()
            ->orderBy('category')
            ->orderBy('sort_order')
            ->get();

        $experiences = $user->experiences()
            ->orderByDesc('is_current')
            ->orderByDesc('start_date')
            ->orderBy('sort_order')
            ->get();

        return view('portfolio.show', compact('user', 'projects', 'skills', 'experiences'));
    }
}
