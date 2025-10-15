<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class BlogController extends Controller
{
    private string $uploadPath; // e.g. .../public_html/pharma_jobs/blogs
    private string $publicUrl;  // e.g. {APP_URL}/pharma_jobs/blogs

    public function __construct()
    {
        // Folder name only; base path & base url come from helpers
        $folder = 'blogs';

        $this->uploadPath = pharma_base_path($folder); // ../public_html/pharma_jobs/blogs
        $this->publicUrl  = pharma_base_url($folder);  // /pharma_jobs/blogs

        ensure_dir($this->uploadPath, 0775);
    }

    public function index(Request $request)
    {
        $q = Blog::query()->where('isDelete', 0);

        // Search (Title)
        if ($request->filled('search')) {
            $q->where('strBlogTitle', 'like', '%' . trim($request->search) . '%');
        }

        $blogs = $q->orderByDesc('iBlogId')->paginate(10)->appends($request->query());

        return view('admin.blog.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blog.form', [
            'blog' => new Blog(),
            'mode' => 'create'
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'strIP' => $request->ip(),
        ]);

        $rules = [
            'strBlogTitle'       => ['required','string','max:100'],
            'strBlogDescription' => ['required','string'],
            'strBlogImage'       => ['nullable','image','mimes:jpeg,png,jpg,gif,webp','max:2048'],
        ];
        $request->validate($rules);

        $slug = $this->makeUniqueSlug($request->strBlogTitle);

        $imageName = null;
        if ($request->hasFile('strBlogImage')) {
            $imageName = $this->storeImage($request->file('strBlogImage'));
        }

        Blog::create([
            'strBlogTitle'       => $request->strBlogTitle,
            'strSlug'            => $slug,
            'strBlogImage'       => $imageName,
            'strBlogDescription' => $request->strBlogDescription,
            'blog_date'          => $request->blog_date,
            'metaTitle'          => $request->metaTitle,
            'metaDescription'    => $request->metaDescription,
            'iStatus'            => $request->boolean('iStatus') ? 1 : 0,
            'isDelete'           => 0,
            'strIP'              => $request->strIP,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully.');
    }

    public function edit(string $slug)
    {
        $blog = Blog::where('strSlug', $slug)->where('isDelete', 0)->firstOrFail();

        return view('admin.blog.form', [
            'blog' => $blog,
            'mode' => 'edit'
        ]);
    }

    public function update(Request $request, string $slug)
    {
        $blog = Blog::where('strSlug', $slug)->where('isDelete', 0)->firstOrFail();

        $rules = [
            'strBlogTitle'       => ['required','string','max:100'],
            'strBlogDescription' => ['required','string'],
            'strBlogImage'       => ['nullable','image','mimes:jpeg,png,jpg,gif,webp','max:2048'],
        ];
        $request->validate($rules);

        // If title changed, regenerate unique slug
        $newSlug = $blog->strSlug;
        if (trim($request->strBlogTitle) !== $blog->strBlogTitle) {
            $newSlug = $this->makeUniqueSlug($request->strBlogTitle, $blog->iBlogId);
        }

        // Handle image replacement
        $imageName = $blog->strBlogImage;
        if ($request->hasFile('strBlogImage')) {
            $newName = $this->storeImage($request->file('strBlogImage'));
            if ($imageName) {
                $this->unlinkImage($imageName);
            }
            $imageName = $newName;
        }

        $blog->update([
            'strBlogTitle'       => $request->strBlogTitle,
            'strSlug'            => $newSlug,
            'strBlogImage'       => $imageName,
            'blog_date'          => $request->blog_date,
            'strBlogDescription' => $request->strBlogDescription,
            'metaTitle'          => $request->metaTitle,
            'metaDescription'    => $request->metaDescription,
            'iStatus'            => $request->boolean('iStatus') ? 1 : 0,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy(string $slug)
    {
        $blog = Blog::where('strSlug', $slug)->where('isDelete', 0)->firstOrFail();

        // Soft delete + unlink image (as per your current behavior)
        $blog->update(['isDelete' => 1]);
        if ($blog->strBlogImage) {
            $this->unlinkImage($blog->strBlogImage);
            $blog->update(['strBlogImage' => null]);
        }

        return back()->with('success', 'Blog deleted successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $slugs = (array) $request->input('slugs', []);

        if (empty($slugs)) {
            return back()->with('error', 'Please select records to delete.');
        }

        $blogs = Blog::whereIn('strSlug', $slugs)->where('isDelete', 0)->get();

        foreach ($blogs as $b) {
            $b->update(['isDelete' => 1]);
            if ($b->strBlogImage) {
                $this->unlinkImage($b->strBlogImage);
                $b->update(['strBlogImage' => null]);
            }
        }

        return back()->with('success', 'Selected blogs deleted successfully.');
    }

    public function toggleStatus(string $slug)
    {
        $blog = Blog::where('strSlug', $slug)->where('isDelete', 0)->firstOrFail();
        $blog->update(['iStatus' => $blog->iStatus ? 0 : 1]);
        return back()->with('success', 'Status updated.');
    }

    private function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (
            Blog::where('strSlug', $slug)
                ->when($ignoreId, fn($q) => $q->where('iBlogId', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    private function storeImage($file): string
    {
        $ts  = now()->format('YmdHisv'); // timestamped filename
        $ext = $file->getClientOriginalExtension();
        $name = $ts . '.' . $ext;
        $file->move($this->uploadPath, $name);
        return $name;
    }

    private function unlinkImage(?string $name): void
    {
        if (!$name) return;
        $full = $this->uploadPath . DIRECTORY_SEPARATOR . $name;
        if (File::exists($full)) {
            @File::delete($full);
        }
    }
}
