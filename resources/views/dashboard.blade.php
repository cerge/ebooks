<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome card --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">
                        👋 ¡Hola, {{ Auth::user()->name }}!
                    </h3>
                    <p class="text-gray-600">
                        Bienvenido a tu panel privado. Desde aquí puedes acceder a tu ebook personalizado.
                    </p>
                </div>
            </div>

            {{-- Quick access cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                {{-- Mi Ebook --}}
                <a href="{{ route('ebook.index') }}"
                   class="block bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow duration-300 group">
                    <div class="p-6">
                        <div class="flex items-center gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl group-hover:bg-indigo-200 transition-colors">
                                📖
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800 group-hover:text-indigo-600 transition-colors">Mi Ebook</h4>
                                <p class="text-sm text-gray-500">Descarga tu PDF personalizado</p>
                            </div>
                        </div>
                    </div>
                </a>

                {{-- Mi Perfil --}}
                <a href="{{ route('profile.edit') }}"
                   class="block bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow duration-300 group">
                    <div class="p-6">
                        <div class="flex items-center gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-2xl group-hover:bg-emerald-200 transition-colors">
                                👤
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800 group-hover:text-emerald-600 transition-colors">Mi Perfil</h4>
                                <p class="text-sm text-gray-500">Edita tu información personal</p>
                            </div>
                        </div>
                    </div>
                </a>

                {{-- Info cuenta --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-2xl">
                                📧
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Mi Cuenta</h4>
                                <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
