<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    /**
     * List + search
     */
    public function index(Request $request)
    {
        $name = trim($request->get('name', ''));

        $inquiries = Inquiry::query()
            ->where('isDelete', 0)
            ->when($name !== '', function ($q) use ($name) {
                $q->where(function ($qq) use ($name) {
                    $qq->where('first_name', 'like', "%{$name}%")
                       ->orWhere('last_name', 'like', "%{$name}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.inquiries.index', compact('inquiries', 'name'));
    }

    /**
     * Single delete (soft via isDelete flag)
     */
    public function destroy($id)
    {
        $inq = Inquiry::where('isDelete', 0)->findOrFail($id);
        $inq->delete();

        return redirect()
            ->route('admin.inquiries.index')
            ->with('success', 'Inquiry deleted.');
    }

    /**
     * Bulk delete
     */
    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        Inquiry::whereIn('id', $validated['ids'])->update([
            'isDelete'   => 1,
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('inquiries.index')
            ->with('success', 'Selected inquiries deleted.');
    }
}
