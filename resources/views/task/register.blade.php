<x-layout>
    <div class="flex flex-1 self-stretch w-full min-h-dvh items-center justify-center px-4 py-8">
        <div class="w-full max-w-md mx-auto border-4 sm:border-5 border-black rounded-4xl p-4 sm:p-6">
            <header class="text-white text-center text-3xl sm:text-4xl md:text-5xl mt-3 sm:mt-5 mb-6 sm:mb-10">Sign up</header>

            @if ($errors->any())
                <p class="text-red-600 p-2 text-center">{{ $errors->first() }}</p>
            @endif

            <form class="p-1 sm:m-2" method="POST" action="{{ route('register') }}">
                @csrf

                <div class="flex items-end gap-3 sm:gap-4 mb-5">
                    <label for="name" class="font-semibold shrink-0">Name</label>
                    <input class="flex-1 min-w-0 border-b-2 border-black px-2 text-white focus:outline-none focus:border-white"
                        id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="flex items-end gap-3 sm:gap-4 mb-5">
                    <label for="email" class="font-semibold shrink-0">Email</label>
                    <input class="flex-1 min-w-0 border-b-2 border-black px-2 text-white focus:outline-none focus:border-white"
                        id="email" type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="flex items-end gap-3 sm:gap-4 mb-5">
                    <label for="password" class="font-semibold shrink-0">Password</label>
                    <input class="flex-1 min-w-0 border-b-2 border-black px-2 text-white focus:outline-none focus:border-white"
                        id="password" type="password" name="password" required>
                </div>

                <div class="flex ">
                    <button type="submit"
                        class="mt-6 sm:mt-10 w-full sm:w-auto rounded-xl bg-black text-white py-2 px-6 cursor-pointer">Sign up</button>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-2 mt-8">
                    <p class="text-white text-center">Already have <br> account?</p>
                    <x-icon name="arrow" class="w-14 h-14 sm:w-17 sm:h-17 md:w-20 md:h-20" />
                    <a href="{{ route('login') }}" class="rounded-xl bg-black text-white py-3 px-6">Login</a>
                </div>
            </form>
        </div>
    </div>
</x-layout>