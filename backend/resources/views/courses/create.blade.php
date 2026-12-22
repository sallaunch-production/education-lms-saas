<div>
    <!-- Breathing in, I calm body and mind. Breathing out, I smile. - Thich Nhat Hanh -->
</div>
@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-6">

    <div class="mb-6">

        <h1 class="text-2xl font-bold">
            Create Course
        </h1>

        <p class="text-gray-500">
            Create a new course for your students.
        </p>

    </div>

    <div class="rounded-lg bg-white p-6 shadow">

        <form
            action="{{ route('courses.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @include('courses.form')

        </form>

    </div>

</div>

@endsection