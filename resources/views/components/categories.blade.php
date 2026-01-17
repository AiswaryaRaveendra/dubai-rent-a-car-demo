<section class="max-w-7xl mx-auto mt-16 px-6">
    <h2 class="text-xl font-bold mb-6">Luxury Car Rental</h2>

    <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
        @foreach ([
            'Business & Prestige',
            'Convertible',
            'Limited Edition',
            'Luxury EV',
            'Luxury SUV',
            'Muscle & American'
        ] as $cat)
            <div class="bg-white p-4 rounded-xl shadow text-center">
                <img src="{{ asset('images/cars/ferrari.jpg') }}" class="h-20 mx-auto">

                <p class="mt-2 font-medium">{{ $cat }}</p>
            </div>
        @endforeach
    </div>
</section>
