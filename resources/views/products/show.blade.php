<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Product Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p><strong>Name:</strong> {{ $product->name }}</p>
                <p><strong>Description:</strong> {{ $product->description }}</p>
                <p><strong>Price:</strong> {{ number_format($product->price, 2) }}</p>
                <p><strong>Quantity:</strong> {{ $product->quantity }}</p>

                <a href="{{ route('products.index') }}" class="inline-block mt-4 text-blue-600">Back to list</a>
            </div>
        </div>
    </div>
</x-app-layout>
