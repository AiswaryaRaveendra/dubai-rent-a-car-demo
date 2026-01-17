<section class="py-12 bg-gray-100">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Luxury car rental</h2>
            <a href="#" class="text-red-600 font-semibold">
                View all →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

            <x-car-card
                name="Ferrari F8 Tributo"
                type="Supercar"
                price="1800"
                image="images/cars/ferrari.jpg" />

            <x-car-card
                name="Lamborghini Huracan"
                type="Supercar"
                price="2000"
                image="images/cars/lamborghini.jpg" />

            <x-car-card
                name="Porsche 911"
                type="Sports"
                price="1500"
                image="images/cars/porsche.jpg" />

            <x-car-card
                name="Range Rover Vogue"
                type="Luxury SUV"
                price="1200"
                image="images/cars/rangerover.jpg" />

        </div>
    </div>
</section>
