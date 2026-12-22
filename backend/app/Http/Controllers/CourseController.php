<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Http\Request;
use App\Services\CourseService;

class CourseController extends Controller
{
    public function __construct(protected CourseService $service)
    {
    }

    //Display a listing of the resource.
    public function index(Request $request)
    {
        $this->authorize('viewAny', Course::class);

        $courses = $this->service->getAll($request->input('search'));

        return view('courses.index', compact('courses'));
    }

    //Show create form.
    public function create()
    {
        $this->authorize('create', Course::class);

        return view('courses.create');
    }

    //Store a newly created resource in storage.
    public function store(StoreCourseRequest $request)
    {

        $this->authorize('create', Course::class);

        $this->service->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'Courses created Succesfully✅');
    }


    public function show(Course $course)
    {
        $this->authorize('show', Course::class);

        return view('courses.show', compact('course'));
    }

    //Show edit form.
    public function edit(Course $course)
    {
        $this->authorize('update', $course);

        return view('courses.edit', compact('course'));
    }

    //Update the specified resource in storage.
    public function update(UpdateCourseRequest $request, Course $course)
    {

        $this->authorize('update', $course);

        $this->service->update(
            $course,
            $request->validated()
        );

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated succesfully🔄️');


    }

    //Remove the specified resource from storage.
    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);

        $this->service->delete($course);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course has been delete🗑️');
    }


    //restore service
    public function restore(int $id)
    {
        $this->service->restore($id);

        return redirect()
            ->route('courses.index')
            ->with(
                'success',
                'Course restored successfully.'
            );
    }
}
