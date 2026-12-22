@csrf

<div class="space-y-6">

    {{-- Course Title --}}
    <div>

        <label for="title" class="mb-2 block text-sm font-medium">

            Course Title

        </label>

        <input id="title" type="text" name="title" value="{{ old('title', $course->title ?? '') }}"
            class="w-full rounded-lg border px-4 py-2 @error('title') border-red-500 @enderror">

        @error('title')
            <p class="mt-1 text-sm text-red-500">
                {{ $message }}
            </p>
        @enderror

    </div>

    {{-- Description --}}
    <div>

        <label for="description" class="mb-2 block text-sm font-medium">

            Description

        </label>

        <textarea id="description" name="description" rows="5"
            class="w-full rounded-lg border px-4 py-2 @error('description') border-red-500 @enderror">{{ old('description', $course->description ?? '') }}</textarea>

        @error('description')
            <p class="mt-1 text-sm text-red-500">

                {{ $message }}

            </p>
        @enderror

    </div>

    {{-- Thumbnail --}}
    <div>

        <label class="mb-2 block text-sm font-medium">

            Thumbnail

        </label>

        @isset($course)

            @if ($course->thumbnail)
                <img src="{{ asset('storage/' . $course->thumbnail) }}" class="mb-3 h-32 rounded-lg border object-cover">
            @endif

        @endisset

        <input type="file" name="thumbnail" class="w-full rounded-lg border px-4 py-2">

        @error('thumbnail')
            <p class="mt-1 text-sm text-red-500">

                {{ $message }}

            </p>
        @enderror

    </div>

    {{-- Level --}}
    <div>

        <label class="mb-2 block text-sm font-medium">

            Level

        </label>

        <select name="level" class="w-full rounded-lg border px-4 py-2">

            @foreach (\App\Enums\CourseLevel::cases() as $level)
                <option value="{{ $level->value }}" @selected(old('level', $course->level->value ?? '') == $level->value)>

                    {{ ucfirst($level->value) }}

                </option>
            @endforeach

        </select>

    </div>

    {{-- Price --}}
    <div>

        <label class="mb-2 block text-sm font-medium">

            Price

        </label>

        <input type="number" name="price" value="{{ old('price', $course->price ?? 0) }}"
            class="w-full rounded-lg border px-4 py-2">

    </div>

    {{-- Publish --}}
    <div class="flex items-center gap-3">

        <input id="publish" type="checkbox" name="is_published" value="1" @checked(old('is_published', $course->is_published ?? false))>

        <label for="publish">

            Publish this course

        </label>

    </div>

    {{-- Submit --}}
    <div>

        <button class="rounded-lg bg-indigo-600 px-6 py-3 text-white hover:bg-indigo-700">

            Save Course

        </button>

    </div>

</div>
