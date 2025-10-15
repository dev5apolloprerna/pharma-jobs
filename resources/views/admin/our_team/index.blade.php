@extends('layouts.app')

@section('title', 'Our Team')

@section('content')
<div class="main-content">
    <div class="page-content">

<div class="container-fluid">
    @include('common.alert')

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Our Team</h5>
            <a href="{{ route('our_team.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Team Member
            </a>
        </div>
        <div class="card-body">
            {{-- Search --}}
            <div class="row mb-3">
                <div class="col-md-6">

            <form method="GET" action="{{ route('our_team.index') }}" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by Name or Designation" value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">Search</button>
                </div>
            </form>
        </div>
    </div>
    

            {{-- Bulk Delete --}}
            <button type="button" id="bulkDeleteBtn" class="btn btn-danger btn-sm mb-3">
                <i class="fas fa-trash-alt"></i> Delete All
            </button>

            {{-- Team Table --}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%"><input type="checkbox" id="selectAll"></th>
                            <th width="10%">Photo</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th width="10%">Status</th>
                            <th width="15%">Created At</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teams as $team)
                            <tr>
                                <td><input type="checkbox" class="record-checkbox" value="{{ $team->id }}"></td>
                                <td>
                                    @if($team->strPhoto)
                                        <img src="{{ asset('/our_team/' . $team->strPhoto) }}" class="img-thumbnail" width="60">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td class="fw-bold">{{ $team->strName }}</td>
                                <td>{{ $team->strDesignation }}</td>
                                <td>
                                    <form action="{{ route('our_team.toggleStatus',$team->slug) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm {{ $team->iStatus ? 'btn-success' : 'btn-warning' }}">
                                            {{ $team->iStatus ? 'Active' : 'Inactive' }}
                                        </button>
                                    </form>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($team->created_at)->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('our_team.edit', $team->slug) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="javascript:void(0)" onclick="deleteRecord('{{ route('our_team.destroy', $team->slug) }}')" class="btn btn-sm btn-danger" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No team members found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {!! $teams->links() !!}
            </div>
        </div>
    </div>
</div>
</div>
</div>


{{-- Scripts --}}
<script>
    // Select All
    document.getElementById('selectAll').addEventListener('click', function() {
        document.querySelectorAll('.record-checkbox').forEach(cb => cb.checked = this.checked);
    });

    // Bulk Delete
    document.getElementById('bulkDeleteBtn').addEventListener('click', function() {
        if(confirm('Are you sure you want to delete selected records?')) {
            let ids = Array.from(document.querySelectorAll('.record-checkbox:checked')).map(cb => cb.value);
            if(ids.length === 0) {
                alert('Please select at least one record.');
                return;
            }
            fetch('{{ route('our_team.bulkDelete') }}', {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json'},
                body: JSON.stringify({ids: ids})
            }).then(res => res.json()).then(data => location.reload());
        }
    });

    // Single Delete
    function deleteRecord(url) {
        if(confirm('Are you sure you want to delete this record?')) {
            let form = document.createElement('form');
            form.action = url;
            form.method = 'POST';
            form.innerHTML = '@csrf @method("DELETE")';
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endsection
