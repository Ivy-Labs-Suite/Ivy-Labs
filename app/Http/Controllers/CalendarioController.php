<?php

namespace App\Http\Controllers;

use App\Models\Alojamiento;
use App\Models\Calendario;
use Illuminate\Http\Request;

class CalendarioController extends Controller
{
    public function index(Request $request, Alojamiento $alojamiento)
    {
        $this->autorizar($request, $alojamiento);
        $calendarios = $alojamiento->calendarios()->get();

        return view('calendarios.index', compact('alojamiento', 'calendarios'));
    }

    public function store(Request $request, Alojamiento $alojamiento)
    {
        $this->autorizar($request, $alojamiento);

        $datos = $request->validate([
            'plataforma' => ['required', 'in:airbnb,booking,otro'],
            'url' => ['required', 'url', 'max:2000'],
        ]);

        $alojamiento->calendarios()->create($datos);

        return redirect()->route('alojamientos.calendarios.index', $alojamiento)
            ->with('status', 'Calendario añadido.');
    }

    public function destroy(Request $request, Calendario $calendario)
    {
        $alojamiento = $calendario->alojamiento;
        $this->autorizar($request, $alojamiento);
        $calendario->delete();

        return redirect()->route('alojamientos.calendarios.index', $alojamiento)
            ->with('status', 'Calendario eliminado.');
    }

    private function autorizar(Request $request, Alojamiento $alojamiento): void
    {
        abort_unless($alojamiento->user_id === $request->user()->id, 403);
    }
}