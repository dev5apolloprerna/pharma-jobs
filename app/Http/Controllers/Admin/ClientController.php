<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\File;

class ClientController extends Controller
{
    /** Listing + Form */
    public function index()
    {
        $clients = Client::where('isDelete', 0)
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('admin.clients.index', compact('clients'));
    }

    /** Store */
    public function store(Request $request)
    {
        $request->validate([
            'strImage' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('strImage')) {
            $image = $request->file('strImage');
            $imageName = time().'.'.$image->getClientOriginalExtension();

            $dest = pharma_base_path('clients');
            ensure_dir($dest, 0755);

            // move(directory, filename)
            $image->move($dest, $imageName);

        }

        Client::create([
            'strImage' => $imageName,                       // store only filename
            'iStatus'  => $request->has('iStatus') ? $request->iStatus : 1,
            'strIP'    => $request->ip(),
        ]);

        return redirect()->route('admin.clients.index')->with('success', 'Client added successfully.');
    }

    /** Edit Fetch (for modal) */
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return response()->json($client);
    }

    /** Update */
     public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $request->validate([
            'strImage' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $imageName = $client->strImage;

        if ($request->hasFile('strImage')) {
            $dir = pharma_base_path('clients');

            // delete old file
            if ($client->strImage && File::exists($dir.DIRECTORY_SEPARATOR.$client->strImage)) {
                File::delete($dir.DIRECTORY_SEPARATOR.$client->strImage);
            }

            // upload new
            $image = $request->file('strImage');
            $imageName = time().'.'.$image->getClientOriginalExtension();

            ensure_dir($dir, 0755);
            $image->move($dir, $imageName);
        }

        $client->update([
            'strImage' => $imageName,
            'iStatus'  => $request->has('iStatus') ? $request->iStatus : 1,
            'strIP'    => $request->ip(),
        ]);

        return redirect()->route('admin.clients.index')->with('success', 'Client updated successfully.');
    }

    /** Toggle Status */
    public function toggleStatus($id)
    {
        $client = Client::findOrFail($id);
        $client->iStatus = $client->iStatus ? 0 : 1;
        $client->save();

        return back()->with('success', 'Status updated.');
    }

    /** Single Delete (soft delete + remove file) */
    public function destroy($id, Request $request)
    {
        $client = Client::findOrFail($id);

        $dir = pharma_base_path('clients');
        if ($client->strImage && File::exists($dir.DIRECTORY_SEPARATOR.$client->strImage)) {
            File::delete($dir.DIRECTORY_SEPARATOR.$client->strImage);
        }

        $client->delete(); // soft or hard depending on your Model

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Client deleted successfully.']);
        }

        return redirect()->route('admin.clients.index')->with('success', 'Client deleted successfully.');
    }

    /** Bulk Delete (soft delete if model uses SoftDeletes) + remove files */
    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids) {
            return response()->json(['success' => false, 'message' => 'No clients selected.'], 422);
        }

        $clients = Client::whereIn('id', $ids)->get();
        $dir = pharma_base_path('clients');

        foreach ($clients as $client) {
            if ($client->strImage && File::exists($dir.DIRECTORY_SEPARATOR.$client->strImage)) {
                File::delete($dir.DIRECTORY_SEPARATOR.$client->strImage);
            }
            $client->delete();
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Selected clients deleted successfully.']);
        }

        return redirect()->route('admin.clients.index')->with('success', 'Selected clients deleted successfully.');
    }
}
