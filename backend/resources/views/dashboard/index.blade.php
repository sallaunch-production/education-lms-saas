@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Courses</h2>

            @can('create', App\Models\Course::class)
                <a href="{{ route('courses.create') }}" class="btn btn-primary">
                    Create Course
                </a>
            @endcan
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-striped">

            <thead>

                <tr>
                    <th>Title</th>
                    <th>Level</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($courses as $course)
                    <tr>

                        <td>{{ $course->title }}</td>

                        <td>
                            {{ ucfirst($course->level) }}
                        </td>

                        <td>

                            @if ($course->price == 0)
                                Free
                            @else
                                Rp {{ number_format($course->price) }}
                            @endif

                        </td>

                        <td>

                            @if ($course->is_published)
                                <span class="badge bg-success">
                                    Published
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    Draft
                                </span>
                            @endif

                        </td>

                        <td>

                            @can('update', $course)
                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                            @endcan

                            @can('delete', $course)
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this course?')">

                                        Delete

                                    </button>

                                </form>
                            @endcan

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center">
                            No Courses Found
                        </td>

                    </tr>
                @endforelse

            </tbody>

        </table>

        {{ $courses->links() }}

    </div>

@endsection
