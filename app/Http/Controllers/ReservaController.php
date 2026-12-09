<?php

namespace App\Http\Controllers;

use App\Models\Alojamiento;
use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $alojamientos = $request->user()
            ->alojamientos()
            ->with(['reservas' => fn ($q) => $q->orderBy('fecha_entrada')])
            ->get();

        return view('reservas.index', compact('alojamientos'));
    }

    public function create(Request $request)
    {
        $alojamientos = $request->user()->alojamientos()->get();
        return view('reservas.create', compact('alojamientos'));
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);
        $alojamiento = $this->alojamientoDelUsuario($request, $datos['alojamiento_id']);

        $alojamiento->reservas()->create([
            'nombre_huesped' => $datos['nombre_huesped'],
            'fecha_entrada' => $datos['fecha_entrada'],
            'fecha_salida' => $datos['fecha_salida'],
            'origen' => 'manual',
        ]);

        return redirect()->route('reservas.index')->with('status', 'Reserva creada.');
    }

    public function destroy(Request $request, Reserva $reserva)
    {
        abort_unless($reserva->alojamiento->user_id === $request->user()->id, 403);
        $reserva->delete();

        return redirect()->route('reservas.index')->with('status', 'Reserva eliminada.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'alojamiento_id' => ['required', 'integer'],
            'nombre_huesped' => ['required', 'string', 'max:255'],
            'fecha_entrada' => ['required', 'date'],
            'fecha_salida' => ['required', 'date', 'after:fecha_entrada'],
        ]);
    }

    private function alojamientoDelUsuario(Request $request, int $id): Alojamiento
    {
        return $request->user()->alojamientos()->findOrFail($id);
    }
}