<?php

namespace App\Http\Controllers;

use App\Models\libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class libro_controller extends Controller
{
    public function crear()
    {
        return view('libros.crear');
    }

    public function listar(Request $request)
    {
        try {
            $search = $request->get('search');
            
            $libros = libro::query()
                ->when($search, function($query, $search) {
                    return $query->where('nombre', 'like', "%{$search}%")
                                 ->orWhere('autor', 'like', "%{$search}%")
                                 ->orWhere('descripcion', 'like', "%{$search}%")
                                 ->orWhere('isbn', 'like', "%{$search}%")
                                 ->orWhere('editorial', 'like', "%{$search}%")
                                 ->orWhere('genero', 'like', "%{$search}%");
                })
                ->orderBy('id', 'desc')
                ->paginate(10)
                ->withQueryString();
            
            return view('libros.leer', compact('libros'));
        } catch (\Exception $e) {
            Log::error('Error al listar libros: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al cargar la lista de libros');
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255|min:2',
                'isbn' => 'nullable|string|max:13|unique:libro,isbn',
                'editorial' => 'nullable|string|max:100',
                'año_publicacion' => 'nullable|integer|min:1800|max:2026',
                'genero' => 'nullable|string|max:50',
                'num_paginas' => 'nullable|integer|min:1',
                'idioma' => 'nullable|string|max:20',
                'precio' => 'nullable|numeric|min:0|max:999999.99',
                'stock' => 'nullable|integer|min:0',
                'descripcion' => 'required|string|max:255|min:10',
                'autor' => 'required|string|max:255|min:2',
            ], [
                'nombre.required' => 'El nombre del libro es obligatorio',
                'nombre.min' => 'El nombre debe tener al menos 2 caracteres',
                'nombre.max' => 'El nombre no puede exceder 255 caracteres',
                'isbn.unique' => 'Este ISBN ya está registrado',
                'isbn.max' => 'El ISBN no puede exceder 13 caracteres',
                'año_publicacion.min' => 'El año debe ser mayor a 1800',
                'año_publicacion.max' => 'El año no puede ser mayor al actual',
                'num_paginas.min' => 'El número de páginas debe ser al menos 1',
                'precio.min' => 'El precio no puede ser negativo',
                'descripcion.required' => 'La descripción es obligatoria',
                'descripcion.min' => 'La descripción debe tener al menos 10 caracteres',
                'descripcion.max' => 'La descripción no puede exceder 255 caracteres',
                'autor.required' => 'El autor es obligatorio',
                'autor.min' => 'El autor debe tener al menos 2 caracteres',
                'autor.max' => 'El autor no puede exceder 255 caracteres',
            ]);

            libro::create($validated);
            return redirect()->route('libros.leer')->with('success', 'Libro creado exitosamente');
            
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error al crear libro: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al crear el libro. Intenta de nuevo')->withInput();
        }
    }

    public function show($id)
    {
        try {
            $libro = libro::findOrFail($id);
            return view('libros.detalles', compact('libro'));
        } catch (\Exception $e) {
            Log::error('Error al mostrar libro: ' . $e->getMessage());
            return redirect()->route('libros.leer')->with('error', 'Libro no encontrado');
        }
    }

    public function edit($id)
    {
        try {
            $libro = libro::findOrFail($id);
            return view('libros.actualizar', compact('libro'));
        } catch (\Exception $e) {
            Log::error('Error al editar libro: ' . $e->getMessage());
            return redirect()->route('libros.leer')->with('error', 'Libro no encontrado');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255|min:2',
                'isbn' => 'nullable|string|max:13|unique:libro,isbn,' . $id,
                'editorial' => 'nullable|string|max:100',
                'año_publicacion' => 'nullable|integer|min:1800|max:2026',
                'genero' => 'nullable|string|max:50',
                'num_paginas' => 'nullable|integer|min:1',
                'idioma' => 'nullable|string|max:20',
                'precio' => 'nullable|numeric|min:0|max:999999.99',
                'stock' => 'nullable|integer|min:0',
                'descripcion' => 'required|string|max:255|min:10',
                'autor' => 'required|string|max:255|min:2',
            ], [
                'nombre.required' => 'El nombre del libro es obligatorio',
                'nombre.min' => 'El nombre debe tener al menos 2 caracteres',
                'nombre.max' => 'El nombre no puede exceder 255 caracteres',
                'isbn.unique' => 'Este ISBN ya está registrado',
                'isbn.max' => 'El ISBN no puede exceder 13 caracteres',
                'año_publicacion.min' => 'El año debe ser mayor a 1800',
                'año_publicacion.max' => 'El año no puede ser mayor al actual',
                'num_paginas.min' => 'El número de páginas debe ser al menos 1',
                'precio.min' => 'El precio no puede ser negativo',
                'descripcion.required' => 'La descripción es obligatoria',
                'descripcion.min' => 'La descripción debe tener al menos 10 caracteres',
                'descripcion.max' => 'La descripción no puede exceder 255 caracteres',
                'autor.required' => 'El autor es obligatorio',
                'autor.min' => 'El autor debe tener al menos 2 caracteres',
                'autor.max' => 'El autor no puede exceder 255 caracteres',
            ]);

            $libro = libro::findOrFail($id);
            $libro->update($validated);
            
            return redirect()->route('libros.leer')->with('success', 'Libro actualizado exitosamente');
            
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error al actualizar libro: ' . $e->getMessage());
            return redirect()->route('libros.leer')->with('error', 'Error al actualizar el libro');
        }
    }

    public function destroy($id)
    {
        try {
            $libro = libro::findOrFail($id);
            $nombreLibro = $libro->nombre;
            $libro->delete();
            
            return redirect()->route('libros.leer')->with('success', "El libro '{$nombreLibro}' fue eliminado correctamente");
            
        } catch (\Exception $e) {
            Log::error('Error al eliminar libro: ' . $e->getMessage());
            return redirect()->route('libros.leer')->with('error', 'Error al eliminar el libro');
        }
    }

    public function destroyAll()
    {
        try {
            $count = libro::count();
            
            if ($count === 0) {
                return redirect()->route('libros.leer')->with('error', 'No hay libros para eliminar');
            }
            
            libro::truncate();
            
            return redirect()->route('libros.leer')->with('success', "Se eliminaron {$count} libros correctamente");
            
        } catch (\Exception $e) {
            Log::error('Error al eliminar todos los libros: ' . $e->getMessage());
            return redirect()->route('libros.leer')->with('error', 'Error al eliminar los libros');
        }
    }
}
