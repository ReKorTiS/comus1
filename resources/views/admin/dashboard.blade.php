<x-layout>
    <section class="container mx-auto py-8">
        <h2 class="text-3xl font-bold text-center">Categories</h2>
        <div class="grid py-4 gap-y-2">
            <h3 class="text-xl font-bold text-center">Delete Category</h3>
            <form class="mx-auto grid w-full lg:w-1/2 md:w-2/3 gap-2" action="{{ route('admin.destroy.categories') }}" method="post">
                @method('DELETE')
                @csrf
                <select name="category" class="border p-2 rounded">
                    @if (count($categories) == 0)
                        <option selected disabled>Not Category</option>
                    @else
                        <option selected disabled>Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    @endif
                </select>
                    @error('category')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                    @enderror
                <button class="py-2 bg-gray-900 text-gray-50 rounded hover:text-orange-400 cursor-pointer transition">Delete</button>
            </form>
            <h3 class="text-xl font-bold text-center">Add Category</h3>
            <form class="mx-auto grid gap-2 w-full lg:w-1/2 md:w-2/3" action="{{ route('admin.store.categories') }}" method="post">
                @csrf
                <div class="grid relative gap-2">
                    <input type="text" name="name" class="border p-2 rounded" placeholder="Insert new category">
                    @error('name')
                        <span class="text-sm text-red-400 ">{{ $message }}</span>
                    @enderror
                    
                </div>
                
                <button class="py-2 bg-gray-900 text-gray-50 rounded hover:text-orange-400 cursor-pointer transition">Add Category</button>
            </form>
        </div>
        
        
    </section>
    
        
    
</x-layout>