<x-layout>
<div class="mx-auto mt-16 mb-4 sm:my-30 w-[calc(100%-2rem)] sm:w-full max-w-3xl border-4 sm:border-5 border-black rounded-4xl p-4 sm:p-6">    <header class="text-white text-center text-3xl sm:text-4xl md:text-5xl mb-6 sm:mb-10">Edit Task</header>

    <form method="POST" action="{{ route('task.update', $task) }}" class="flex flex-col gap-6">
      @csrf
      @method('PUT')

      {{-- Title + Status --}}
      <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5 sm:gap-8">

        {{-- Title --}}
        <div class="flex items-end gap-3 flex-1 min-w-0">
          <label for="title" class="font-semibold shrink-0">Title</label>
          <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $task->title) }}"
            class="w-full min-w-0 border-b-2 border-black bg-transparent px-2 text-white focus:outline-none"
          >
        </div>

        {{-- Status --}}
        <div class="flex items-center gap-2 shrink-0">
          <div class="relative">
            <select
              name="status"
              id="status"
              class="appearance-none bg-transparent font-semibold text-black cursor-pointer pl-2 pr-7 py-1 focus:outline-none"
            >
              @php $currentStatus = old('status', $task->status->value); @endphp
              <option value="todo" class="text-black bg-white" @selected($currentStatus === 'todo')>Todo</option>
              <option value="in_progress" class="text-black" @selected($currentStatus === 'in_progress')>In Progress</option>
              <option value="done" class="text-black" @selected($currentStatus === 'done')>Done</option>
            </select>

            {{-- custom dropdown arrow --}}
            <svg class="pointer-events-none absolute right-1 top-1/2 -translate-y-1/2 h-4 w-4 text-black"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>
      </div>

      {{-- Description --}}
      <div class="flex flex-col gap-2">
        <label for="description" class="font-semibold">Description</label>
        <textarea
          id="description"
          name="description"
          rows="4"
          class="w-full resize-none rounded-xl border-2 border-black bg-transparent p-4 text-white focus:outline-none"
        >{{ old('description', $task->description) }}</textarea>
      </div>

      {{-- Submit --}}
      <div>
        <button type="submit" class="w-full sm:w-auto rounded-xl bg-black text-white py-2 px-6">Update</button>
      </div>
    </form>
  </div>
</x-layout>