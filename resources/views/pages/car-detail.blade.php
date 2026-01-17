@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-12 grid md:grid-cols-2 gap-10">

    <img src="{{ $car['image'] }}"
         alt="{{ $car['name'] }}"
         class="rounded-lg shadow">

    <div>
        <h1 class="text-3xl font-bold mb-2">{{ $car['name'] }}</h1>

        <p class="text-yellow-600 text-2xl font-semibold mb-4">
            AED {{ $car['price'] }} / day
        </p>

        <ul class="mb-6 space-y-2 text-gray-700">
            <li>🚗 Seats: {{ $car['seats'] }}</li>
            <li>⛽ Fuel: {{ $car['fuel'] }}</li>
            <li>⚙️ Transmission: {{ $car['transmission'] }}</li>
        </ul>

        <a href="https://wa.me/971XXXXXXXXX"
           class="inline-block bg-green-500 text-white px-8 py-3 rounded font-semibold">
            Book on WhatsApp
        </a>
    </div>
</div>
@endsection
