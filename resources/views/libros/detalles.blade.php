@extends ('layouts.app')
@section('title', 'Detalles del Libro - Biblioteca')
@section('contenido')
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-4">
            <h2 class="text-xl font-bold text-slate-800">Detalles del Libro</h2>
            <p class="text-slate-600 text-sm mt-1">Información completa del libro seleccionado</p>
        </div>

        <!-- Card de detalles -->
        <div class="bg-white shadow-lg rounded-lg border border-slate-200 overflow-hidden">
            <!-- Header del card -->
            <div class="bg-gradient-to-r from-slate-700 to-slate-800 px-5 py-4">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white">{{ $libro->nombre }}</h3>
                        <p class="text-slate-300 text-xs mt-1">ID: #{{ $libro->id }}</p>
                    </div>
                    <div class="flex gap-2">
                        @if($libro->genero)
                            <span class="px-2.5 py-1 bg-blue-500 text-white text-xs font-semibold rounded-full">
                                {{ $libro->genero }}
                            </span>
                        @endif
                        @if($libro->stock !== null)
                            @if($libro->stock > 10)
                                <span class="px-2.5 py-1 bg-green-500 text-white text-xs font-semibold rounded-full">
                                    En Stock
                                </span>
                            @elseif($libro->stock > 0)
                                <span class="px-2.5 py-1 bg-yellow-500 text-white text-xs font-semibold rounded-full">
                                    Stock Bajo
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-red-500 text-white text-xs font-semibold rounded-full">
                                    Agotado
                                </span>
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            <!-- Contenido en Grid -->
            <div class="p-5">
                <!-- Grid de 2 columnas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <!-- Autor -->
                    <div class="border-b border-slate-200 pb-3">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                            Autor
                        </label>
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                            <p class="text-slate-800 text-sm font-medium">{{ $libro->autor }}</p>
                        </div>
                    </div>

                    <!-- ISBN -->
                    <div class="border-b border-slate-200 pb-3">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                            ISBN
                        </label>
                        <p class="text-slate-800 text-sm font-mono">{{ $libro->isbn ?? 'No disponible' }}</p>
                    </div>

                    <!-- Editorial -->
                    <div class="border-b border-slate-200 pb-3">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                            Editorial
                        </label>
                        <p class="text-slate-800 text-sm">{{ $libro->editorial ?? 'No disponible' }}</p>
                    </div>

                    <!-- Año de Publicación -->
                    <div class="border-b border-slate-200 pb-3">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                            Año de Publicación
                        </label>
                        <p class="text-slate-800 text-sm">{{ $libro->año_publicacion ?? 'No disponible' }}</p>
                    </div>

                    <!-- Número de Páginas -->
                    <div class="border-b border-slate-200 pb-3">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                            Número de Páginas
                        </label>
                        <p class="text-slate-800 text-sm">{{ $libro->num_paginas ? number_format($libro->num_paginas) : 'No disponible' }}</p>
                    </div>

                    <!-- Idioma -->
                    <div class="border-b border-slate-200 pb-3">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                            Idioma
                        </label>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 bg-slate-200 text-slate-700 text-xs font-semibold rounded">
                                {{ $libro->idioma ?? 'No disponible' }}
                            </span>
                        </div>
                    </div>

                    <!-- Precio -->
                    <div class="border-b border-slate-200 pb-3">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                            Precio
                        </label>
                        <p class="text-slate-800 text-base font-bold">
                            @if($libro->precio)
                                ${{ number_format($libro->precio, 2) }} USD
                            @else
                                No disponible
                            @endif
                        </p>
                    </div>

                    <!-- Stock -->
                    <div class="border-b border-slate-200 pb-3">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                            Stock Disponible
                        </label>
                        <p class="text-slate-800 text-sm font-semibold">
                            {{ $libro->stock ?? 0 }} {{ $libro->stock == 1 ? 'unidad' : 'unidades' }}
                        </p>
                    </div>
                </div>

                <!-- Descripción (ancho completo) -->
                <div class="border-b border-slate-200 pb-3 mb-4">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">
                        Descripción
                    </label>
                    <p class="text-slate-700 leading-relaxed text-sm">{{ $libro->descripcion }}</p>
                </div>

                <!-- Timestamps -->
                @if($libro->created_at || $libro->updated_at)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                        @if($libro->created_at)
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">
                                    Fecha de Registro
                                </label>
                                <p class="text-slate-600 text-xs">{{ $libro->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        @endif
                        @if($libro->updated_at)
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">
                                    Última Actualización
                                </label>
                                <p class="text-slate-600 text-xs">{{ $libro->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Botones de acción -->
            <div class="bg-slate-50 px-5 py-3 flex gap-2">
                <a href="{{ route('libros.edit', $libro->id) }}"
                    class="flex-1 bg-slate-700 text-white font-medium py-1.5 px-3 rounded-md text-xs text-center
                    hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-1
                    transition duration-200 shadow-sm">
                    <span class="flex items-center justify-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                        Editar
                    </span>
                </a>
                <a href="{{ route('libros.leer') }}"
                    class="flex-1 bg-slate-200 text-slate-700 font-medium py-1.5 px-3 rounded-md text-center text-xs
                    hover:bg-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-1
                    transition duration-200">
                    <span class="flex items-center justify-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Volver
                    </span>
                </a>
                <button type="button" onclick="openDeleteModal('{{ $libro->nombre }}', '{{ $libro->id }}')"
                    class="flex-1 bg-red-600 text-white font-medium py-1.5 px-3 rounded-md text-xs text-center
                    hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1
                    transition duration-200 shadow-sm">
                    <span class="flex items-center justify-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        Eliminar
                    </span>
                </button>
                <form action="{{ route('libros.delete', $libro->id) }}" method="POST" class="hidden" id="deleteForm">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>

        <!-- Info adicional -->
        <div class="mt-3 bg-slate-50 border-l-4 border-slate-400 p-2.5 rounded-r">
            <div class="flex items-center">
                <svg class="h-4 w-4 text-slate-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <p class="text-slate-600 text-xs"><span class="font-semibold text-slate-700">Solo lectura.</span> Usa "Editar" para modificar</p>
            </div>
        </div>

        <!-- Modal de confirmación de eliminación -->
        <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full transform transition-all">
                <!-- Header del modal -->
                <div class="bg-red-600 px-6 py-4 rounded-t-lg">
                    <div class="flex items-center gap-3">
                        <div class="bg-white bg-opacity-20 p-2 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white">Confirmar Eliminación</h3>
                    </div>
                </div>

                <!-- Body del modal -->
                <div class="p-6">
                    <p class="text-slate-700 mb-2">¿Estás seguro que deseas eliminar el libro?</p>
                    <div class="bg-slate-50 border-l-4 border-slate-400 p-3 rounded-r mb-4">
                        <p class="text-slate-800 font-semibold text-sm" id="bookNameModal"></p>
                    </div>
                    <p class="text-red-600 text-sm font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        Esta acción no se puede deshacer
                    </p>
                </div>

                <!-- Footer del modal -->
                <div class="bg-slate-50 px-6 py-4 rounded-b-lg flex gap-3">
                    <button type="button" onclick="closeDeleteModal()"
                        class="flex-1 bg-slate-200 text-slate-700 font-medium py-2 px-4 rounded-lg text-sm
                        hover:bg-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-400 transition duration-200">
                        Cancelar
                    </button>
                    <button type="button" onclick="confirmDelete()"
                        class="flex-1 bg-red-600 text-white font-medium py-2 px-4 rounded-lg text-sm
                        hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition duration-200">
                        Sí, Eliminar
                    </button>
                </div>
            </div>
        </div>

        <script>
            let currentBookId = null;

            function openDeleteModal(bookName, bookId) {
                currentBookId = bookId;
                document.getElementById('bookNameModal').textContent = bookName;
                document.getElementById('deleteModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeDeleteModal() {
                document.getElementById('deleteModal').classList.add('hidden');
                document.body.style.overflow = 'auto';
                currentBookId = null;
            }

            function confirmDelete() {
                if (currentBookId) {
                    document.getElementById('deleteForm').submit();
                }
            }

            // Cerrar modal con ESC
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeDeleteModal();
                }
            });

            // Cerrar modal al hacer clic fuera de él
            document.getElementById('deleteModal')?.addEventListener('click', function(event) {
                if (event.target === this) {
                    closeDeleteModal();
                }
            });
        </script>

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
    </div>
@endsection
