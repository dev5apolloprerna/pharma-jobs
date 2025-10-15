<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OurTeam;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class OurTeamController extends Controller
{
    public function index(Request $request)
    {
        $query = OurTeam::where('isDelete', 0);

        if ($request->search) {
            $query->where('strName', 'like', '%' . $request->search . '%');
        }

        $teams = $query->orderBy('id', 'desc')->paginate(10);
        return view('admin.our_team.index', compact('teams'));
    }

    public function create()
    {
        return view('admin.our_team.add-edit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'strName'        => 'required|max:150',
            'strDesignation' => 'required|max:150',
            'strDescription' => 'nullable',
            'strPhoto'       => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
            'iStatus'        => 'required|in:0,1'
        ]);

        $data = $request->only(['strName', 'strDesignation', 'strDescription', 'iStatus']);
        $data['slug']  = Str::slug($request->strName . '-' . time());
        $data['strIP'] = $request->ip();

        if ($request->hasFile('strPhoto')) {
            $dir = pharma_base_path('our_team');
            ensure_dir($dir, 0755);

            $filename = time() . '.' . $request->strPhoto->extension();
            $request->strPhoto->move($dir, $filename);
            $data['strPhoto'] = $filename;
        }

        OurTeam::create($data);

        return redirect()->route('our_team.index')->with('success', 'Team member added successfully');
    }

    public function edit($slug)
    {
        $team = OurTeam::where('slug', $slug)->firstOrFail();
        return view('admin.our_team.add-edit', compact('team'));
    }

    public function update(Request $request, $slug)
    {
        $team = OurTeam::where('slug', $slug)->firstOrFail();

        $request->validate([
            'strName'        => 'required|max:150',
            'strDesignation' => 'required|max:150',
            'strDescription' => 'nullable',
            'strPhoto'       => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
            'iStatus'        => 'required|in:0,1'
        ]);

        $data = $request->only(['strName', 'strDesignation', 'strDescription', 'iStatus']);
        $data['slug'] = Str::slug($request->strName . '-' . time());

        if ($request->hasFile('strPhoto')) {
            $dir = pharma_base_path('our_team');
            ensure_dir($dir, 0755);

            // delete old file if exists
            if ($team->strPhoto) {
                $old = $dir . DIRECTORY_SEPARATOR . $team->strPhoto;
                if (File::exists($old)) {
                    File::delete($old);
                }
            }

            // upload new
            $filename = time() . '.' . $request->strPhoto->extension();
            $request->strPhoto->move($dir, $filename);
            $data['strPhoto'] = $filename;
        }

        $team->update($data);

        return redirect()->route('our_team.index')->with('success', 'Team member updated successfully');
    }

    public function toggleStatus($slug)
    {
        $row = OurTeam::where('slug',$slug)->firstOrFail();
        $row->iStatus = $row->iStatus ? 0 : 1;
        $row->save();
        return back()->with('success','Status updated.');
    }

    public function destroy($slug)
    {
        $team = OurTeam::where('slug', $slug)->firstOrFail();

        $dir = pharma_base_path('our_team');
        if ($team->strPhoto) {
            $path = $dir . DIRECTORY_SEPARATOR . $team->strPhoto;
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $team->delete();
        return redirect()->route('our_team.index')->with('success', 'Team member deleted successfully');
    }

    public function bulkDelete(Request $request)
    {
        $ids = (array) $request->ids;
        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No members selected.'], 422);
        }

        $dir = pharma_base_path('our_team');
        $teams = OurTeam::whereIn('id', $ids)->get();

        foreach ($teams as $team) {
            if ($team->strPhoto) {
                $path = $dir . DIRECTORY_SEPARATOR . $team->strPhoto;
                if (File::exists($path)) {
                    File::delete($path);
                }
            }
            $team->delete();
        }

        return response()->json(['success' => true, 'message' => 'Selected members deleted successfully.']);
    }
}
