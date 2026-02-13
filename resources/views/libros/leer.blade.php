@extends('layouts.app')
@section('title', 'Listado de Libros - Biblioteca')

@section('contenido')
    @if (session('success'))
        <div class="auto-dismiss bg-green-50 border-l-4 border-green-500 p-3 rounded-r-lg mb-4 shadow-sm">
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
        <div class="auto-dismiss bg-red-50 border-l-4 border-red-500 p-3 rounded-r-lg mb-4 shadow-sm">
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

    <div class="w-full flex justify-between items-center mb-3 mt-1 pl-3">
        <div>
            <h3 class="text-lg font-semibold text-slate-800">Librería</h3>
            <p class="text-slate-500 text-sm">{{ $libros->total() }} libros registrados</p>
        </div>
        <div class="flex gap-3 items-center">
            <a href="{{ route('libros.crear') }}" 
                class="bg-slate-700 text-white px-2.5 py-1.5 rounded-md hover:bg-slate-800 transition duration-200 flex items-center gap-1.5 shadow-sm text-xs font-medium whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Nuevo
            </a>
            @if($libros->total() > 0)
                <button onclick="openDeleteAllModal()" type="button"
                    class="bg-red-600 text-white px-2.5 py-1.5 rounded-md hover:bg-red-700 transition duration-200 flex items-center gap-1.5 shadow-sm text-xs font-medium whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    Eliminar Todo
                </button>
            @endif
            <form method="GET" action="{{ route('libros.leer') }}" class="w-full max-w-sm min-w-[200px]">
                <div class="relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        class="bg-white w-full pr-11 h-10 pl-3 py-2 placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded transition duration-200 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md"
                        placeholder="Buscar libros..." />
                    <button class="absolute h-8 w-8 right-1 top-1 my-auto px-2 flex items-center bg-white rounded hover:bg-slate-50" type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3"
                            stroke="currentColor" class="w-8 h-8 text-slate-600">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('libros.leer') }}" class="absolute right-10 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" title="Limpiar búsqueda">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div
        class="relative flex flex-col w-full h-full overflow-scroll text-gray-700 bg-white shadow-md rounded-lg bg-clip-border">
        <table class="w-full text-left table-auto min-w-max">
            <thead>
                <tr>
                    <th class="p-2 border-b border-slate-200 bg-slate-50 w-16">
                        <p class="text-sm font-normal leading-none text-slate-500">
                            ID
                        </p>
                    </th>
                    <th class="p-2 border-b border-slate-200 bg-slate-50">
                        <p class="block font-semibold text-sm text-slate-800">
                            Nombre
                        </p>
                    </th>
                    <th class="p-2 border-b border-slate-200 bg-slate-50">
                        <p class="block font-semibold text-sm text-slate-800">
                            Autor
                        </p>
                    </th>
                    <th class="p-2 border-b border-slate-200 bg-slate-50">
                        <p class="block font-semibold text-sm text-slate-800">
                            Género
                        </p>
                    </th>
                    <th class="p-2 border-b border-slate-200 bg-slate-50">
                        <p class="block font-semibold text-sm text-slate-800">
                            Editorial
                        </p>
                    </th>
                    <th class="p-2 border-b border-slate-200 bg-slate-50 w-20">
                        <p class="block font-semibold text-sm text-slate-800">
                            Año
                        </p>
                    </th>
                    <th class="p-2 border-b border-slate-200 bg-slate-50 w-24">
                        <p class="block font-semibold text-sm text-slate-800">
                            Precio
                        </p>
                    </th>
                    <th class="p-2 border-b border-slate-200 bg-slate-50 w-20">
                        <p class="block font-semibold text-sm text-slate-800">
                            Stock
                        </p>
                    </th>

                    <th class="p-2 border-b border-slate-200 bg-slate-50 w-32 text-right">
                        <p class="block font-semibold text-sm text-slate-800">
                            Acciones
                        </p>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($libros as $libro)
                    <tr class="hover:bg-slate-50 border-b border-slate-200">

                        <td class="p-2">
                            <p class="text-sm text-slate-500 font-medium">
                                {{ $libro->id }}
                            </p>
                        </td>

                        <td class="p-2">
                            <p class="text-sm text-slate-800 font-medium">
                                {{ Str::limit($libro->nombre, 40) }}
                            </p>
                        </td>

                        <td class="p-2">
                            <p class="text-sm text-slate-600">
                                {{ Str::limit($libro->autor, 25) }}
                            </p>
                        </td>

                        <td class="p-2">
                            @if($libro->genero)
                                <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-semibold rounded">
                                    {{ Str::limit($libro->genero, 15) }}
                                </span>
                            @else
                                <span class="text-slate-400 text-xs">-</span>
                            @endif
                        </td>

                        <td class="p-2">
                            <p class="text-sm text-slate-600">
                                {{ Str::limit($libro->editorial ?? '-', 20) }}
                            </p>
                        </td>

                        <td class="p-2">
                            <p class="text-sm text-slate-600">
                                {{ $libro->año_publicacion ?? '-' }}
                            </p>
                        </td>

                        <td class="p-2">
                            <p class="text-sm text-slate-700 font-semibold">
                                @if($libro->precio)
                                    ${{ number_format($libro->precio, 2) }}
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </p>
                        </td>

                        <td class="p-2">
                            @if($libro->stock !== null)
                                @if($libro->stock > 10)
                                    <span class="px-1.5 py-0.5 bg-green-100 text-green-700 text-xs font-semibold rounded">
                                        {{ $libro->stock }}
                                    </span>
                                @elseif($libro->stock > 0)
                                    <span class="px-1.5 py-0.5 bg-yellow-100 text-yellow-700 text-xs font-semibold rounded">
                                        {{ $libro->stock }}
                                    </span>
                                @else
                                    <span class="px-1.5 py-0.5 bg-red-100 text-red-700 text-xs font-semibold rounded">
                                        0
                                    </span>
                                @endif
                            @else
                                <span class="text-slate-400 text-xs">-</span>
                            @endif
                        </td>

                        <td class="p-2">
                            <div class="flex items-center justify-end gap-2">

                                <!-- Botón Detalles -->
                                <a href="{{ route('libros.detalles', $libro->id) }}" class="text-slate-500 hover:text-blue-600 transition"
                                    title="Ver detalles">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5
                                                                                                         c4.478 0 8.268 2.943 9.542 7
                                                                                                         -1.274 4.057-5.064 7-9.542 7
                                                                                                         -4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>

                                <!-- Botón Editar -->
                                <a href="{{ route('libros.edit', $libro->id) }}" class="text-slate-500 hover:text-yellow-500 transition" title="Editar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.1 2.1 0 113.651 2.142L8.828 17.314
                                                                                                         a4 4 0 01-1.414.943l-3.18 1.06
                                                                                                         1.06-3.18a4 4 0 01.943-1.414
                                                                                                         L16.862 3.487z" />
                                    </svg>
                                </a>

                                <form action="{{ route('libros.delete', $libro->id) }}" method="POST" id="deleteForm-{{ $libro->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <!-- Botón Eliminar -->
                                    <button type="button" onclick="openDeleteModal('{{ $libro->nombre }}', '{{ $libro->id }}')" 
                                        class="text-slate-500 hover:text-red-600 transition" title="Eliminar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862
                                                                                                         a2 2 0 01-1.995-1.858L5 7
                                                                                                         m5 4v6m4-6v6
                                                                                                         M9 7h6M10 7V5
                                                                                                         a1 1 0 011-1h2
                                                                                                         a1 1 0 011 1v2" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                <p class="text-sm font-medium">{{ request('search') ? 'No se encontraron resultados' : 'No hay libros registrados' }}</p>
                                @if(request('search'))
                                    <a href="{{ route('libros.leer') }}" class="text-xs text-slate-500 hover:text-slate-700 mt-1">Limpiar búsqueda</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

        @if($libros->hasPages())
            <div class="flex justify-between items-center px-4 py-3 border-t border-slate-200">
                <div class="text-sm text-slate-500">
                    Mostrando <b>{{ $libros->firstItem() }}-{{ $libros->lastItem() }}</b> de <b>{{ $libros->total() }}</b>
                </div>
                <div class="flex space-x-1">
                    @if ($libros->onFirstPage())
                        <span class="px-3 py-1 min-w-9 min-h-9 text-sm font-normal text-slate-300 bg-white border border-slate-200 rounded cursor-not-allowed">
                            Anterior
                        </span>
                    @else
                        <a href="{{ $libros->previousPageUrl() }}" class="px-3 py-1 min-w-9 min-h-9 text-sm font-normal text-slate-500 bg-white border border-slate-200 rounded hover:bg-slate-50 hover:border-slate-400 transition duration-200 ease">
                            Anterior
                        </a>
                    @endif

                    @foreach ($libros->getUrlRange(1, $libros->lastPage()) as $page => $url)
                        @if ($page == $libros->currentPage())
                            <span class="px-3 py-1 min-w-9 min-h-9 text-sm font-normal text-white bg-slate-800 border border-slate-800 rounded">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-1 min-w-9 min-h-9 text-sm font-normal text-slate-500 bg-white border border-slate-200 rounded hover:bg-slate-50 hover:border-slate-400 transition duration-200 ease">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    @if ($libros->hasMorePages())
                        <a href="{{ $libros->nextPageUrl() }}" class="px-3 py-1 min-w-9 min-h-9 text-sm font-normal text-slate-500 bg-white border border-slate-200 rounded hover:bg-slate-50 hover:border-slate-400 transition duration-200 ease">
                            Siguiente
                        </a>
                    @else
                        <span class="px-3 py-1 min-w-9 min-h-9 text-sm font-normal text-slate-300 bg-white border border-slate-200 rounded cursor-not-allowed">
                            Siguiente
                        </span>
                    @endif
                </div>
            </div>
        @endif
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

    <!-- Modal de confirmación de eliminación masiva -->
    <div id="deleteAllModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full transform transition-all">
            <!-- Header del modal -->
            <div class="bg-red-700 px-6 py-4 rounded-t-lg">
                <div class="flex items-center gap-3">
                    <div class="bg-white bg-opacity-20 p-2 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">⚠️ Eliminación Masiva</h3>
                </div>
            </div>

            <!-- Body del modal -->
            <div class="p-6">
                <p class="text-slate-700 font-semibold mb-3">¿Estás completamente seguro?</p>
                <div class="bg-red-50 border-l-4 border-red-600 p-4 rounded-r mb-4">
                    <p class="text-red-800 text-sm font-medium mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline mr-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        Se eliminarán <strong>{{ $libros->total() }} libros</strong>
                    </p>
                    <p class="text-red-700 text-xs">
                        Esta acción eliminará TODOS los registros de la base de datos de forma permanente
                    </p>
                </div>
                <p class="text-slate-600 text-sm">
                    Esta operación es <strong class="text-red-600">IRREVERSIBLE</strong> y no se puede deshacer.
                </p>
            </div>

            <!-- Footer del modal -->
            <div class="bg-slate-50 px-6 py-4 rounded-b-lg flex gap-3">
                <button type="button" onclick="closeDeleteAllModal()"
                    class="flex-1 bg-slate-200 text-slate-700 font-medium py-2 px-4 rounded-lg text-sm
                    hover:bg-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-400 transition duration-200">
                    Cancelar
                </button>
                <form id="deleteAllForm" action="{{ route('libros.deleteAll') }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full bg-red-700 text-white font-medium py-2 px-4 rounded-lg text-sm
                        hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-600 transition duration-200">
                        Sí, Eliminar Todo
                    </button>
                </form>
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
                document.getElementById('deleteForm-' + currentBookId).submit();
            }
        }

        function openDeleteAllModal() {
            document.getElementById('deleteAllModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteAllModal() {
            document.getElementById('deleteAllModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Cerrar modales con ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
                closeDeleteAllModal();
            }
        });

        // Cerrar modal al hacer clic fuera de él
        document.getElementById('deleteModal')?.addEventListener('click', function(event) {
            if (event.target === this) {
                closeDeleteModal();
            }
        });

        document.getElementById('deleteAllModal')?.addEventListener('click', function(event) {
            if (event.target === this) {
                closeDeleteAllModal();
            }
        });
    </script>
@endsection
