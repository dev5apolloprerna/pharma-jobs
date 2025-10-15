<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeInquiry;
use Illuminate\Http\Request;

class EmployeeInquiryController extends Controller
{
    /**
     * List + search (name, company_name, mobile)
     */
    public function index(Request $request)
    {
        $q = EmployeeInquiry::query()->where('isDelete', 0);

        if ($request->filled('name')) {
            $q->where('name', 'like', '%'.trim($request->name).'%');
        }
        if ($request->filled('company_name')) {
            $q->where('company_name', 'like', '%'.trim($request->company_name).'%');
        }
        if ($request->filled('mobile')) {
            $q->where('mobile', 'like', '%'.trim($request->mobile).'%');
        }

        $inquiries = $q->orderByDesc('emp_inquiry_id')
                       ->paginate(20)
                       ->appends($request->query());

        return view('admin.employee_inquiry.index', compact('inquiries'));
    }

    /**
     * Single delete (soft: isDelete=1)
     * Returns JSON for AJAX.
     */
    public function destroy($id, Request $request)
    {
        $inq = EmployeeInquiry::where('isDelete', 0)->findOrFail($id);
        $inq->update(['isDelete' => 1]);

        return response()->json(['success' => true, 'message' => 'Inquiry deleted.']);
    }

    /**
     * Bulk delete (soft)
     * Accepts JSON: { ids: [1,2,3] }
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');

        if (!is_array($ids) || empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No inquiries selected.'], 422);
        }

        EmployeeInquiry::whereIn('emp_inquiry_id', $ids)
            ->where('isDelete', 0)
            ->update(['isDelete' => 1]);

        return response()->json(['success' => true, 'message' => 'Selected inquiries deleted.']);
    }
}
