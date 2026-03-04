<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-welcome />
            </div>
        </div>
    </div>
   <div class="d-flex justify-content-end mb-3">
         <a href="/laporan/create" class="btn btn-primary">
        Buat Laporan</a>
    </div>
   
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('cerita.index') }}" class="btn btn-primary">Lihat Cerita</a>

    </div>

</x-app-layout>
