@extends('layouts.main')

@section('title', 'Welcome to Baherindo Motor')

@section('content')
    <div class="p-12">
        <h1 class="font-bold text-4xl">Baherindo Motor</h1>
        <p class="mb-4 text-neutral-400">Jual beli motor second berkualitas di Bekasi</p>
        <div class="justify-between gap-4 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5">
                @foreach ($motor as $m)
                <div class="max-w-sm bg-white shadow-md rounded-lg overflow-hidden">
                        <a href="{{ route('motor.show', $m->id) }}" class="cursor-pointer">

                        <img src="{{ asset('storage/'. $m->gambar_motor) }}" alt="gambar motor" class="w-64 h-40 object-cover">                    <div class="p-2">
                        <h1 class="font-bold text-xl text-blue-900">
                            Rp {{ number_format($m['harga_motor'], 0, ',', '.') }}
                        </h1>
                        <h2 class="text-xl mt-4">{{ $m['nama_motor'] }}</h2>
                        <div class="flex gap-2 text-neutral-400 mt-2">
                            <p class="text-sm">{{ $m['tahun_motor'] }}</p>
                            <p class="text-sm">{{ $m['km_motor'] }} Km</p>
                        </div>
                    </a>
                    </div>
                    <div
                        class=" bg-blue-900 px-4 flex items-center justify-between py-2 rounded-b-lg hover:bg-blue-800 transition duration-300">
                        <i class="bi bi-whatsapp text-xl text-white"></i>
                        <a href="#" class="text-white text-sm ">Mau nego? WA aja gazi</a>
                        <i class="bi bi-arrow-right text-xl text-white"></i>
                    </div>
                </div>
                @endforeach
            </div>
    </div>
@endsection