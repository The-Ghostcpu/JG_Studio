<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use Illuminate\Http\Request;

class BarberController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.dashboard');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        Barber::create($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Barbero creado.');
    }

    public function destroy(Barber $barber)
    {
        $barber->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Barbero eliminado.');
    }
}
