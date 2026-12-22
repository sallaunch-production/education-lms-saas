@extends('layouts.app')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Dashboard
</h2>

<div class="grid grid-cols-4 gap-6">

    <div class="bg-white rounded-xl shadow p-6">
        Total Users
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        Total Courses
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        Total Lessons
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        Total Enrollments
    </div>

</div>

@endsection