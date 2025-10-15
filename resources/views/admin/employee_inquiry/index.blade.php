@extends('layouts.app')

@section('title', 'Inquiries')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            {{-- Alert Messages --}}
            @include('common.alert')

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    Employee Inquiry List
                                    {{-- If you add a create page later, place the link here --}}
                                    {{-- <a href="{{ route('admin.employee_inquiry.create') }}" style="float:right;" class="btn btn-sm btn-primary">
                                        <i class="far fa-plus"></i> Add Inquiry
                                    </a> --}}
                                </h5>
                            </div>

                            <div class="card-body">
                                {{-- Search --}}
                                <form method="GET" action="{{ route('admin.employee_inquiry.index') }}">
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <input type="text"
                                                   name="name" id="search_name"
                                                   value="{{ request('name') }}"
                                                   class="form-control form-control-sm"
                                                   placeholder="Search by full name">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text"
                                                   name="company_name" id="search_company"
                                                   value="{{ request('company_name') }}"
                                                   class="form-control form-control-sm"
                                                   placeholder="Search by company name">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text"
                                                   name="mobile" id="search_mobile"
                                                   value="{{ request('mobile') }}"
                                                   class="form-control form-control-sm"
                                                   placeholder="Search by mobile">
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-primary">Search</button>
                                            <button type="submit" onclick="myFunction()" class="btn btn-primary">Reset</button>
                                        </div>                                    
                                      </div>
                                </form>

                                {{-- Bulk delete (NO form) --}}
                                <div class="mb-2">
                                    <button id="bulkDeleteBtn" class="btn btn-sm btn-danger">
                                        <i class="far fa-trash-alt"></i> Delete Selected
                                    </button>
                                </div>

                                {{-- Table --}}
                                <div class="table-responsive">
                                    <table class="table table-striped align-middle">
                                        <thead>
                                            <tr>
                                                <th style="width:30px;">
                                                    <input type="checkbox" id="selectAll">
                                                </th>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Company</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>Location</th>
                                                <th>Remark</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th class="text-end">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($inquiries as $inq)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" class="row-check" value="{{ $inq->emp_inquiry_id }}">
                                                    </td>
                                                    <td>{{ $inq->emp_inquiry_id }}</td>
                                                    <td>{{ $inq->name }}</td>
                                                    <td>{{ $inq->company_name }}</td>
                                                    <td>{{ $inq->email }}</td>
                                                    <td>{{ $inq->mobile }}</td>
                                                    <td>{{ $inq->location }}</td>
                                                    <td>{{ \Illuminate\Support\Str::limit(strip_tags($inq->remark), 80) }}</td>
                                                    <td>
                                                        @if($inq->iStatus)
                                                            <span class="badge bg-success">Active</span>
                                                        @else
                                                            <span class="badge bg-warning text-dark">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($inq->created_at)->format('d-m-Y') }}</td>
                                                    <td class="text-end">
                                                        <button class="btn btn-sm btn-danger"
                                                                title="Delete"
                                                                onclick="singleDelete({{ $inq->emp_inquiry_id }})">
                                                            <i class="far fa-trash-alt"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="11" class="text-center">No records found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Pagination --}}
                                <div class="d-flex justify-content-center mt-3">
                                    {!! $inquiries->links() !!}
                                </div>
                            </div> {{-- /card-body --}}
                        </div> {{-- /inner card --}}
                    </div> {{-- /card --}}
                </div>
            </div>

        </div>
    </div>
</div>

{{-- JS (no forms for delete actions) --}}
<script>
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    function confirmBox(msg) {
        return window.confirm(msg);
    }

    // Select All toggle
    document.getElementById('selectAll')?.addEventListener('change', function(){
        document.querySelectorAll('.row-check').forEach(cb => cb.checked = this.checked);
    });

    // Bulk Delete (AJAX)
    document.getElementById('bulkDeleteBtn')?.addEventListener('click', async function(){
        const ids = Array.from(document.querySelectorAll('.row-check:checked')).map(x => x.value);
        if (ids.length === 0) { alert('Please select at least one record.'); return; }
        if (!confirmBox('Are you sure you want to delete selected records?')) return;

        try {
            const res = await fetch("{{ route('admin.employee_inquiry.bulkDelete') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ ids })
            });
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Bulk delete failed.');
            location.reload();
        } catch (e) {
            console.error(e);
            alert(e.message || 'Bulk delete failed.');
        }
    });

    // Single Delete (AJAX)
    async function singleDelete(id) {
        if (!confirmBox('Are you sure you want to delete this record?')) return;
        try {
            const res = await fetch(`{{ url('admin/employee_inquiry') }}/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Delete failed.');
            location.reload();
        } catch (e) {
            console.error(e);
            alert(e.message || 'Delete failed.');
        }
    }
    function myFunction() 
    {
            $('#search_name').val();
            $('#search_company').val();
            $('#search_mobile').val();
    }
</script>
@endsection
