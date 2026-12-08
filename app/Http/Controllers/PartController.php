<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function index()
    {
        $repuestos = Part::with('categoria', 'marcas')->get();

        $motosCompatibles = $repuestos
            ->flatMap(fn (Part $repuesto) => $repuesto->marcas->pluck('nombre'))
            ->unique()
            ->sort()
            ->values();

        return view('repuesto.index', compact('repuestos', 'motosCompatibles'));
    }

    public function create()
    {
        $categorias = Category::orderBy('nombre')->get();

        return view('repuesto.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'precio' => 'nullable|numeric|min:0',
            'precio_compra' => 'nullable|numeric|min:0',
            'cantidad' => 'nullable|integer|min:0',
            'foto' => 'nullable|string|max:255',
            'categoria_id' => 'required|exists:categories,id',
        ]);

        Part::create($datos);

        return redirect()
            ->route('repuesto.index')
            ->with('success', 'Repuesto creado correctamente.');
    }

    public function show($id)
    {
        $repuesto = Part::with('categoria', 'marcas')->findOrFail($id);

        return view('repuesto.details', compact('repuesto'));
    }

    public function edit($id)
    {
        $repuesto = Part::findOrFail($id);
        $categorias = Category::orderBy('nombre')->get();

        return view('repuesto.edit', compact('repuesto', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'precio' => 'nullable|numeric|min:0',
            'precio_compra' => 'nullable|numeric|min:0',
            'cantidad' => 'nullable|integer|min:0',
            'foto' => 'nullable|string|max:255',
            'categoria_id' => 'required|exists:categories,id',
        ]);

        Part::findOrFail($id)->update($datos);

        return redirect()
            ->route('repuesto.index')
            ->with('success', 'Repuesto actualizado correctamente.');
    }

    public function eliminar($id)
    {
        $repuesto = Part::with('categoria')->findOrFail($id);

        return view('repuesto.eliminar', compact('repuesto'));
    }

    public function destroy($id)
    {
        Part::findOrFail($id)->delete();

        return redirect()
            ->route('repuesto.index')
            ->with('success', 'Repuesto eliminado correctamente.');
    }
}
