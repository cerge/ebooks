<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mi Ebook') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Card principal del ebook --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl">

                {{-- Header con gradiente --}}
                <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-800 px-8 py-12 sm:px-12">
                    {{-- Patrón decorativo --}}
                    <div class="absolute inset-0 opacity-10">
                        <svg class="w-full h-full" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/>
                                </pattern>
                            </defs>
                            <rect width="400" height="400" fill="url(#grid)" />
                        </svg>
                    </div>

                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                📖 Ebook Digital
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-400/20 text-emerald-100 backdrop-blur-sm">
                                ✓ Acceso activo
                            </span>
                        </div>

                        <h1 class="text-3xl sm:text-4xl font-bold text-white mb-3 leading-tight">
                            {{ $ebook['title'] }}
                        </h1>

                        <p class="text-indigo-100 text-lg leading-relaxed max-w-2xl">
                            {{ $ebook['description'] }}
                        </p>
                    </div>
                </div>

                {{-- Contenido --}}
                <div class="px-8 py-8 sm:px-12">

                    {{-- Detalles del ebook --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 mb-8">
                        <div class="text-center p-4 bg-gray-50 rounded-xl">
                            <div class="text-2xl mb-1">✍️</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider font-medium">Autor</div>
                            <div class="text-sm font-semibold text-gray-800 mt-1">{{ $ebook['author'] }}</div>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-xl">
                            <div class="text-2xl mb-1">📄</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider font-medium">Páginas</div>
                            <div class="text-sm font-semibold text-gray-800 mt-1">{{ $ebook['pages'] }}</div>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-xl">
                            <div class="text-2xl mb-1">🔖</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider font-medium">Versión</div>
                            <div class="text-sm font-semibold text-gray-800 mt-1">v{{ $ebook['version'] }}</div>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-xl">
                            <div class="text-2xl mb-1">📅</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider font-medium">Actualizado</div>
                            <div class="text-sm font-semibold text-gray-800 mt-1">{{ \Carbon\Carbon::parse($ebook['updated_at'])->format('d M Y') }}</div>
                        </div>
                    </div>

                    {{-- Aviso de personalización --}}
                    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-5 mb-8">
                        <div class="flex items-start gap-3">
                            <div class="text-xl flex-shrink-0 mt-0.5">🔐</div>
                            <div>
                                <h3 class="text-sm font-semibold text-indigo-900 mb-1">Ebook personalizado</h3>
                                <p class="text-sm text-indigo-700 leading-relaxed">
                                    Tu PDF se genera al momento de la descarga con una marca de agua personalizada
                                    vinculada a tu email <strong class="text-indigo-900">{{ $user->email }}</strong>.
                                    Este documento es para tu uso personal e intransferible.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Botón de descarga --}}
                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <a href="{{ route('ebook.download') }}"
                           id="btn-download-ebook"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Descargar Mi Ebook (PDF)
                        </a>

                        <p class="text-xs text-gray-400">
                            El PDF se abrirá en una nueva pestaña. Usa Ctrl+S para guardar.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tabla de contenidos --}}
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-2xl">
                <div class="px-8 py-6 sm:px-12">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <span>📑</span> Contenido del Ebook
                    </h2>
                    <div class="space-y-3">
                        @foreach (['Introducción al Marketing Digital', 'SEO — Posicionamiento en Buscadores', 'Email Marketing', 'Redes Sociales', 'Publicidad Digital (SEM/PPC)'] as $index => $chapter)
                            <div class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                                <span class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-indigo-100 text-indigo-700 rounded-lg text-sm font-bold">
                                    {{ $index + 1 }}
                                </span>
                                <span class="text-sm text-gray-700 font-medium">{{ $chapter }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
