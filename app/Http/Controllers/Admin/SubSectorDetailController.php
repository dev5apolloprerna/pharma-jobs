<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubSectorDetail;
use App\Models\SectorMaster;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class SubSectorDetailController extends Controller
{
    public function index($slugs)
    {
        $sector = SectorMaster::where('strSlug', $slugs)->firstOrFail();

        $otherDetails = SubSectorDetail::where('iSectorId', $sector->iSectorId)
            ->where('isDelete', 0)
            ->orderByDesc('iSubSectorId')
            ->paginate(10);

        return view('admin.subsectordetail.index', compact('sector', 'otherDetails'));
    }

    public function create($slugs)
    {
        $sector = SectorMaster::where('strSlug', $slugs)->firstOrFail();
        return view('admin.subsectordetail.create-edit', compact('sector'));
    }

    public function store(Request $request, $slugs)
    {
        $sector = SectorMaster::where('strSlug', $slugs)->firstOrFail();

        $request->validate([
            'strTitle' => 'required|string|max:255',
            'strPhoto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'iStatus'  => 'nullable|in:0,1',
        ]);

        $data = $request->only(['strTitle', 'strDescription', 'iStatus']);
        $data['iSectorId'] = $sector->iSectorId;

        $uploadPath = pharma_base_path('sector_detail');
        ensure_dir($uploadPath, 0755);

        if ($request->hasFile('strPhoto')) {
            $file = $request->file('strPhoto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $filename);
            $data['strPhoto'] = $filename;
        }

        SubSectorDetail::create($data);

        return redirect()
            ->route('admin.subsectordetail.index', $slugs)
            ->with('success', 'Detail added successfully.');
    }

    public function show($iSubSectorId)
    {
        $otherDetails = SubSectorDetail::findOrFail($iSubSectorId);
        return view('admin.subsectordetail.index', compact('otherDetails'));
    }

    public function edit($iSubSectorId)
    {
        $detail = SubSectorDetail::findOrFail($iSubSectorId);
        $sector = $detail->sector; // assuming relation ->sector()
        return view('admin.subsectordetail.create-edit', compact('detail', 'sector'));
    }

    public function update(Request $request, $iSubSectorId)
    {
        $detail = SubSectorDetail::findOrFail($iSubSectorId);

        $request->validate([
            'strTitle' => 'required|string|max:255',
            'strPhoto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'iStatus'  => 'nullable|in:0,1',
        ]);

        $data = $request->only(['strTitle', 'strDescription', 'iStatus']);

        $uploadPath = pharma_base_path('sector_detail');
        ensure_dir($uploadPath, 0755);

        if ($request->hasFile('strPhoto')) {
            if ($detail->strPhoto) {
                $old = $uploadPath . DIRECTORY_SEPARATOR . $detail->strPhoto;
                if (File::exists($old)) {
                    File::delete($old);
                }
            }

            $file = $request->file('strPhoto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $filename);
            $data['strPhoto'] = $filename;
        }

        $detail->update($data);

        $sector = SectorMaster::where('iSectorId', $detail->iSectorId)->firstOrFail();

        return redirect()
            ->route('admin.subsectordetail.index', $sector->strSlug)
            ->with('success', 'Detail updated successfully.');
    }

    public function toggleStatus($iSubSectorId)
    {
        $detail = SubSectorDetail::findOrFail($iSubSectorId);
        $detail->iStatus = $detail->iStatus ? 0 : 1;
        $detail->save();

        return back()->with('success', 'Status updated successfully!');
    }

    public function destroy($iSubSectorId)
    {
        $detail = SubSectorDetail::findOrFail($iSubSectorId);

        $uploadPath = pharma_base_path('sector_detail');

        if ($detail->strPhoto) {
            $path = $uploadPath . DIRECTORY_SEPARATOR . $detail->strPhoto;
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        // Soft delete via flag (your table has isDelete)
        $detail->update(['isDelete' => 1]);

        return response()->json(['success' => true]);
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;
        if (!$ids || !is_array($ids)) {
            return response()->json(['success' => false, 'message' => 'No items selected.']);
        }

        $uploadPath = pharma_base_path('sector_detail');
        $details = SubSectorDetail::whereIn('iSubSectorId', $ids)->get();

        $hasIsDelete = Schema::hasColumn((new SubSectorDetail)->getTable(), 'isDelete');

        foreach ($details as $detail) {
            if ($detail->strPhoto) {
                $path = $uploadPath . DIRECTORY_SEPARATOR . $detail->strPhoto;
                if (File::exists($path)) {
                    File::delete($path);
                }
            }

            if ($hasIsDelete) {
                $detail->update(['isDelete' => 1]);
            } else {
                $detail->delete();
            }
        }

        return response()->json(['success' => true, 'message' => 'Selected details deleted successfully.']);
    }
}
