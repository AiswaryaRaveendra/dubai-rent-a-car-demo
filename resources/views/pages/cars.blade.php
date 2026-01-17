@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Available Cars</h1>

    <div class="grid md:grid-cols-3 gap-6">
        @foreach($cars as $car)
            @include('components.car-card', ['car' => $car])
        @endforeach
    </div>
</div>
@endsection
