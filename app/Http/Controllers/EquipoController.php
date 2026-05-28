<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $equipos = Equipo::query()
            ->with('ubicacion')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('tipo_equipo', 'ilike', "%{$search}%")
                    ->orWhere('num_serie', 'ilike', "%{$search}%")
                    ->orWhere('marca', 'ilike', "%{$search}%")
                    ->orWhere('modelo', 'ilike', "%{$search}%")
                    ->orWhere('caracteristicas', 'ilike', "%{$search}%")
                    ->orWhere('estado', 'ilike', "%{$search}%")
                    ->orWhereHas('ubicacion', function ($query) use ($search) {
                        $query->where('nombre_area', 'ilike', "%{$search}%");
                    });
            })
            ->orderBy('tipo_equipo')
            ->orderBy('marca')
            ->paginate(10)
            ->withQueryString();

        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        $ubicaciones = Ubicacion::query()
            ->orderBy('nombre_area')
            ->get();

        return view('equipos.create', compact('ubicaciones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_equipo' => ['required', 'string', 'max:100'],
            'num_serie' => ['required', 'string', 'max:100', Rule::unique('equipos', 'num_serie')],
            'marca' => ['required', 'string', 'max:100'],
            'modelo' => ['required', 'string', 'max:100'],
            'caracteristicas' => ['nullable', 'string'],
            'estado' => ['required', 'string', 'max:50'],
            'ubicacion_id' => ['required', 'integer', Rule::exists('ubicaciones', 'id_ubicacion')],
        ]);

        Equipo::create($validated);

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo creado correctamente.');
    }

    public function show(Equipo $equipo)
    {
        $equipo->load(['ubicacion', 'mantenimientos' => fn ($query) => $query->latest('fecha_mantenimiento')]);

        return view('equipos.show', compact('equipo'));
    }

    public function edit(Equipo $equipo)
    {
        $ubicaciones = Ubicacion::query()
            ->orderBy('nombre_area')
            ->get();

        return view('equipos.edit', compact('equipo', 'ubicaciones'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $validated = $request->validate([
            'tipo_equipo' => ['required', 'string', 'max:100'],
            'num_serie' => [
                'required',
                'string',
                'max:100',
                Rule::unique('equipos', 'num_serie')->ignore($equipo->id_equipo, 'id_equipo'),
            ],
            'marca' => ['required', 'string', 'max:100'],
            'modelo' => ['required', 'string', 'max:100'],
            'caracteristicas' => ['nullable', 'string'],
            'estado' => ['required', 'string', 'max:50'],
            'ubicacion_id' => ['required', 'integer', Rule::exists('ubicaciones', 'id_ubicacion')],
        ]);

        $equipo->update($validated);

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        if ($equipo->mantenimientos()->exists()) {
            return redirect()
                ->route('equipos.index')
                ->with('error', 'No se puede eliminar un equipo con mantenimientos registrados.');
        }

        $equipo->delete();

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }
}
