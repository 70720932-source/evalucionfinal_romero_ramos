<?php

namespace App\Http\Controllers;

use App\Models\Oferta;
use App\Models\Postulacion;
use Illuminate\Http\Request;

/** CRUD de postulaciones. */
class PostulacionController extends Controller
{
    private const REGLAS = ['mensaje' => 'required|string|max:1000'];

    public function index(Request $request)
    {
        $postulaciones = $request->user()->postulaciones()->with('oferta.contratista')->latest()->get();

        return view('postulaciones.index', compact('postulaciones'));
    }

    public function store(Request $request, Oferta $oferta)
    {
        abort_unless($oferta->estado === 'abierta', 403, 'La oferta está cerrada.');
        $datos = $request->validate(self::REGLAS);

        $oferta->postulaciones()->firstOrCreate(['user_id' => $request->user()->id], $datos);

        return redirect()->route('postulaciones.index')->with('ok', 'Postulación enviada.');
    }

    public function edit(Request $request, Postulacion $postulacion)
    {
        $this->soloPropiaPendiente($request, $postulacion);

        return view('postulaciones.edit', compact('postulacion'));
    }

    public function update(Request $request, Postulacion $postulacion)
    {
        $this->soloPropiaPendiente($request, $postulacion);
        $postulacion->update($request->validate(self::REGLAS));

        return redirect()->route('postulaciones.index')->with('ok', 'Postulación actualizada.');
    }

    public function destroy(Request $request, Postulacion $postulacion)
    {
        abort_unless($postulacion->user_id === $request->user()->id, 403);
        $postulacion->delete();

        return back()->with('ok', 'Postulación retirada.');
    }

    /** El contratista acepta o rechaza a un postulante de su propia oferta. */
    public function estado(Request $request, Postulacion $postulacion)
    {
        abort_unless($postulacion->oferta->user_id === $request->user()->id, 403);
        $postulacion->update($request->validate(['estado' => 'required|in:aceptada,rechazada']));

        return back()->with('ok', 'Estado actualizado.');
    }

    private function soloPropiaPendiente(Request $request, Postulacion $postulacion): void
    {
        abort_unless($postulacion->user_id === $request->user()->id && $postulacion->estado === 'pendiente', 403);
    }
}
