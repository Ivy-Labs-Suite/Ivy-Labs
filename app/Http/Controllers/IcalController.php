<?php

namespace App\Http\Controllers;

use App\Models\Alojamiento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class IcalController extends Controller
{
    // Un evento de más noches que esto se considera bloqueo, no reserva
    private const NOCHES_MAXIMAS_RESERVA = 30;

    public function importar(Request $request, Alojamiento $alojamiento)
    {
        abort_unless($alojamiento->user_id === $request->user()->id, 403);

        $calendarios = $alojamiento->calendarios;

        if ($calendarios->isEmpty()) {
            return back()->with('status', 'Este alojamiento no tiene calendarios.');
        }

        $reservasNuevas = 0;
        $bloqueosNuevos = 0;
        $reclasificados = 0;
        $fallidos = [];

        foreach ($calendarios as $calendario) {
            try {
                $respuesta = Http::timeout(15)->get($calendario->url);
            } catch (\Throwable $e) {
                $fallidos[] = ucfirst($calendario->plataforma);
                continue;
            }

            if (! $respuesta->successful()) {
                $fallidos[] = ucfirst($calendario->plataforma);
                continue;
            }

            foreach ($this->leerEventos($respuesta->body()) as $evento) {
                $tipo = $this->clasificar($evento, $calendario->plataforma);
                $existente = $alojamiento->reservas()->where('uid_ical', $evento['uid'])->first();

                if ($existente) {
                    if ($existente->origen !== 'manual' && $existente->tipo !== $tipo) {
                        $cambios = ['tipo' => $tipo];
                        if ($tipo === 'bloqueo' && $existente->nombre_huesped === 'Pendiente de datos') {
                            $cambios['nombre_huesped'] = 'Bloqueo';
                        }
                        $existente->update($cambios);
                        $reclasificados++;
                    }
                    continue;
                }

                $alojamiento->reservas()->create([
                    'uid_ical' => $evento['uid'],
                    'nombre_huesped' => $tipo === 'bloqueo' ? 'Bloqueo' : 'Pendiente de datos',
                    'fecha_entrada' => $evento['inicio'],
                    'fecha_salida' => $evento['fin'],
                    'origen' => $calendario->plataforma,
                    'tipo' => $tipo,
                ]);

                $tipo === 'bloqueo' ? $bloqueosNuevos++ : $reservasNuevas++;
            }
        }

        $mensaje = "Importación terminada: $reservasNuevas reservas y $bloqueosNuevos bloqueos nuevos";
        if ($reclasificados > 0) {
            $mensaje .= ", $reclasificados reclasificados";
        }
        $mensaje .= '.';
        if ($fallidos) {
            $mensaje .= ' No se pudo leer: ' . implode(', ', $fallidos) . '.';
        }

        return back()->with('status', $mensaje);
    }

    private function clasificar(array $evento, string $plataforma): string
    {
        $noches = abs(Carbon::parse($evento['inicio'])->diffInDays(Carbon::parse($evento['fin'])));

        if ($noches > self::NOCHES_MAXIMAS_RESERVA) {
            return 'bloqueo';
        }

        // Airbnb marca los bloqueos con "Not available"; Booking no distingue
        if ($plataforma === 'airbnb' && stripos($evento['resumen'] ?? '', 'not available') !== false) {
            return 'bloqueo';
        }

        return 'reserva';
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
                    'resumen' => $this->valor($bloque, 'SUMMARY'),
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