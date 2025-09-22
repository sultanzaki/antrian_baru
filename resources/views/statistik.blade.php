<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Statistik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-4 lg:p-6 bg-white border-b border-gray-200">
                    @if(session('role') == 'admin')
                        @livewire('statistik')
                    @elseif(session('role') == 'super-admin')
                        @livewire('statistik')
                    @else
                        <p class="mt-6 text-gray-500 leading-relaxed">
                            Akun Anda tidak valid. Hubungi Admin.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
