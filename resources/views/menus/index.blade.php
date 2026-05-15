<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Menu List') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <!-- Filters -->
                <div>

                </div>
                <div class="p-6 gap-2">
                    <table class="table-auto w-full">
                        <thead>
                            <tr class="py-4 text-gray-900 text-xl font-semibold border-b">
                                <td>ID</td>
                                <td>Item Name</td>
                                <td>Category</td>
                                <td>Price</td>
                                <td>Description</td>
                                <td>Availability</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($menus as $menu)
                            <tr class="py-4 mb-4 border-b">
                                <td>{{ $menu->id }}</td>
                                <td>{{ $menu->item_name }}</td>
                                <td>{{ $menu->category }}</td>
                                <td>{{ $menu->price }}</td>
                                <td>{{ $menu->description }}</td>
                                <td>{{ $menu->availability }}</td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ route('menus.edit', $menu) }}" class="px-2 bg-yellow-300 rounded-lg">Edit</a>       
                                        <form action="{{ route('menus.destroy', $menu) }}" 
                                            method="POST" 
                                            style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 bg-red-500 rounded-lg"
                                                    onclick="return confirm('Are you sure you want to delete this student?')" >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td>No data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <br>
                    <a href="{{ route('menus.export.csv') }}" class="py-2 px-2 bg-gray-300 rounded-lg">
                            Export CSV
                    </a>
                </div>
                                                
            </div>
        </div>
    </div>
</x-app-layout>
