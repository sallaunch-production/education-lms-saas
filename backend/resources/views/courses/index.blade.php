@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-6">

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">

        <h1 class="text-2xl font-bold">
            Course Management
        </h1>

        <a
            href="{{ route('courses.create') }}"
            class="rounded-lg bg-indigo-600 px-5 py-2 text-white hover:bg-indigo-700">

            + Create Course

        </a>

    </div>

    {{-- Search --}}
    <form
        action="{{ route('courses.index') }}"
        method="GET"
        class="mb-6">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search course..."
            class="w-full rounded-lg border px-4 py-2">

    </form>

    {{-- Table --}}
    <div class="overflow-hidden rounded-lg border bg-white">

        <table class="min-w-full">

            <thead class="bg-gray-100">

            <tr>

                <th class="px-5 py-3 text-left">Thumbnail</th>

                <th class="px-5 py-3 text-left">Title</th>

                <th class="px-5 py-3 text-left">Level</th>

                <th class="px-5 py-3 text-left">Price</th>

                <th class="px-5 py-3 text-left">Status</th>

                <th class="px-5 py-3 text-center">Action</th>

            </tr>

            </thead>

            <tbody>

            @forelse($courses as $course)

                <tr class="border-t">

                    <td class="px-5 py-3">

                        @if($course->thumbnail)

                            <img
                                src="{{ asset('storage/'.$course->thumbnail) }}"
                                class="h-14 w-20 rounded object-cover">

                        @else

                            -

                        @endif

                    </td>

                    <td class="px-5 py-3">

                        {{ $course->title }}

                    </td>

                    <td class="px-5 py-3">

                        {{ ucfirst($course->level->value) }}

                    </td>

                    <td class="px-5 py-3">

                        Rp {{ number_format($course->price) }}

                    </td>

                    <td class="px-5 py-3">

                        @if($course->is_published)

                            <span class="rounded bg-green-100 px-2 py-1 text-green-700">

                                Published

                            </span>

                        @else

                            <span class="rounded bg-yellow-100 px-2 py-1 text-yellow-700">

                                Draft

                            </span>

                        @endif

                    </td>

                    <td class="px-5 py-3 text-center">

                        <a
                            href="{{ route('courses.show',$course) }}"
                            class="text-sky-600">

                            View

                        </a>

                        |

                        <a
                            href="{{ route('courses.edit',$course) }}"
                            class="text-indigo-600">

                            Edit

                        </a>

                        |

                        <form
                            action="{{ route('courses.destroy',$course) }}"
                            method="POST"
                            class="inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Delete this course?')"
                                class="text-red-600">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="py-8 text-center">

                        No courses found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $courses->links() }}

    </div>

</div>

@endsection