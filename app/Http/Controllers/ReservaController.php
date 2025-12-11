<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Cancha;
use App\Models\TipoDeCancha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $query = Reserva::with('cancha', 'user');

        if (Auth::user()->role === 'usuario') {
            $query->where('user_id', Auth::id());
        }

        if (Auth::user()->role !== 'usuario') {
            if ($request->filled('cancha_id')) {
                $query->where('cancha_id', $request->cancha_id);
            }
            if ($request->filled('hora_inicio')) {
                $query->where('hora_inicio', $request->hora_inicio);
            }
            if ($request->filled('fecha_desde')) {
                $query->whereDate('fecha', '>=', $request->fecha_desde);
            }
            if ($request->filled('fecha_hasta')) {
                $query->whereDate('fecha', '<=', $request->fecha_hasta);
            }
        }

        $reservas = $query->orderBy('fecha', 'desc')->get();
        $canchas = Cancha::all();

    return view('layouts.reservas.index', compact('reservas', 'canchas'));
    }

    public function pasoUno()
    {
        $tipos = TipoDeCancha::all();
    return view('layouts.reservas.create', [
            'step' => 1,
            'tipos' => $tipos
        ]);
    }

    public function pasoDos(Request $request)
    {
        $request->validate([
            'tipo_id' => 'required|exists:tipos_de_cancha,id',
            'fecha' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $hoy = now()->startOfDay();
                    $maniana = now()->addDay()->startOfDay();
                    $fecha = Carbon::parse($value)->startOfDay();
                    if (!$fecha->equalTo($hoy) && !$fecha->equalTo($maniana)) {
                        $fail('La fecha debe ser hoy o mañana.');
                    }
                },
            ],
        ]);

        $tipo = TipoDeCancha::findOrFail($request->tipo_id);
        $fecha = $request->fecha;

        $canchas = Cancha::where('estado', 'activa')->where('tipo_id', $tipo->id)->get();

        $horarios = collect();
        $inicio = Carbon::parse($tipo->hora_inicio);
        $fin = Carbon::parse($tipo->hora_fin);

        while ($inicio < $fin) {
            $horarios->push([
                'inicio' => $inicio->format('H:i'),
                'fin' => $inicio->copy()->addHour()->format('H:i'),
            ]);
            $inicio->addHour();
        }

    return view('layouts.reservas.create', [
            'step' => 2,
            'tipo' => $tipo,
            'fecha' => $fecha,
            'canchas' => $canchas,
            'horarios' => $horarios,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cancha_id' => 'required|exists:canchas,id',
            'fecha' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $hoy = now()->startOfDay();
                    $maniana = now()->addDay()->startOfDay();
                    $fecha = Carbon::parse($value)->startOfDay();
                    if (!$fecha->equalTo($hoy) && !$fecha->equalTo($maniana)) {
                        $fail('La fecha debe ser hoy o mañana.');
                    }
                },
            ],
            'hora_inicio' => 'required|date_format:H:i',
        ]);

        $hora_fin = Carbon::parse($request->hora_inicio)->addHour()->format('H:i');

        $solapada = Reserva::where('cancha_id', $request->cancha_id)
            ->where('fecha', $request->fecha)
            ->where(function ($query) use ($request, $hora_fin) {
                $query->whereBetween('hora_inicio', [$request->hora_inicio, $hora_fin])
                      ->orWhereBetween('hora_fin', [$request->hora_inicio, $hora_fin])
                      ->orWhere(function ($q) use ($request, $hora_fin) {
                          $q->where('hora_inicio', '<=', $request->hora_inicio)
                            ->where('hora_fin', '>=', $hora_fin);
                      });
            })
            ->exists();

        if ($solapada) {
            return back()->withErrors(['error' => 'Ya existe una reserva en ese horario para esta cancha.'])->withInput();
        }

        Reserva::create([
            'user_id' => Auth::id(),
            'cancha_id' => $request->cancha_id,
            'fecha' => $request->fecha,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $hora_fin,
        ]);

        return redirect()->route('reservas.index')->with('success', 'Reserva creada correctamente.');
    }

    public function edit(Reserva $reserva)
    {
        // Si es usuario, solo puede editar sus propias reservas
        if (Auth::user()->role === 'usuario' && Auth::id() !== $reserva->user_id) {
            abort(403, 'No autorizado para editar esta reserva.');
        }

        $canchas = Cancha::where('estado', 'activa')->get();
        return view('layouts.reservas.edit', compact('reserva', 'canchas'));
    }

    public function update(Request $request, Reserva $reserva)
    {
        // Si es usuario, solo puede actualizar sus propias reservas
        if (Auth::user()->role === 'usuario' && Auth::id() !== $reserva->user_id) {
            abort(403, 'No autorizado para actualizar esta reserva.');
        }

        $request->validate([
            'cancha_id' => 'required|exists:canchas,id',
            'fecha' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $hoy = now()->startOfDay();
                    $maniana = now()->addDay()->startOfDay();
                    $fecha = Carbon::parse($value)->startOfDay();
                    if (!$fecha->equalTo($hoy) && !$fecha->equalTo($maniana)) {
                        $fail('La fecha debe ser hoy o mañana.');
                    }
                },
            ],
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
        ]);

        $solapada = Reserva::where('cancha_id', $request->cancha_id)
            ->where('fecha', $request->fecha)
            ->where('id', '!=', $reserva->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('hora_inicio', [$request->hora_inicio, $request->hora_fin])
                      ->orWhereBetween('hora_fin', [$request->hora_inicio, $request->hora_fin])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('hora_inicio', '<=', $request->hora_inicio)
                            ->where('hora_fin', '>=', $request->hora_fin);
                      });
            })
            ->exists();

        if ($solapada) {
            return back()->withErrors(['error' => 'Conflicto: ya hay una reserva en ese horario para esta cancha.'])->withInput();
        }

        $reserva->update($request->all());

        return redirect()->route('reservas.index')->with('success', 'Reserva actualizada correctamente.');
    }

    public function destroy(Reserva $reserva)
    {
        // Si es usuario, solo puede eliminar sus propias reservas
        if (Auth::user()->role === 'usuario' && Auth::id() !== $reserva->user_id) {
            abort(403, 'No autorizado para eliminar esta reserva.');
        }

        $reserva->delete();
        return redirect()->route('reservas.index')->with('success', 'Reserva eliminada.');
    }
}

