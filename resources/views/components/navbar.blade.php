<nav class="relative bg-slate-900 border-b border-slate-700 shadow-lg">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            <!-- Mobile button -->
            <div class="flex sm:hidden">
                <button type="button" command="--toggle" commandfor="mobile-menu"
                    class="inline-flex items-center justify-center rounded-md p-2
                    text-slate-300 hover:bg-slate-800 hover:text-white
                    focus:outline-2 focus:outline-offset-2 focus:outline-sky-500 transition">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-6 w-6">
                        <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>
            </div>

            <!-- Logo + links -->
            <div class="flex flex-1 items-center justify-between sm:justify-start">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <div>
                        <span class="text-white font-bold text-xl block">Biblioteca CRUD</span>
                        <!-- Breadcrumb dinámico -->
                        <div class="flex items-center gap-1 text-xs text-slate-400 mt-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                            </svg>
                            <span>Inicio</span>
                            @if(request()->routeIs('libros.crear'))
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-blue-400 font-medium">Crear Libro</span>
                            @elseif(request()->routeIs('libros.edit'))
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span>Libros</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-yellow-400 font-medium">Editar</span>
                            @elseif(request()->routeIs('libros.detalles'))
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span>Libros</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-green-400 font-medium">Detalles</span>
                            @elseif(request()->routeIs('libros.leer'))
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-blue-400 font-medium">Gestión de Libros</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="hidden sm:ml-8 sm:flex space-x-2">
                    <!-- Active -->
                    <a href="{{ route('libros.leer') }}" 
                        class="rounded-lg px-4 py-2 text-sm font-medium transition duration-200
                        {{ request()->routeIs('libros.leer') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                            </svg>
                            Libros
                        </span>
                    </a>

                    <!-- Normal -->
                    <a href="{{ route('libros.crear') }}" 
                        class="rounded-lg px-4 py-2 text-sm font-medium transition duration-200
                        {{ request()->routeIs('libros.crear') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Crear Libro
                        </span>
                    </a>
                </div>
            </div>

            <!-- Info adicional en el navbar (solo visible en desktop) -->
            <div class="hidden lg:flex items-center gap-3">
                @php
                    $totalLibros = \App\Models\libro::count();
                @endphp
                <div class="px-3 py-1.5 bg-slate-800 rounded-lg border border-slate-700">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M3 5a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2h-2.22l.123.489.804.804A1 1 0 0113 18H7a1 1 0 01-.707-1.707l.804-.804L7.22 15H5a2 2 0 01-2-2V5zm5.771 7H5V5h10v7H8.771z" clip-rule="evenodd" />
                        </svg>
                        <div class="text-xs">
                            <span class="text-slate-400 block leading-none">Total</span>
                            <span class="text-white font-bold leading-none">{{ $totalLibros }}</span>
                        </div>
                    </div>
                </div>
                
                @if(request()->has('search'))
                    <div class="px-3 py-1.5 bg-yellow-500 bg-opacity-20 rounded-lg border border-yellow-500 border-opacity-40">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-yellow-300 text-xs font-medium">Buscando...</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <el-disclosure id="mobile-menu" hidden class="sm:hidden bg-slate-900">
        <div class="space-y-1 px-2 pt-2 pb-3">
            <a href="{{ route('libros.leer') }}" 
                class="block rounded-md px-3 py-2 text-base font-medium transition
                {{ request()->routeIs('libros.leer') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Libros
            </a>
            <a href="{{ route('libros.crear') }}"
                class="block rounded-md px-3 py-2 text-base font-medium transition
                {{ request()->routeIs('libros.crear') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Crear Libro
            </a>
            
            <!-- Info en móvil -->
            <div class="px-3 py-2 mt-2 bg-slate-800 rounded-md">
                <div class="flex items-center justify-between">
                    <span class="text-slate-400 text-sm">Libros totales:</span>
                    <span class="text-white font-bold text-sm">{{ $totalLibros ?? 0 }}</span>
                </div>
            </div>
        </div>
    </el-disclosure>
</nav>
