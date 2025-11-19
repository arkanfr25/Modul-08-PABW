<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard Pengelolaan Berkas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Bagian Card Upload (Kode Sebelumnya) --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 lg:p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">
                    Unggah Berkas Baru
                </h3>

                <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    {{-- Input Field --}}
                    <div>
                        <label for="file" class="block text-base font-medium text-gray-700 mb-2">
                            Pilih Berkas (.pdf, .doc, .jpg, dll.)
                        </label>
                        <input 
                            type="file" 
                            name="file" 
                            id="file" 
                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                            required
                        >
                    </div>

                    {{-- Tombol Submit --}}
                    <div>
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                            <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            Mulai Proses Upload
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="mt-6">
                {{-- Bagian Pesan Sukses (Kode Tambahan) --}}
                @if(session('success'))
                    <div class="mt-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-lg" role="alert">
                        <p class="font-bold">Berhasil!</p>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif
            </div>

            {{-- Bagian Daftar File (Kode Tambahan) --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 lg:p-8 mt-6">
                
                {{-- Logic PHP untuk mengambil data --}}
                @php
                    $files = \App\Models\Upload::all();
                @endphp
                
                <h3 class="font-semibold text-xl text-gray-900 mb-4">Daftar File</h3>
                
                @if ($files->isEmpty())
                    <p class="text-gray-500">Belum ada berkas yang diunggah.</p>
                @else
                    <ul class="list-disc ml-6 mt-2 space-y-2">
                        @foreach($files as $file)
                            <li class="flex justify-between items-center pr-4">
                                
                                {{-- Nama File --}}
                                <span class="text-gray-700 mr-4">{{ $file->filename }}</span>
                                
                                {{-- Link Lihat --}}
                                <a href="{{ asset('storage/' . $file->filepath) }}" 
                                   class="text-indigo-600 hover:text-indigo-800 font-medium underline" 
                                   target="_blank">
                                    Lihat
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>