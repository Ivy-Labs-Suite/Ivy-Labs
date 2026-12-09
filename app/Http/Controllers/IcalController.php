<?php

namespace App\Http\Controllers;

use App\Models\Alojamiento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class IcalController extends Controller
{
    public function importar(Request $request, Alojamiento $alojamiento)
    {
        abort_unless($alojamiento->user_id === $request->user()->id, 403);

        if (! $alojamiento->url_ical) {
            return back()->with('status', 'Este alojamiento no tiene URL iCal.');
        }

        try {
            $respuesta = Http::timeout(15)->get($alojamiento->url_ical);
        } catch (\Throwable $e) {
            return back()->with('status', 'No se pudo conectar con la URL iCal.');
        }

        if (! $respuesta->successful()) {
            return back()->with('status', 'La URL iCal devolvió un error.');
        }

        $creadas = 0;

        foreach ($this->leerEventos($respuesta->body()) as $evento) {
            $reserva = $alojamiento->reservas()->firstOrCreate(
                ['uid_ical' => $evento['uid']],
                [
                    'nombre_huesped' => 'Pendiente de datos',
                    'fecha_entrada' => $evento['inicio'],
                    'fecha_salida' => $evento['fin'],
                    'origen' => 'ical',
                ]
            );

            if ($reserva->wasRecentlyCreated) {
                $creadas++;
            }
        }

        return back()->with('status', "Importación terminada: $creadas reservas nuevas.");
    }

    private function leerEventos(string $contenido): array
    {
        // Une las líneas largas que el formato iCal parte en varias
        $contenido = preg_replace("/\r?\n[ \t]/", '', $contenido);
        $eventos = [];

        preg_match_all('/BEGIN:VEVENT(.*?)END:VEVENT/s', $contenido, $bloques);

        foreach ($bloques[1] as $bloque) {
            $uid = $this->valor($bloque, 'UID');
            $inicio = $this->valor($bloque, 'DTSTART');
            $fin = $this->valor($bloque, 'DTEND');

            if (! $uid || ! $inicio || ! $fin) {
                continue;
            }

            try {
                $eventos[] = [
                    'uid' => $uid,
                    'inicio' => Carbon::parse(substr($inicio, 0, 8))->toDateString(),
                    'fin' => Carbon::parse(substr($fin, 0, 8))->toDateString(),
                ];
            } catch (\Throwable $e) {
                continue;
            }
        }

        return $eventos;
    }

    private function valor(string $bloque, string $campo): ?string
    {
        if (preg_match('/^' . $campo . '[^:\r\n]*:(.*)$/m', $bloque, $m)) {
            return trim($m[1]);
        }

        return null;
    }
}