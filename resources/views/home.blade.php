<x-layout>
    <section class="container mx-auto py-8 h-full ">
        <h1 class="text-3xl font-bold text-center">Posts</h1>
        
        @auth
        @if(auth()->user()->is_admin)
        <div class="grid py-4 gap-y-2">
            <h3 class="text-xl font-bold text-center">Delete Post</h3>
            <form class="mx-auto grid gap-2 w-full lg:w-1/2 md:w-2/3" action="{{ route('admin.destroy.posts') }}" method="post">
                @method('DELETE')
                @csrf
                <select name="post" class="border p-2 rounded">
                    @if (count($posts) == 0)
                        <option selected disabled>Not Posts</option>
                    @else
                        <option selected disabled>Select Post</option>
                        @foreach ($posts as $post)
                            <option value="{{ $post->id }}">{{ $post->name }}</option>
                        @endforeach
                    @endif
                </select>         
                    @error('post')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                    @enderror           

                <button class="py-2 bg-gray-900 text-gray-50 rounded hover:text-orange-400 cursor-pointer transition">Delete</button>
            </form>
            <h3 class="text-xl font-bold text-center">Add Post</h1>
            <form class="mx-auto grid w-full lg:w-1/2 md:w-2/3 gap-2" action="{{ route('admin.store.posts') }}" method="post">
                @csrf
                <div class="grid relative gap-2">                    
                    <select name="category_id" class="border p-2 rounded">
                    @if (count($categories) == 0)
                        <option selected disabled>Not Categories</option>
                    @else
                        <option selected disabled>Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    @endif
                    </select>                    
                    @error('category_id')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                    @enderror
                    <input type="text" name="name" class="border p-2 rounded" placeholder="Post name">
                    @error('name')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                    @enderror                    

                        <input type="text" name="description" class="border p-2 rounded" placeholder="Post description">
                    @error('description')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                    @enderror
                        <textarea type="text" name="content" class="border p-2 rounded" placeholder="Post content"></textarea>
                    @error('content')
                        <span class="text-sm text-red-400">{{ $message }}</span>
                    @enderror


                    
                </div>
                
                <button class="py-2 bg-gray-900 text-gray-50 rounded hover:text-orange-400 cursor-pointer transition">Add Post</button>
            </form>
        </div>
        @endif
        @endauth
        @if(count($posts) == 0)
            <div class="w-full h-full flex justify-center items-center">
                <span class="text-gray-300 text-xl font-bold">Post not found</span>
            </div>
        @else

            <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4">
                @foreach ($posts as $post)
                    <article class="grid gap-y-2 border border-gray-400 bg-gray-100 p-4 hover:scale-[1.02] transition rounded">

                        <img src="{{$post->image}}" alt="...">
                        <h2 class="text-2xl font-bold">{{ $post->name }}</h2>
                        <p class="text-sm">{{ $post->description }}</p>
                        <p class="text-sm text-gray-400"><span class="font-bold">Author:</span> {{ $post->user->name }}</p>
                        <p class="text-sm text-gray-400"><span class="font-bold">Category:</span> {{ $post->category->name }}</p>
                        <ul class="flex items-center justify-between">
                            <li class="text-gray-400">
                                <span class="font-bold">Created at:</span> {{ $post->created_at->format('d.m.Y') }}
                            </li>
                            <li class="text-end">
                                <a href="" class="text-blue-500 font-medium">Read more ...</a>
                            </li>
                        </ul>
                    </article>
                    
                @endforeach
            </div>
        @endif    
        {{ $posts->links() }}
    </section>
</x-layout>