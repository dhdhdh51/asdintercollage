<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Syllabus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AcademicsController extends Controller
{
    public function index()
    {
        $classes  = SchoolClass::where('is_active', true)->orderBy('numeric_value')->get();
        $subjects = Subject::where('is_active', true)->get();
        $syllabi  = Syllabus::with('schoolClass')->latest()->get();
        $exams    = Exam::with(['schoolClass', 'subject'])->orderBy('exam_date')->get();

        return view('admin.academics.index', compact('classes', 'subjects', 'syllabi', 'exams'));
    }

    public function storeSyllabus(Request $request)
    {
        $request->validate([
            'class_id'    => 'required|exists:classes,id',
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'file'        => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:8192',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $stored   = $request->file('file')->store('public/uploads/syllabus');
            $filePath = Storage::url($stored);
        }

        Syllabus::create([
            'class_id'    => $request->class_id,
            'title'       => $request->title,
            'description' => $request->description,
            'file_path'   => $filePath,
        ]);

        return back()->with('success', 'Syllabus added.');
    }

    public function destroySyllabus(Syllabus $syllabus)
    {
        $syllabus->delete();
        return back()->with('success', 'Syllabus removed.');
    }

    public function storeExam(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:150',
            'class_id'   => 'required|exists:classes,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'exam_date'  => 'required|date',
            'start_time' => 'nullable|string|max:30',
            'notes'      => 'nullable|string|max:200',
        ]);

        Exam::create($request->only('name', 'class_id', 'subject_id', 'exam_date', 'start_time', 'notes'));

        return back()->with('success', 'Exam date added.');
    }

    public function destroyExam(Exam $exam)
    {
        $exam->delete();
        return back()->with('success', 'Exam date removed.');
    }
}
