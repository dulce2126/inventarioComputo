<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Mantenimiento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MantenimientoController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $mantenimientos = Mantenimiento::query()
            ->with('equipo')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('tipo_mantenimiento', 'ilike', "%{$search}%")
                    ->orWhere('descripcion_falla', 'ilike', "%{$search}%")
                    ->orWhere('acciones_realizadas', 'ilike', "%{$search}%")
                    ->orWhereHas('equipo', function ($query) use ($search) {
                        $query->where('tipo_equipo', 'ilike', "%{$search}%")
                            ->orWhere('num_serie', 'ilike', "%{$search}%")
                            ->orWhere('marca', 'ilike', "%{$search}%")
                            ->orWhere('modelo', 'ilike', "%{$search}%")
                            ->orWhere('caracteristicas', 'ilike', "%{$search}%");
                    });
            })
            ->latest('fecha_mantenimiento')
            ->paginate(10)
            ->withQueryString();

        return view('mantenimientos.index', compact('mantenimientos'));
    }

    public function create()
    {
        $equipos = Equipo::query()
            ->orderBy('tipo_equipo')
            ->orderBy('marca')
            ->get();

        return view('mantenimientos.create', compact('equipos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_equipo' => ['required', 'integer', Rule::exists('equipos', 'id_equipo')],
            'tipo_mantenimiento' => ['required', 'string', 'max:100'],
            'descripcion_falla' => ['nullable', 'string'],
            'acciones_realizadas' => ['required', 'string'],
            'fecha_mantenimiento' => ['required', 'date'],
        ]);

        Mantenimiento::create($validated);

        return redirect()
            ->route('mantenimientos.index')
            ->with('success', 'Mantenimiento creado correctamente.');
    }

    public function show(Mantenimiento $mantenimiento)
    {
        $mantenimiento->load('equipo.ubicacion');

        return view('mantenimientos.show', compact('mantenimiento'));
    }

    public function edit(Mantenimiento $mantenimiento)
    {
        $equipos = Equipo::query()
            ->orderBy('tipo_equipo')
            ->orderBy('marca')
            ->get();

        return view('mantenimientos.edit', compact('mantenimiento', 'equipos'));
    }

    public function update(Request $request, Mantenimiento $mantenimiento)
    {
        $validated = $request->validate([
            'id_equipo' => ['required', 'integer', Rule::exists('equipos', 'id_equipo')],
            'tipo_mantenimiento' => ['required', 'string', 'max:100'],
            'descripcion_falla' => ['nullable', 'string'],
            'acciones_realizadas' => ['required', 'string'],
            'fecha_mantenimiento' => ['required', 'date'],
        ]);

        $mantenimiento->update($validated);

        return redirect()
            ->route('mantenimientos.index')
            ->with('success', 'Mantenimiento actualizado correctamente.');
    }

    public function destroy(Mantenimiento $mantenimiento)
    {
        $mantenimiento->delete();

        return redirect()
            ->route('mantenimientos.index')
            ->with('success', 'Mantenimiento eliminado correctamente.');
    }
}
