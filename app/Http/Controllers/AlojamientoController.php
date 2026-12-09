<?php

namespace App\Http\Controllers;

use App\Models\Alojamiento;
use Illuminate\Http\Request;

class AlojamientoController extends Controller
{
    public function index(Request $request)
    {
        $alojamientos = $request->user()->alojamientos()->latest()->get();
        return view('alojamientos.index', compact('alojamientos'));
    }

    public function create()
    {
        return view('alojamientos.create');
    }

    public function store(Request $request)
    {
        $request->user()->alojamientos()->create($this->validar($request));
        return redirect()->route('alojamientos.index')->with('status', 'Alojamiento creado.');
    }

    public function edit(Request $request, Alojamiento $alojamiento)
    {
        $this->autorizar($request, $alojamiento);
        return view('alojamientos.edit', compact('alojamiento'));
    }

    public function update(Request $request, Alojamiento $alojamiento)
    {
        $this->autorizar($request, $alojamiento);
        $alojamiento->update($this->validar($request));
        return redirect()->route('alojamientos.index')->with('status', 'Alojamiento actualizado.');
    }

    public function destroy(Request $request, Alojamiento $alojamiento)
    {
        $this->autorizar($request, $alojamiento);
        $alojamiento->delete();
        return redirect()->route('alojamientos.index')->with('status', 'Alojamiento eliminado.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'ciudad' => ['required', 'string', 'max:255'],
            'url_ical' => ['nullable', 'url', 'max:2000'],
        ]);
    }

    private function autorizar(Request $request, Alojamiento $alojamiento): void
    {
        abort_unless($alojamiento->user_id === $request->user()->id, 403);
    }
}