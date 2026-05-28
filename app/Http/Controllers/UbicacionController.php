<?php

namespace App\Http\Controllers;

use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UbicacionController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $ubicaciones = Ubicacion::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nombre_area', 'ilike', "%{$search}%")
                    ->orWhereHas('equipos', function ($query) use ($search) {
                        $query->where('tipo_equipo', 'ilike', "%{$search}%")
                            ->orWhere('num_serie', 'ilike', "%{$search}%")
                            ->orWhere('marca', 'ilike', "%{$search}%")
                            ->orWhere('modelo', 'ilike', "%{$search}%")
                            ->orWhere('caracteristicas', 'ilike', "%{$search}%")
                            ->orWhere('estado', 'ilike', "%{$search}%");
                    });
            })
            ->withCount('equipos')
            ->orderBy('nombre_area')
            ->paginate(10)
            ->withQueryString();

        return view('ubicaciones.index', compact('ubicaciones'));
    }

    public function create()
    {
        return view('ubicaciones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_area' => ['required', 'string', 'max:150', Rule::unique('ubicaciones', 'nombre_area')],
            'capacidad' => ['required', 'integer', 'min:1'],
        ]);

        Ubicacion::create($validated);

        return redirect()
            ->route('ubicaciones.index')
            ->with('success', 'Ubicación creada correctamente.');
    }

    public function show(Ubicacion $ubicacion)
    {
        $ubicacion->load(['equipos' => fn ($query) => $query->orderBy('tipo_equipo')->orderBy('marca')]);

        return view('ubicaciones.show', compact('ubicacion'));
    }

    public function edit(Ubicacion $ubicacion)
    {
        return view('ubicaciones.edit', compact('ubicacion'));
    }

    public function update(Request $request, Ubicacion $ubicacion)
    {
        $validated = $request->validate([
            'nombre_area' => [
                'required',
                'string',
                'max:150',
                Rule::unique('ubicaciones', 'nombre_area')->ignore($ubicacion->id_ubicacion, 'id_ubicacion'),
            ],
            'capacidad' => ['required', 'integer', 'min:1'],
        ]);

        $ubicacion->update($validated);

        return redirect()
            ->route('ubicaciones.index')
            ->with('success', 'Ubicación actualizada correctamente.');
    }

    public function destroy(Ubicacion $ubicacion)
    {
        if ($ubicacion->equipos()->exists()) {
            return redirect()
                ->route('ubicaciones.index')
                ->with('error', 'No se puede eliminar una ubicación con equipos asignados.');
        }

        $ubicacion->delete();

        return redirect()
            ->route('ubicaciones.index')
            ->with('success', 'Ubicación eliminada correctamente.');
    }
}
