@php $product = $product ?? null; @endphp

<div class="mb-4">
    <label class="block font-medium text-sm text-gray-700">Name</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block font-medium text-sm text-gray-700">Description</label>
    <textarea name="description" rows="3"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block font-medium text-sm text-gray-700">Price</label>
    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price ?? '') }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('price') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block font-medium text-sm text-gray-700">Quantity</label>
    <input type="number" name="quantity" value="{{ old('quantity', $product->quantity ?? '') }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('quantity') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>
