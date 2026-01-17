@extends('layouts.app')

@section('content')

@include('components.hero')
@include('components.search')
@include('components.categories')

<section class="max-w-7xl mx-auto px-6 mt-16">
    <h2 class="text-2xl font-bold mb-6">Featured Cars</h2>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @foreach ([
            ['Ferrari F8','images/ferrari.jpg',1800],
            ['Lamborghini Huracan','images/lamborghini.jpg',2000],
            ['Porsche 911','images/porche.jpg',1500],
            ['Range Rover','images/rangerover.jpg',900],
            ['BMW M5','images/bmw.jpg',800],
            ['Mercedes G63','images/mercedes.jpg',1200],
            ['Skoda Octavia','images/skoda.jpg',1200],

        ] as [$name,$img,$price])

            @include('components.car-card',[
                'name'=>$name,
                'image'=>$img,
                'price'=>$price
               
            ])

        @endforeach
    </div>
</section>

<section class="py-12">
    <h2 class="text-2xl font-bold mb-6">Luxury Car Rentals</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-car-card
            name="Ferrari F8"
            type="Supercar"
            price="1800"
            image="images/cars/ferrari.jpg" />

        <x-car-card
            name="Lamborghini Huracan"
            type="Supercar"
            price="2000"
            image="images/cars/lamborghini.jpg" />

        <x-car-card
            name="BMW 7 Series"
            type="Luxury Sedan"
            price="900"
            image="images/cars/bmw.jpg" />
    </div>
</section>


@endsection
