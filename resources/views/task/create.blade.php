<x-layout>
    <div
        class="mx-auto my-4 sm:my-20 w-[calc(100%-2rem)] sm:w-full max-w-3xl border-4 sm:border-5 border-black rounded-4xl p-4 sm:p-6">

        <header class="text-white text-center text-3xl sm:text-4xl md:text-5xl mb-6 sm:mb-10">New Task</header>
        <form method="POST" action="{{ route('task.store')}}">
            <div class="flex items-end gap-4 mb-5 flex-1 min-w-0">
                <label for="title" class="font-semibold shrink-0">Title</label>
                <input type="text" id="title" name="title" value=""
                    class=" min-w-0 border-b-2 border-black px-2 text-white focus:outline-none">
            </div>
            <div>
                <label for="description" class="font-semibold">Description</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full  mt-3 resize-none rounded-xl border-2 border-black bg-transparent p-4 text-white focus:outline-none"></textarea>
            </div>

            <button type="submit" class="w-full sm:w-auto rounded-xl bg-black text-white mt-4 py-2 px-6">Create</button>
            @csrf
        </form>
    </div>
</x-layout>