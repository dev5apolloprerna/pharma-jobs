<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SectorMaster;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class SectorMasterController extends Controller
{
    public function index(Request $request)
    {
        $query = SectorMaster::where('isDelete', 0);

        if ($request->filled('search')) {
            $query->where('strSectorName', 'like', '%' . $request->search . '%');
        }

        $sectors = $query->orderByDesc('iSectorId')->paginate(10)->appends($request->query());
        return view('admin.sectormaster.index', compact('sectors'));
    }

    public function create()
    {
        return view('admin.sectormaster.create-edit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'strSectorName' => 'required|unique:sector_master,strSectorName',
            'strPhoto'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'iStatus'       => 'nullable|in:0,1'
        ]);

        $data = $request->only(['sequence_no', 'strSectorName', 'strH1Tag', 'strDescription', 'iStatus']);
        $data['strSlug'] = Str::slug($request->strSectorName);
        $data['iStatus'] = $data['iStatus'] ?? 1;

        if ($request->hasFile('strPhoto')) {
            $dir = pharma_base_path('sector');
            ensure_dir($dir, 0755);

            $file = $request->file('strPhoto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['strPhoto'] = $filename;
        }
        if ($request->hasFile('strIcon')) {
            $dir = pharma_base_path('sector/icons'); // you can choose folder
            ensure_dir($dir, 0755);

            $file     = $request->file('strIcon');
            $filename = time() . '_icon.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['strIcon'] = $filename;
        }

        SectorMaster::create($data);

        return redirect()
            ->route('admin.sectormaster.index')
            ->with('success', 'Sector added successfully.');
    }

    public function edit($strSlug)
    {
        $sector = SectorMaster::where('strSlug', $strSlug)->firstOrFail();
        return view('admin.sectormaster.create-edit', compact('sector'));
    }

    public function update(Request $request, $strSlug)
    {
        $sector = SectorMaster::where('strSlug', $strSlug)->firstOrFail();

        $request->validate([
            'strSectorName' => 'required|unique:sector_master,strSectorName,' . $sector->iSectorId . ',iSectorId',
            'strPhoto'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'iStatus'       => 'nullable|in:0,1'
        ]);

        $data = $request->only(['sequence_no', 'strSectorName', 'strH1Tag', 'strDescription', 'iStatus']);
        $data['strSlug'] = Str::slug($request->strSectorName);
        $data['iStatus'] = $data['iStatus'] ?? $sector->iStatus;

        $dir = pharma_base_path('sector');

        if ($request->hasFile('strPhoto')) {
            ensure_dir($dir, 0755);

            // delete old file
            if ($sector->strPhoto) {
                $old = $dir . DIRECTORY_SEPARATOR . $sector->strPhoto;
                if (File::exists($old)) {
                    File::delete($old);
                }
            }

            $file = $request->file('strPhoto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['strPhoto'] = $filename;
        }
        if ($request->hasFile('strIcon')) {
            $dir = pharma_base_path('sector/icons');
            ensure_dir($dir, 0755);

            // remove old file if exists
            if (!empty($specialty->strIcon)) {
                $old = $dir . DIRECTORY_SEPARATOR . $specialty->strIcon;
                if (File::exists($old)) {
                    File::delete($old);
                }
            }

            // upload new
            $file     = $request->file('strIcon');
            $filename = time() . '_icon.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['strIcon'] = $filename;
        }


        $sector->update($data);

        return redirect()
            ->route('admin.sectormaster.index')
            ->with('success', 'Sector updated successfully.');
    }

    // (Your "show" was just another list; keeping it but aligned with helpers)
    public function show(Request $request, $slug)
    {
        $query = SectorMaster::where('isDelete', 0);

        if ($request->filled('search')) {
            $query->where('strSectorName', 'like', '%' . $request->search . '%');
        }

        $sectors = $query->orderByDesc('iSectorId')->paginate(10)->appends($request->query());
        return view('admin.sectormaster.index', compact('sectors'));
    }

    public function toggleStatus(string $slug)
    {
        $sector = SectorMaster::where('strSlug', $slug)->where('isDelete', 0)->firstOrFail();
        $sector->update(['iStatus' => $sector->iStatus ? 0 : 1]);
        return back()->with('success', 'Status updated.');
    }

    public function destroy($strSlug)
    {
        $sector = SectorMaster::where('strSlug', $strSlug)->firstOrFail();

        $dir = pharma_base_path('sector');
        if ($sector->strPhoto) {
            $path = $dir . DIRECTORY_SEPARATOR . $sector->strPhoto;
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        // Soft delete if column exists, else hard delete
        if (Schema::hasColumn('sector_master', 'isDelete')) {
            $sector->update(['isDelete' => 1]);
        } else {
            $sector->delete();
        }

        return response()->json(['success' => true]);
    }

    public function bulkDelete(Request $request)
    {
        $slugs = (array) $request->ids;

        if (empty($slugs)) {
            return response()->json(['success' => false, 'message' => 'No items selected.']);
        }

        $dir = pharma_base_path('sector');

        $records = SectorMaster::whereIn('strSlug', $slugs)->get();

        foreach ($records as $record) {
            // delete related otherDetails files softly if relation exists
            if (method_exists($record, 'otherDetails')) {
                foreach ($record->otherDetails as $detail) {
                    if (!empty($detail->strPhoto)) {
                        $p = $dir . DIRECTORY_SEPARATOR . $detail->strPhoto;
                        if (File::exists($p)) {
                            File::delete($p);
                        }
                    }
                    if (Schema::hasColumn($detail->getTable(), 'isDelete')) {
                        $detail->update(['isDelete' => 1]);
                    } else {
                        $detail->delete();
                    }
                }
            }

            // unlink sector photo
            if (!empty($record->strPhoto)) {
                $p = $dir . DIRECTORY_SEPARATOR . $record->strPhoto;
                if (File::exists($p)) {
                    File::delete($p);
                }
            }

            // Soft or hard delete parent
            if (Schema::hasColumn('sector_master', 'isDelete')) {
                $record->update(['isDelete' => 1]);
            } else {
                $record->delete();
            }
        }

        return response()->json(['success' => true]);
    }
}
