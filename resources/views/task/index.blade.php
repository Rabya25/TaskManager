<x-layout>
  {{-- Header --}}
  <div class="flex justify-between items-center gap-3 sm:gap-4 m-3 sm:m-10">
    <header class="text-white font-semibold text-lg sm:text-2xl md:text-3xl shrink-0">
      Task Manager
    </header>
    <form class="text-black text-base sm:text-xl md:text-2xl shrink-0" action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit">Logout</button>
    </form>
  </div>

  @if(session('success'))
    <div class="rounded-md bg-white font-semibold text-black text-center p-3 m-3 text-sm sm:text-base">
      {{ session('success') }}
    </div>
  @endif

  {{-- Active tasks --}}
  @forelse($data as $d)
    <div class="rounded-xl md:rounded-4xl bg-black text-white p-3 sm:p-5 md:p-6 my-3 sm:my-4 mx-3 sm:mx-10 md:mx-16">
      <div class="flex items-center gap-2 sm:gap-4 md:gap-5">
        {{-- Title --}}
        <div class="flex-1 min-w-0 break-words text-sm sm:text-base md:text-lg font-medium">
          {{ $d->title }}
        </div>

        {{-- Status + actions --}}
        <div class="flex items-center gap-2 sm:gap-4 md:gap-5 shrink-0 text-xs sm:text-sm md:text-base">
          <p class="
              @if($d->status->label() === 'In Progress')
                text-orange-500
              @elseif($d->status->label() === 'Done')
                text-[#10813d]
              @else
                text-yellow-500
              @endif
            ">
            {{ $d->status->label() }}
          </p>
          <a href="{{ route('task.edit', $d->id) }}">Edit</a>
          <form action="{{ route('task.destroy', $d->id) }}" method="POST">
            @method('DELETE')
            @csrf
            <button type="submit">Delete</button>
          </form>
        </div>
      </div>
      <div class="py-2 sm:py-4 md:py-5 text-xs sm:text-sm md:text-base text-gray-200">
        {{ $d->description }}
      </div>
    </div>
  @empty
    <div class="text-center p-12 sm:p-20 md:p-30 font-semibold text-base sm:text-lg md:text-xl text-orange-300">
      No task
    </div>
  @endforelse

  {{-- Create + Trash icons --}}
  <div class="relative mx-3 sm:mx-10 md:mx-16">
    <div class="flex justify-end gap-2">
      <form action="{{ route('task.create') }}">
        <button type="submit">
          <x-icon name="createtaskicon" class="w-12 h-14 sm:w-15 sm:h-17 md:w-17 md:h-19 cursor-pointer" />
        </button>
      </form>

      <button type="button" id="trash-toggle" class="cursor-pointer">
        <x-icon name="dustbinicon" class="w-14 h-14 sm:w-17 sm:h-17 md:w-20 md:h-20 -mt-1" />
      </button>
    </div>

    {{-- Trash panel --}}
    
    <div id="trash" class="absolute left-0 right-0 top-full mt-2 z-50 hidden
                max-h-80 sm:max-h-96 overflow-y-auto">
      @forelse ($trash as $t)
        <div class="sm:rounded-1xl rounded-2xl bg-[#85430857] text-[#ffffff87] p-3 sm:p-5 md:p-6 my-3 sm:my-4">
          <div class="flex items-center gap-2 sm:gap-4 md:gap-5">
            <div class="flex-1 min-w-0 break-words text-sm sm:text-base md:text-lg">
              {{ $t->title }}
            </div>
            <form action="{{ route('restore', $t->id) }}" method="POST" class="shrink-0">
              @csrf
              <button type="submit" class="hover:text-green-700 text-xs sm:text-sm md:text-base">
                Restore
              </button>
            </form>
          </div>
        
          <div class="py-2 sm:py-4 md:py-5 text-xs sm:text-sm md:text-base no-scrollbar" style="scrollbar-width: none; -ms-overflow-style: none;" >
            {{ $t->description }}
          </div>
        </div>
      @empty
        <div class="text-center p-12 sm:p-20 md:p-30 font-semibold text-base sm:text-lg md:text-xl text-orange-300">
          Nothing in deletes..
        </div>
      @endforelse
    </div>
  </div>

  <script>
    document.getElementById('trash-toggle').addEventListener('click', () => {
      document.getElementById('trash').classList.toggle('hidden');
    });
  </script>
</x-layout>