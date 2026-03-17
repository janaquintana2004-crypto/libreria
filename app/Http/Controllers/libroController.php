<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;

class libroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Obtener todos los datps de la BD
        $libros = Libro::all();

        // Regresar vista y enviar los datos
        return view('libros.index', compact('libros'));
    }

    /**
     * Mostrar vista para el registro
     */
    public function create()
    {
        return view('libros.create');
    }

    /**
     * GUARDAR INFORMACIÓN EN LA BD
     */
    //Esquema para enviar datos a la BD
    public function store(Request $request)
    {
        Libro::create([
            'nombre' => $request -> nombre,
            'autor' => $request->autor,
            'editorial' => $request->editorial,            
            'precio' => $request->precio,
        ]);

        // Enviar al usuario al formulario cuando se han guardado los datos
        return redirect()->route('libros.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * CONSULTA POR ID
     */
    public function edit(Libro $libro)
    {
        // Retornar vista con la información del libro
        return view('libros.edit', compact('libro'));
    }

    /**
     * ACTUALIZAR LIBRO
     */
    public function update(Request $request, Libro $libro)
    {
        $request->validate([
            'nombre' => 'required',
            'autor' => 'required',
            'editorial' => 'required',
            'precio' => 'required|numeric',
        ]);

        //Indicar la actualización
        $libro->update($request->all());

        //Regresar al usuario a la consulta con un mensaje
        return redirect()->route('libros.index')
        ->with('success', 'Libro actualizado correctamente');
    }

    /**
     * ELIMINAR
     */
    public function destroy(Libro $libro)
    {
        $libro->delete();

        return redirect()->route('libros.index')
            ->with('success', 'Libro eliminado correctamente');
    }
}
