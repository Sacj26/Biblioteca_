@extends ('layouts.app')
@section('title', 'Editar Libro - Biblioteca')
@section('contenido')
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-4">
            <h2 class="text-xl font-bold text-slate-800">Editar Libro</h2>
            <p class="text-slate-600 text-sm mt-1">Modifica la información del libro seleccionado</p>
        </div>

        <!-- Card del formulario -->
        <div class="bg-white shadow-lg rounded-lg p-6 border border-slate-200">
            <form action="{{ route('libros.update', $libro->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Grid de 2 columnas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    
                    <!-- Nombre del libro -->
                    <div class="md:col-span-2">
                        <label for="nombre" class="block mb-1.5 text-sm font-semibold text-slate-700">
                            Nombre del Libro
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $libro->nombre) }}"
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 text-sm 
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200
                            placeholder:text-slate-400 @error('nombre') border-red-500 @enderror"
                            placeholder="Ej: Cien años de soledad" required>
                        @error('nombre')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Autor -->
                    <div>
                        <label for="autor" class="block mb-1.5 text-sm font-semibold text-slate-700">
                            Autor
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="autor" name="autor" value="{{ old('autor', $libro->autor) }}"
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 text-sm 
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200
                            placeholder:text-slate-400 @error('autor') border-red-500 @enderror"
                            placeholder="Ej: Gabriel García Márquez" required>
                        @error('autor')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ISBN -->
                    <div>
                        <label for="isbn" class="block mb-1.5 text-sm font-semibold text-slate-700">
                            ISBN
                        </label>
                        <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $libro->isbn) }}" maxlength="13"
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 text-sm 
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200
                            placeholder:text-slate-400 @error('isbn') border-red-500 @enderror"
                            placeholder="9781234567890">
                        @error('isbn')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Editorial -->
                    <div>
                        <label for="editorial" class="block mb-1.5 text-sm font-semibold text-slate-700">
                            Editorial
                        </label>
                        <input type="text" id="editorial" name="editorial" value="{{ old('editorial', $libro->editorial) }}"
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 text-sm 
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200
                            placeholder:text-slate-400 @error('editorial') border-red-500 @enderror"
                            placeholder="Ej: Planeta">
                        @error('editorial')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Género -->
                    <div>
                        <label for="genero" class="block mb-1.5 text-sm font-semibold text-slate-700">
                            Género
                        </label>
                        <select id="genero" name="genero"
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 text-sm 
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200
                            @error('genero') border-red-500 @enderror">
                            <option value="">Selecciona un género</option>
                            <option value="Ficción" {{ old('genero', $libro->genero) == 'Ficción' ? 'selected' : '' }}>Ficción</option>
                            <option value="No Ficción" {{ old('genero', $libro->genero) == 'No Ficción' ? 'selected' : '' }}>No Ficción</option>
                            <option value="Ciencia Ficción" {{ old('genero', $libro->genero) == 'Ciencia Ficción' ? 'selected' : '' }}>Ciencia Ficción</option>
                            <option value="Fantasía" {{ old('genero', $libro->genero) == 'Fantasía' ? 'selected' : '' }}>Fantasía</option>
                            <option value="Misterio" {{ old('genero', $libro->genero) == 'Misterio' ? 'selected' : '' }}>Misterio</option>
                            <option value="Romance" {{ old('genero', $libro->genero) == 'Romance' ? 'selected' : '' }}>Romance</option>
                            <option value="Terror" {{ old('genero', $libro->genero) == 'Terror' ? 'selected' : '' }}>Terror</option>
                            <option value="Historia" {{ old('genero', $libro->genero) == 'Historia' ? 'selected' : '' }}>Historia</option>
                            <option value="Biografía" {{ old('genero', $libro->genero) == 'Biografía' ? 'selected' : '' }}>Biografía</option>
                            <option value="Autoayuda" {{ old('genero', $libro->genero) == 'Autoayuda' ? 'selected' : '' }}>Autoayuda</option>
                            <option value="Técnico" {{ old('genero', $libro->genero) == 'Técnico' ? 'selected' : '' }}>Técnico</option>
                            <option value="Educativo" {{ old('genero', $libro->genero) == 'Educativo' ? 'selected' : '' }}>Educativo</option>
                        </select>
                        @error('genero')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Año Publicación -->
                    <div>
                        <label for="año_publicacion" class="block mb-1.5 text-sm font-semibold text-slate-700">
                            Año de Publicación
                        </label>
                        <input type="number" id="año_publicacion" name="año_publicacion" value="{{ old('año_publicacion', $libro->año_publicacion) }}"
                            min="1800" max="2026"
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 text-sm 
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200
                            placeholder:text-slate-400 @error('año_publicacion') border-red-500 @enderror"
                            placeholder="2024">
                        @error('año_publicacion')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Número de Páginas -->
                    <div>
                        <label for="num_paginas" class="block mb-1.5 text-sm font-semibold text-slate-700">
                            Número de Páginas
                        </label>
                        <input type="number" id="num_paginas" name="num_paginas" value="{{ old('num_paginas', $libro->num_paginas) }}"
                            min="1"
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 text-sm 
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200
                            placeholder:text-slate-400 @error('num_paginas') border-red-500 @enderror"
                            placeholder="350">
                        @error('num_paginas')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Idioma -->
                    <div>
                        <label for="idioma" class="block mb-1.5 text-sm font-semibold text-slate-700">
                            Idioma
                        </label>
                        <select id="idioma" name="idioma"
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 text-sm 
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200
                            @error('idioma') border-red-500 @enderror">
                            <option value="Español" {{ old('idioma', $libro->idioma) == 'Español' ? 'selected' : '' }}>Español</option>
                            <option value="Inglés" {{ old('idioma', $libro->idioma) == 'Inglés' ? 'selected' : '' }}>Inglés</option>
                            <option value="Francés" {{ old('idioma', $libro->idioma) == 'Francés' ? 'selected' : '' }}>Francés</option>
                            <option value="Alemán" {{ old('idioma', $libro->idioma) == 'Alemán' ? 'selected' : '' }}>Alemán</option>
                            <option value="Italiano" {{ old('idioma', $libro->idioma) == 'Italiano' ? 'selected' : '' }}>Italiano</option>
                        </select>
                        @error('idioma')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Precio -->
                    <div>
                        <label for="precio" class="block mb-1.5 text-sm font-semibold text-slate-700">
                            Precio (USD)
                        </label>
                        <input type="number" id="precio" name="precio" value="{{ old('precio', $libro->precio) }}"
                            min="0" step="0.01"
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 text-sm 
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200
                            placeholder:text-slate-400 @error('precio') border-red-500 @enderror"
                            placeholder="25.99">
                        @error('precio')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stock -->
                    <div>
                        <label for="stock" class="block mb-1.5 text-sm font-semibold text-slate-700">
                            Stock Disponible
                        </label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', $libro->stock) }}"
                            min="0"
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 text-sm 
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200
                            placeholder:text-slate-400 @error('stock') border-red-500 @enderror"
                            placeholder="10">
                        @error('stock')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Descripción -->
                    <div class="md:col-span-2">
                        <label for="descripcion" class="block mb-1.5 text-sm font-semibold text-slate-700">
                            Descripción
                            <span class="text-red-500">*</span>
                        </label>
                        <textarea id="descripcion" name="descripcion" rows="3"
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 text-sm 
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 resize-none
                            placeholder:text-slate-400 @error('descripcion') border-red-500 @enderror"
                            placeholder="Escribe una breve descripción del libro..." required>{{ old('descripcion', $libro->descripcion) }}</textarea>
                        @error('descripcion')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Botones -->
                <div class="flex gap-2 mt-6">
                    <button type="submit"
                        class="flex-1 bg-slate-700 text-white font-medium py-2 px-4 rounded-lg text-sm
                        hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2
                        transition duration-200 shadow-sm">
                        <span class="flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                            </svg>
                            Actualizar
                        </span>
                    </button>
                    <a href="{{ route('libros.leer') }}"
                        class="flex-1 bg-slate-200 text-slate-700 font-medium py-2 px-4 rounded-lg text-center text-sm
                        hover:bg-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2
                        transition duration-200">
                        <span class="flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                            </svg>
                            Cancelar
                        </span>
                    </a>
                </div>
            </form>
        </div>

        <!-- Información del libro -->
        <div class="mt-3 bg-slate-50 border-l-4 border-slate-400 p-2.5 rounded-r">
            <div class="flex items-center">
                <svg class="h-4 w-4 text-slate-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <p class="text-slate-600 text-xs"><span class="font-semibold text-slate-700">Editando libro ID: {{ $libro->id }}.</span> Revisa los campos antes de guardar</p>
            </div>
        </div>

        <!-- Mensajes -->
        @if (session('success'))
            <div class="auto-dismiss mt-4 bg-green-50 border-l-4 border-green-500 p-3 rounded-r-lg shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-green-700 font-medium text-sm">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-green-500 hover:text-green-700">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="auto-dismiss mt-4 bg-red-50 border-l-4 border-red-500 p-3 rounded-r-lg shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-red-700 font-medium text-sm">{{ session('error') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-red-500 hover:text-red-700">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif
    </div>
@endsection
