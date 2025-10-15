@extends('layouts.app')

@section('title', 'Inquiries')

@section('content')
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
                                    Inquiry List
                                    {{-- (Optional) If you create a manual-add page, link it here --}}
                                    {{-- <a href="{{ route('admin.inquiries.create') }}" style="float:right;" class="btn btn-sm btn-primary">
                                        <i class="far fa-plus"></i> Add Inquiry
                                    </a> --}}
                                </h5>
                            </div>

                            <div class="card-body">
                                {{-- Search --}}
                                <form method="POST" action="{{ route('admin.inquiries.index') }}">
                                    @csrf
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <input type="text"
                                                   name="name" id="search"
                                                   value="{{ request('name') }}"
                                                   class="form-control form-control-sm"
                                                   placeholder="Search by first/last name">
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-primary">Search</button>
                                            <button type="submit" onclick="myFunction()" class="btn btn-primary">Reset</button>
                                        </div>
                                    </div>
                                </form>

                                {{-- Bulk delete --}}
                                <div class="mb-2">
                                    <button id="bulkDeleteBtn" class="btn btn-sm btn-danger">
                                        <i class="far fa-trash-alt"></i> Delete All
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
                                                <!-- <th style="width:70px;">ID</th> -->
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Subject</th>
                                                <th>Message</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($inquiries as $inq)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" class="row-check" value="{{ $inq->id }}">
                                                    </td>
                                                    <!-- <td>{{ $inq->id }}</td> -->
                                                    <td>
                                                        {{ trim(($inq->first_name ?? '').' '.($inq->last_name ?? '')) ?: '-' }}
                                                    </td>
                                                    <td>{{ $inq->email ?? '-' }}</td>
                                                    <td>{{ \Illuminate\Support\Str::limit($inq->subject, 60) }}</td>
                                                    <td>{{ \Illuminate\Support\Str::limit(strip_tags($inq->message), 80) }}</td>
                                                    <td>{{ optional($inq->created_at)->format('d-m-Y') }}</td>
                                                    <td>
                                                        @if($inq->iStatus)
                                                            <span class="badge bg-success">Active</span>
                                                        @else
                                                            <span class="badge bg-warning text-dark">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-danger"
                                                                title="Delete"
                                                                onclick="confirmDelete('{{ route('admin.inquiries.destroy', $inq->id) }}')">
                                                            <i class="far fa-trash-alt"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center">No records found.</td>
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

{{-- Delete helpers --}}
<form id="deleteForm" method="POST" style="display:none;">
    @method('DELETE')
    @csrf
</form>

<script>
    const deleteForm = document.getElementById('deleteForm');

    function confirmDelete(url) {
        if (confirm('Are you sure you want to delete this record?')) {
            deleteForm.action = url;
            deleteForm.submit();
        }
    }

    document.getElementById('selectAll')?.addEventListener('change', function(){
        document.querySelectorAll('.row-check').forEach(cb => cb.checked = this.checked);
    });

    document.getElementById('bulkDeleteBtn')?.addEventListener('click', function(){
        const ids = Array.from(document.querySelectorAll('.row-check:checked')).map(x => x.value);
        if (ids.length === 0) {
            alert('Please select at least one record.');
            return;
        }
        if (!confirm('Are you sure you want to delete selected records?')) return;

        fetch("{{ route('admin.inquiries.bulkDelete') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ ids })
        }).then(() => window.location.reload());
    });
    function myFunction() 
    {
            $('#search').val('');
    }
</script>
@endsection
