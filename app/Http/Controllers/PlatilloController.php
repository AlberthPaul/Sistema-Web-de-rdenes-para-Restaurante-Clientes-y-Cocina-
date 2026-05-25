<?php

namespace App\Http\Controllers;

use App\Models\Platillo;
use App\Models\Categoria;
use Illuminate\Http\Request;

class PlatilloController extends Controller
{
    public function index()
    {
        $platillos = Platillo::with('categoria')->get();

        return view('platillos.index', compact('platillos'));
    }

    public function create()
    {
        $categorias = Categoria::all();

        return view('platillos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        Platillo::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'disponible' => true,
            'categoria_id' => $request->categoria_id,
        ]);

        return redirect()->route('platillos.index');
    }

    public function show(string $id)
    {
        $platillo = Platillo::findOrFail($id);

        return view('platillos.show', compact('platillo'));
    }

    public function edit(string $id)
    {
        $platillo = Platillo::findOrFail($id);

        $categorias = Categoria::all();

        return view('platillos.edit', compact('platillo', 'categorias'));
    }

    public function update(Request $request, string $id)
    {
        $platillo = Platillo::findOrFail($id);

        $platillo->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'categoria_id' => $request->categoria_id,
        ]);

        return redirect()->route('platillos.index');
    }

    public function destroy(string $id)
    {
        $platillo = Platillo::findOrFail($id);

        $platillo->delete();

        return redirect()->route('platillos.index');
    }
}