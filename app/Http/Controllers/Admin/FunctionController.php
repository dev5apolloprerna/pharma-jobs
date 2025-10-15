<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Functions;

class FunctionController extends Controller
{
    public function index()
    {
        $functions = Functions::where('isDelete', 0)->orderBy('functionId', 'desc')->get();
        return view('admin.functions.index', compact('functions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'functionName' => 'required|string|max:100',
            'iStatus' => 'nullable|in:0,1',
        ]);

        Functions::create([
            'functionName' => $request->functionName,
            'iStatus'      => $request->iStatus ?? 1,
        ]);

        return redirect()->route('admin.functions.index')->with('success', 'Function added successfully!');
    }

    public function update(Request $request, $functionId)
    {
        $request->validate([
            'functionName' => 'required|string|max:100',
            'iStatus' => 'nullable|in:0,1',
        ]);

        $function = Functions::findOrFail($functionId);
        $function->update([
            'functionName' => $request->functionName,
            'iStatus'      => $request->iStatus ?? 1,
        ]);

        return redirect()->route('admin.functions.index')->with('success', 'Function updated successfully!');
    }

    public function destroy($functionId)
    {
        $function = Functions::findOrFail($functionId);
        $function->update(['isDelete' => 1]);

        return redirect()->back()->with('success', 'Function deleted successfully!');
    }

    public function toggleStatus($functionId)
    {
        $function = Functions::findOrFail($functionId);
        $function->iStatus = $function->iStatus ? 0 : 1;
        $function->save();

        return redirect()->back()->with('success', 'Status updated successfully!');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No functions selected.'], 422);
        }

        // If you’re using soft flag:
        Functions::whereIn('functionId', $ids)->delete();


        return response()->json(['success' => true, 'message' => 'Selected functions deleted successfully.']);
    }
}
