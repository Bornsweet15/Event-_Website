<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class EventCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = EventCategory::paginate(10);

        // dd('$category');

        $archivedCount = EventCategory::onlyTrashed()->count();

        return view('admin.event-category.index', compact('categories', 'archivedCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()


    {
        return view('admin.event-category.create', );
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
          try {
        $validated = $request->validate([
        'category_name' => 'required|unique:event_categories,name',
        'category_status' => 'required',
        'category_image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
    ], [
            'category_image.image' => 'file must be an image',
        ]);

      

            $image = $request->file('category_image');
            $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $storagePath = 'category-images/';

            $imagePath = $image->storeAs($storagePath, $filename, 'public');

            EventCategory::create([
                'name' => $validated['category_name'],
                'slug' => Str::slug($validated['category_name']),
                'status' => $validated['category_status'],
                'image' => $filename
            ]);

            return redirect()->route('admin.event-categories.index')->with('success', 'category created successfully');
        } catch (\Exception $e) {
            if(isset($filename)) {
                Storage::disk('public')->delete('category-images/' .$filename);
            }
            dd($e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()]);
        }
}
   

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EventCategory $eventCategory)
    {
        return view('admin.event-category.edit-category-form', compact('eventCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, EventCategory $eventCategory)
{
    // validate inputs
    $validated = $request->validate([
        'category_name' => 'required|unique:event_categories,name,' . $eventCategory->id,
        'category_status' => 'required',
        'category_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
    ], [
        'category_image.image' => 'File must be an image',
    ]);

    try {
        $data = [
            'name' => $validated['category_name'],
            'slug' => Str::slug($validated['category_name']),
            'status' => $validated['category_status'],
        ];

        if ($request->hasFile('category_image')) {
            if ($eventCategory->image) {
                Storage::disk('public')->delete('category-images/' . $eventCategory->image);
            }
            $image = $request->file('category_image');
            $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $storagePath = 'category-images/';
            $imagePath = $image->storeAs($storagePath, $filename, 'public');

            $data['image'] = $filename;
            
        }

        $eventCategory->update($data);
        return redirect()->route('admin.event-categories.index')->with('success', 'Category updated successfully');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EventCategory $eventCategory)
    {
        // dd($eventCategory);
        $eventCategory->delete();
        return back()->with('success', 'Category archived succcessfully');
    }

    public function archived()
    {
        // dd('jdhjjkek');
        $categories = EventCategory::onlyTrashed()->paginate(10);
        $activecount = EventCategory::count();
        return view('admin.event.archived', compact('categories', 'activecount'));
    }

    public function restore($id)
    {
        $category = EventCategory::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('admin.event-Categories.archived')->with('success', 'Event category restored successfully');

    }

    public function forceDelete($id)
    {
        $category = EventCategory::onlyTrashed()->findOrFail($id);
        if ($category->image) {
            Storage::disk('public')->delete('category-images/' . $category->image);
        }

        $category->forceDelete();
        return redirect()->route('admin.event-Categories.archived')->with('success', 'Event category permanently deleted');
    }




}

// assignment
// create a blog category; name,slug,status,image. use resource method
