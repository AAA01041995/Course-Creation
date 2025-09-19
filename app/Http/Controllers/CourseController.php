<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Module;
use App\Models\Content;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Exception;

class CourseController extends Controller
{
    public function index() {
        $courses = Course::withCount('modules')->latest()->paginate(20);
        return view('courses.index', compact('courses'));
    }

    public function create() {
        return view('courses.create');
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
           
        ]);

        DB::beginTransaction();
        try {
            $courseData = $request->only(['title','description','feature_video']);
            $course = Course::create($courseData);

            $modules = $request->input('modules', []);
            foreach ($modules as $mIndex => $m) {
                if (empty($m['title'])) continue;
                $module = $course->modules()->create([
                    'title' => $m['title'],
                    'description' => $m['description'] ?? null,
                    'position' => $mIndex
                ]);

                $contents = $m['contents'] ?? [];
                foreach ($contents as $cIndex => $c) {
                    if (empty($c['title'])) continue;

                   
                    $videoPath = null;
                    $videoInputName = "modules.{$mIndex}.contents.{$cIndex}.video_file";
                    if ($request->hasFile("modules.{$mIndex}.contents.{$cIndex}.video_file")) {
                       
                    }

                    $module->contents()->create([
                        'title' => $c['title'],
                        'video_source_type' => $c['video_source_type'] ?? null,
                        'video_url' => $c['video_url'] ?? null,
                        'video_path' => $videoPath,
                        'length' => $c['length'] ?? null,
                        'position' => $cIndex,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('courses.index')->with('success','Course created.');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Course $course) {
        $course->load('modules.contents');
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course) {
        $course->load('modules.contents');
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course) {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $course->update($request->only(['title','description','feature_video']));

            
            $course->modules()->delete();

            $modules = $request->input('modules', []);
            foreach ($modules as $mIndex => $m) {
                if (empty($m['title'])) continue;
                $module = $course->modules()->create([
                    'title' => $m['title'],
                    'description' => $m['description'] ?? null,
                    'position' => $mIndex
                ]);
                $contents = $m['contents'] ?? [];
                foreach ($contents as $cIndex => $c) {
                    if (empty($c['title'])) continue;
                    $module->contents()->create([
                        'title' => $c['title'],
                        'video_source_type' => $c['video_source_type'] ?? null,
                        'video_url' => $c['video_url'] ?? null,
                        'video_path' => null,
                        'length' => $c['length'] ?? null,
                        'position' => $cIndex,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('courses.index')->with('success','Course updated.');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Course $course) {
        $course->delete();
        return redirect()->route('courses.index')->with('success','Course deleted.');
    }
}
