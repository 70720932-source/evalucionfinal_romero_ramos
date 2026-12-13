<?php

namespace App\Http\Controllers;

use App\Models\Oferta;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** CRUD de ofertas de trabajo. */
class OfertaController extends Controller
{
    /** Listado público con búsqueda y filtros. */
    public function index(Request $request)
    {
        $ofertas = Oferta::where('estado', 'abierta')
            ->when($request->string('q')->toString(), fn ($c, $q) => $c->where(
                fn ($s) => $s->where('titulo', 'like', "%{$q}%")->orWhere('descripcion', 'like', "%{$q}%")
            ))
            ->when($request->string('categoria')->toString(), fn ($c, $v) => $c->where('categoria', $v))
            ->when($request->string('distrito')->toString(), fn ($c, $v) => $c->where('distrito', $v))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('ofertas.index', compact('ofertas'));
    }

    public function mias(Request $request)
    {
        $ofertas = $request->user()->ofertas()->withCount('postulaciones')->latest()->get();

        return view('ofertas.mias', compact('ofertas'));
    }

    public function show(Request $request, Oferta $oferta)
    {
        $usuario = $request->user();
        $esDueno = $usuario?->id === $oferta->user_id;
        // Los postulantes solo los ve el dueño de la oferta
        $postulantes = $esDueno ? $oferta->postulaciones()->with('trabajador')->latest()->get() : collect();
        $miPostulacion = $usuario ? $oferta->postulaciones()->where('user_id', $usuario->id)->first() : null;

        return view('ofertas.show', compact('oferta', 'esDueno', 'postulantes', 'miPostulacion'));
    }

    public function create()
    {
        return view('ofertas.form', ['oferta' => new Oferta]);
    }

    public function store(Request $request)
    {
        $oferta = $request->user()->ofertas()->create($this->validar($request));

        return redirect()->route('ofertas.show', $oferta)->with('ok', 'Oferta publicada.');
    }

    public function edit(Request $request, Oferta $oferta)
    {
        $this->soloDueno($request, $oferta);

        return view('ofertas.form', compact('oferta'));
    }

    public function update(Request $request, Oferta $oferta)
    {
        $this->soloDueno($request, $oferta);
        $oferta->update($this->validar($request));

        return redirect()->route('ofertas.show', $oferta)->with('ok', 'Oferta actualizada.');
    }

    public function destroy(Request $request, Oferta $oferta)
    {
        $this->soloDueno($request, $oferta);
        $oferta->delete();

        return redirect()->route('ofertas.mias')->with('ok', 'Oferta eliminada.');
    }

    private function soloDueno(Request $request, Oferta $oferta): void
    {
        abort_unless($oferta->user_id === $request->user()->id, 403);
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'titulo' => 'required|string|max:120',
            'descripcion' => 'required|string|max:2000',
            'categoria' => ['required', Rule::in(Oferta::CATEGORIAS)],
            'distrito' => ['required', Rule::in(Oferta::DISTRITOS)],
            'pago' => 'required|numeric|min:1|max:999999',
            'estado' => 'required|in:abierta,cerrada',
        ]);
    }
}
