@extends('layouts.main')
@section('title', 'Add Motor')

@section('content')
    <div class="p-12">
        <h1 class="font-bold text-4xl">Edit</h1>
        <form action="{{ route('motor.update', $motor->id) }}" method="POST" enctype="multipart/form-data" class="mt-6">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Motor Name</label>
                <input type="text" name="nama_motor" id="nama_motor" value={{$motor->nama_motor }} required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2">
            </div>
            <div class="mb-4">
                <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                <input type="number" name="harga_motor" id="harga_motor" value={{ $motor->harga_motor }} required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2">
            </div>
            <div class="mb-4">
                <label for="year" class="block text-sm font-medium text-gray-700">Year</label>
                <input type="number" name="tahun_motor" id="tahun_motor" value={{ $motor->tahun_motor }} required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2">
            </div>
            <div class="mb-4">
                <label for="mileage" class="block text-sm font-medium text-gray-700">Mileage (Km)</label>
                <input type="number" name="km_motor" id="km_motor" value={{ $motor->km_motor }} required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2">
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">Add Motor</button>
        </form>
    </div>
@endsection