<x-layout>
    <div class="grid items-center justify-center h-full w-full">
        <div class="grid p-6 bg-white rounded border border-gray-400">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Регистрация</h2>
            
            <form action="{{ route('register') }}" method="POST" class="grid gap-y-4 ">
                @csrf
                <div class="grid grid-cols-2 gap-x-2 items-center">
                    <label for="name">Username</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="mt-1 block w-full px-3 py-2 border border-gray-400 rounded focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-x-2 items-center">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="mt-1 block w-full px-3 py-2 border border-gray-400 rounded focus:outline-none focus:ring-orange-400 focus:border-orange-400">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-x-2 items-center">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="mt-1 block w-full px-3 py-2 border border-gray-400 rounded focus:outline-none focus:ring-orange-400 focus:border-orange-400">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-x-2 items-center">
                    <label for="password_confirmation">Подтвердите пароль</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block w-full px-3 py-2 border border-gray-400 rounded focus:outline-none focus:ring-orange-400 focus:border-orange-400">
                </div>

                <button type="submit" class="py-2 bg-gray-900 text-gray-50 rounded hover:text-orange-400 cursor-pointer transition">
                    Register
                </button>
            </form>
            
            <p class="mt-4 text-center text-sm text-gray-600">
                <a href="{{ route('login') }}" class="text-orange-400 hover:font-medium transition">to Login</a>
            </p>
        </div>
    </div>

</x-layout>
