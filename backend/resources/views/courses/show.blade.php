@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto px-6 py-6">

    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">

        <div>

            <h1 class="text-3xl font-bold">

                {{ $course->title }}

            </h1>

            <p class="mt-1 text-gray-500">

                Course Detail

            </p>

        </div>

        <div class="flex gap-2">

            @can('update', $course)

                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="rounded-lg bg-indigo-600 px-5 py-2 text-white hover:bg-indigo-700">

                    Edit

                </a>

            @endcan

            <a
                href="{{ route('courses.index') }}"
                class="rounded-lg bg-gray-600 px-5 py-2 text-white hover:bg-gray-700">

                Back

            </a>

        </div>

    </div>

    <div class="rounded-lg bg-white shadow">

        {{-- Thumbnail --}}
        @if($course->thumbnail)

            <img
                src="{{ asset('storage/'.$course->thumbnail) }}"
                alt="{{ $course->title }}"
                class="h-80 w-full rounded-t-lg object-cover">

        @endif

        <div class="space-y-6 p-6">

            {{-- Description --}}
            <div>

                <h2 class="mb-2 text-lg font-semibold">

                    Description

                </h2>

                <p class="leading-7 text-gray-700">

                    {{ $course->description }}

                </p>

            </div>

            {{-- Information --}}
            <div class="grid grid-cols-2 gap-6">

                <div>

                    <h3 class="font-semibold">

                        Teacher

                    </h3>

                    <p>

                        {{ $course->teacher->name }}

                    </p>

                </div>

                <div>

                    <h3 class="font-semibold">

                        Level

                    </h3>

                    <p>

                        {{ ucfirst($course->level->value) }}

                    </p>

                </div>

                <div>

                    <h3 class="font-semibold">

                        Price

                    </h3>

                    <p>

                        Rp {{ number_format($course->price) }}

                    </p>

                </div>

                <div>

                    <h3 class="font-semibold">

                        Status

                    </h3>

                    @if($course->is_published)

                        <span class="rounded bg-green-100 px-2 py-1 text-green-700">

                            Published

                        </span>

                    @else

                        <span class="rounded bg-yellow-100 px-2 py-1 text-yellow-700">

                            Draft

                        </span>

                    @endif

                </div>

                <div>

                    <h3 class="font-semibold">

                        Created At

                    </h3>

                    <p>

                        {{ $course->created_at->format('d M Y H:i') }}

                    </p>

                </div>

                <div>

                    <h3 class="font-semibold">

                        Last Updated

                    </h3>

                    <p>

                        {{ $course->updated_at->format('d M Y H:i') }}

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection