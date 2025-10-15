<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubSpecialityDetail;
use App\Models\SpecialtyMaster;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SpecialityOtherDetailController extends Controller
{
    public function index($slugs)
    {
        $specialty = SpecialtyMaster::where('strSlug', $slugs)->firstOrFail();

        $otherDetails = SubSpecialityDetail::where('iSpecialtyId', $specialty->iSpecialtyId)
            ->where('isDelete', 0)
            ->orderByDesc('iOtherDetailId')
            ->paginate(10);

        return view('admin.specialityotherdetail.index', compact('specialty', 'otherDetails'));
    }

    public function create($slugs)
    {
        $specialty = SpecialtyMaster::where('strSlug', $slugs)->firstOrFail();
        return view('admin.specialityotherdetail.create-edit', compact('specialty'));
    }

    public function store(Request $request, $slugs)
    {
        $specialty = SpecialtyMaster::where('strSlug', $slugs)->firstOrFail();

        $request->validate([
            'strTitle'       => 'required|string|max:255',
            'strPhoto'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'strDescription' => 'nullable|string',
            'iStatus'        => 'required|in:0,1',
        ]);

        $data = $request->only(['strTitle', 'strDescription', 'iStatus']);
        $data['strSlug'] = Str::slug($request->strTitle);
        $data['iSpecialtyId'] = $specialty->iSpecialtyId;

        $uploadPath = pharma_base_path('speciality_detail');
        ensure_dir($uploadPath, 0755);

        if ($request->hasFile('strPhoto')) {
            $file = $request->file('strPhoto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $filename);
            $data['strPhoto'] = $filename;
        }

        SubSpecialityDetail::create($data);

        return redirect()
            ->route('admin.specialityotherdetail.index', $slugs)
            ->with('success', 'Detail added successfully.');
    }

    public function show($iOtherDetailId)
    {
        $otherDetails = SubSpecialityDetail::findOrFail($iOtherDetailId);
        // (kept as-is: returns index view with a single record variable)
        return view('admin.specialityotherdetail.index', compact('otherDetails'));
    }

    public function edit($iOtherDetailId)
    {
        $detail = SubSpecialityDetail::findOrFail($iOtherDetailId);
        $specialty = $detail->specialty; // assumes relation exists
        return view('admin.specialityotherdetail.create-edit', compact('detail', 'specialty'));
    }

    public function update(Request $request, $iOtherDetailId)
    {
        $detail = SubSpecialityDetail::findOrFail($iOtherDetailId);

        $request->validate([
            'strTitle'       => 'required|string|max:255',
            'strPhoto'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'strDescription' => 'nullable|string',
            'iStatus'        => 'required|in:0,1',
        ]);

        $data = $request->only(['strTitle', 'strDescription', 'iStatus']);
        $data['strSlug'] = Str::slug($request->strTitle);

        $uploadPath = pharma_base_path('speciality_detail');
        ensure_dir($uploadPath, 0755);

        if ($request->hasFile('strPhoto')) {
            // delete old
            if ($detail->strPhoto) {
                $old = $uploadPath . DIRECTORY_SEPARATOR . $detail->strPhoto;
                if (File::exists($old)) {
                    File::delete($old);
                }
            }

            // upload new
            $file = $request->file('strPhoto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $filename);
            $data['strPhoto'] = $filename;
        }

        $detail->update($data);

        $specialty = SpecialtyMaster::where('iSpecialtyId', $detail->iSpecialtyId)->firstOrFail();

        return redirect()
            ->route('admin.specialityotherdetail.index', $specialty->strSlug)
            ->with('success', 'Detail updated successfully.');
    }

    public function toggleStatus($iOtherDetailId)
    {
        $detail = SubSpecialityDetail::findOrFail($iOtherDetailId);
        $detail->iStatus = $detail->iStatus ? 0 : 1;
        $detail->save();

        return back()->with('success', 'Status updated successfully!');
    }

    public function destroy($iOtherDetailId)
    {
        $detail = SubSpecialityDetail::findOrFail($iOtherDetailId);

        $uploadPath = pharma_base_path('speciality_detail');
        if ($detail->strPhoto) {
            $path = $uploadPath . DIRECTORY_SEPARATOR . $detail->strPhoto;
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $detail->update(['isDelete' => 1]); // soft delete flag
        return response()->json(['success' => true]);
    }

    public function bulkDelete(Request $request)
    {
        $ids = (array) $request->ids;

        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No items selected.']);
        }

        $uploadPath = pharma_base_path('speciality_detail');
        $details = SubSpecialityDetail::whereIn('iOtherDetailId', $ids)->get();

        foreach ($details as $detail) {
            if ($detail->strPhoto) {
                $path = $uploadPath . DIRECTORY_SEPARATOR . $detail->strPhoto;
                if (File::exists($path)) {
                    File::delete($path);
                }
            }

            // If your table has isDelete column, soft-delete; else hard delete
            $hasIsDelete = \Schema::hasColumn($detail->getTable(), 'isDelete');
            if ($hasIsDelete) {
                $detail->update(['isDelete' => 1]);
            } else {
                $detail->delete();
            }
        }

        return response()->json(['success' => true]);
    }
}
