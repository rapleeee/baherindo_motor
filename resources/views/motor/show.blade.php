@extends('layouts.main')
@section('title', 'Motor Details')

@section('content')
    <div class="p-12">
        <h1 class="font-bold text-4xl">{{ $motor->nama_motor }}</h1>
        <div class="mt-6">
            <img src="{{ asset('storage/' . $motor->gambar_motor) }}" alt="Motor Image" class="w-full h-64 object-cover rounded-lg">
        </div>
        <div class="mt-4">
            <h2 class="text-2xl font-semibold">Details</h2>
            <p class="mt-2 text-blue-800 text-3xl font-bold">Rp. {{ number_format($motor->harga_motor, 0, ',', '.') }}</p>
            <p>Tahun: {{ $motor->tahun_motor }}</p>
            <p>Kilometer: {{ $motor->km_motor }} Km</p>
        </div>
        <div class="mt-6">
            <a href="http://wa.me/6281234567890" target="_blank">
                <button class="w-full p-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition duration-300 items-center flex justify-center gap-2">
                    <i class="bi bi-whatsapp text-2xl text-white"></i>
                    Order via WhatsApp
                </button>
            </a>
        </div>
    </div>

@endsection