<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Add to Menu') }}
            </h2>
        </div>
        
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                
                    <div class="p-6">
                        <h3>Menu Information</h3>
                    </div>
                    <hr>
                    <div class="p-6">
                        <form action="{{ route('menus.update', $menu) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div>
                                <label>Item Name</label><br>
                                <input type="text" name="item_name" class="rounded" value="{{ $menu->item_name }}" required>
                            </div>
                            <div>
                                <label>Category</label> <br>
                                <select name="category" class="rounded" required>
                                    <option value="Hot Brew" {{ old('category', $menu->category) == 'Hot Brew' ? 'selected' : '' }}>Hot Brew</option>
                                    <option value="Cold Drinks" {{ old('category', $menu->category) == 'Cold Drinks' ? 'selected' : '' }}>Cold Drinks</option>
                                    <option value="Milkshake" {{ old('category', $menu->Milkshake) == 'Milkshake' ? 'selected' : '' }}>Milkshake</option>
                                    <option value="Sweets" {{ old('category', $menu->category) == 'Sweets' ? 'selected' : '' }}>Sweets</option>
                                </select>
                            </div>
                            <div>
                                <label>Price</label><br>
                                <input type="number" name="price" value="{{ $menu->price }}" class="rounded" required>
                            </div>
                            <div>
                                <label>Description</label><br>
                                <input type="text" name="description" value="{{ $menu->description }}" class="w-full rounded" required>
                            </div>
                            <div>
                                <label>Availability</label><br>
                                <select name="availability" required class="rounded">
                                    <option value="Available" {{ old('availability', $menu->availability) == 'Available' ? 'selected' : '' }}>Available</option>
                                    <option value="Out of Stock" {{ old('availability', $menu->availability) == 'Out of Stock' ? 'selected' : '' }}>Out of Stock</option>
                                </select>
                            </div>
                            <div class="py-6">
                                <button type="reset" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-500">Reset</button>
                                <button type="submit" class="bg-blue-500 px-4 py-2 rounded hover:bg-blue-600">Submit</button>
                            </div>
                        </form>
                    </div>
            </div>
        </div>
    </div>
</x-app-layout>
