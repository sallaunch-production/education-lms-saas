@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-6">

        <div class="mb-6">

            <h1 class="text-2xl font-bold">
                Edit Course
            </h1>

            <p class="text-gray-500">
                Update your course information.
            </p>

        </div>

        <div class="rounded-lg bg-white p-6 shadow">

            <form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @include('courses.form')

            </form>

        </div>

    </div>
@endsection
