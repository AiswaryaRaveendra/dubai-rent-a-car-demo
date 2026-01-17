
@props(['name','type','price','image'])

<div class="bg-white rounded-xl shadow overflow-hidden">
    <img src="{{ asset($image) }}" class="h-44 w-full object-cover">

    <div class="p-4">
        <h3 class="font-semibold text-lg">{{ $name }}</h3>
        <p class="text-gray-500 text-sm">{{ isset($type) ? $type : '' }}</p>

        <div class="flex justify-between items-center mt-3">
            <span class="text-red-600 font-bold">
                AED {{ $price }}/day
            </span>
            <a href="#" class="bg-red-600 text-white px-4 py-2 rounded-full text-sm">
                Book
            </a>
        </div>
    </div>
</div>
