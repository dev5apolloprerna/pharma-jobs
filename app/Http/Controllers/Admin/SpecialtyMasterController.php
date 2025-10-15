<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SpecialtyMaster;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class SpecialtyMasterController extends Controller
{
    public function index(Request $request)
    {
        $query = SpecialtyMaster::where('isDelete', 0);

        if ($request->has('search')) {
            $query->where('strSpecialtyName', 'like', '%' . $request->search . '%');
        }

        $specialties = $query->orderByDesc('iSpecialtyId')->paginate(10);
        return view('admin.specialtymaster.index', compact('specialties'));
    }

    public function create()
    {
        return view('admin.specialtymaster.create-edit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'strSpecialtyName' => 'required|string|max:255|unique:specialty_master,strSpecialtyName',
            'strH1Tag'         => 'nullable|string|max:255',
            'strPhoto'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'strDescription'   => 'nullable|string',
            'iStatus'          => 'required|in:0,1',
        ]);

        $data = $request->only(['strSpecialtyName', 'strH1Tag', 'strDescription', 'iStatus']);
        $data['strSlug'] = Str::slug($request->strSpecialtyName);

        if ($request->hasFile('strPhoto')) {
            $dir = pharma_base_path('speciality'); // base ../public_html/pharma_jobs/speciality
            ensure_dir($dir, 0755);

            $file     = $request->file('strPhoto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['strPhoto'] = $filename;
        }
        


        SpecialtyMaster::create($data);

        return redirect()->route('admin.specialtymaster.index')
            ->with('success', 'Specialty added successfully.');
    }

    public function edit($strSlug)
    {
        $specialty = SpecialtyMaster::where('strSlug', $strSlug)->firstOrFail();
        return view('admin.specialtymaster.create-edit', compact('specialty'));
    }

    public function update(Request $request, $strSlug)
    {
        $specialty = SpecialtyMaster::where('strSlug', $strSlug)->firstOrFail();

        $request->validate([
            'strSpecialtyName' => 'required|string|max:255|unique:specialty_master,strSpecialtyName,' . $specialty->iSpecialtyId . ',iSpecialtyId',
            'strH1Tag'         => 'nullable|string|max:255',
            'strPhoto'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'strDescription'   => 'nullable|string',
            'iStatus'          => 'required|in:0,1',
        ]);

        $data = $request->only(['strSpecialtyName', 'strH1Tag', 'strDescription', 'iStatus']);
        $data['strSlug'] = Str::slug($request->strSpecialtyName);

        if ($request->hasFile('strPhoto')) {
            $dir = pharma_base_path('speciality');
            ensure_dir($dir, 0755);

            // remove old file
            if (!empty($specialty->strPhoto)) {
                $old = $dir . DIRECTORY_SEPARATOR . $specialty->strPhoto;
                if (File::exists($old)) {
                    File::delete($old);
                }
            }

            // upload new
            $file     = $request->file('strPhoto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['strPhoto'] = $filename;
        }
       

        $specialty->update($data);

        return redirect()->route('admin.specialtymaster.index')
            ->with('success', 'Specialty updated successfully.');
    }

    public function show(Request $request, $slug)
    {
        // (Keeping your original behavior — list page with optional search)
        $query = SpecialtyMaster::where('isDelete', 0);

        if ($request->filled('search')) {
            $query->where('strSpecialtyName', 'like', '%' . $request->search . '%');
        }

        $specialties = $query->orderByDesc('iSpecialtyId')->paginate(10);
        return view('admin.specialtymaster.index', compact('specialties'));
    }

    public function toggleStatus(string $slug)
    {
        $specialty = SpecialtyMaster::where('strSlug', $slug)->where('isDelete', 0)->firstOrFail();
        $specialty->update(['iStatus' => $specialty->iStatus ? 0 : 1]);
        return back()->with('success', 'Status updated.');
    }

    public function destroy($strSlug)
    {
        $specialty = SpecialtyMaster::where('strSlug', $strSlug)->firstOrFail();

        $dir = pharma_base_path('speciality');
        if (!empty($specialty->strPhoto)) {
            $path = $dir . DIRECTORY_SEPARATOR . $specialty->strPhoto;
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        // Soft if column present, else hard delete
        $hasIsDelete = (new SpecialtyMaster)
            ->getConnection()
            ->getSchemaBuilder()
            ->hasColumn('specialty_master', 'isDelete');

        if ($hasIsDelete) {
            $specialty->update(['isDelete' => 1]);
        } else {
            $specialty->delete();
        }

        return response()->json(['success' => true]);
    }

    public function bulkDelete(Request $request)
    {
        $slugs = $request->ids;
        if (!$slugs || !is_array($slugs)) {
            return response()->json(['success' => false, 'message' => 'No items selected.']);
        }

        $dir = pharma_base_path('speciality');

        foreach ($slugs as $slug) {
            $record = SpecialtyMaster::where('strSlug', $slug)->first();

            if ($record) {
                // Delete related otherDetails (soft delete, and unlink photos)
                if (method_exists($record, 'otherDetails')) {
                    foreach ($record->otherDetails as $detail) {
                        if (!empty($detail->strPhoto)) {
                            $p = $dir . DIRECTORY_SEPARATOR . $detail->strPhoto;
                            if (File::exists($p)) {
                                File::delete($p);
                            }
                        }
                        // if child table has isDelete
                        if (array_key_exists('isDelete', $detail->getAttributes())) {
                            $detail->update(['isDelete' => 1]);
                        } else {
                            $detail->delete();
                        }
                    }
                }

                // Unlink specialty photo
                if (!empty($record->strPhoto)) {
                    $p = $dir . DIRECTORY_SEPARATOR . $record->strPhoto;
                    if (File::exists($p)) {
                        File::delete($p);
                    }
                }

                // Soft or hard delete parent
                $hasIsDelete = (new SpecialtyMaster)
                    ->getConnection()
                    ->getSchemaBuilder()
                    ->hasColumn('specialty_master', 'isDelete');

                if ($hasIsDelete) {
                    $record->update(['isDelete' => 1]);
                } else {
                    $record->delete();
                }
            }
        }

        return response()->json(['success' => true]);
    }
}
