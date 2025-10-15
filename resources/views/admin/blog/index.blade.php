@extends('layouts.app')

@section('title', 'Blogs')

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
                            <h5 class="card-title mb-0"> Blog List
                                <a href="{{ route('admin.blogs.create') }}" style="float: right;" class="btn btn-sm btn-primary">
                                    <i class="far fa-plus"></i> Add Blogs
                                </a>
                            </h5>

                            </div>

                            <div class="card-body">
                            <form method="GET" action="{{ route('admin.blogs.index') }}">
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search title">
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-primary">Search</button>
                                    </div>
                                </div>
                            </form>



                            <div class="mb-2">
                                <button id="bulkDeleteBtn" class="btn btn-sm btn-danger">
                                    <i class="far fa-trash-alt"></i>  Delete All
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped align-middle">
                                    <thead>
                                        <tr>
                                            <th style="width:30px;">
                                                <input type="checkbox" id="selectAll">
                                            </th>
                                            <th>Image</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th> Date</th>
                                            <!--<th>Created On</th>-->
                                            <th>Status</th>
                                            <th style="width:110px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($blogs as $b)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" class="row-check" value="{{ $b->strSlug }}">
                                                </td>
                                                <td>
                                                    @if($b->strBlogImage)
                                                        <img src="{{ asset('/blogs/'.$b->strBlogImage) }}" alt="img" style="height:45px;width:60px;object-fit:cover;border-radius:6px;">
                                                    @else
                                                        —
                                                    @endif
                                                </td>
                                                <td>{{ $b->strBlogTitle }}</td>
                                                <td>{{ \Illuminate\Support\Str::limit(strip_tags($b->strBlogDescription), 80) }}</td>
                                                <td>{{ date('d-m-Y',strtotime($b->blog_date)) }}</td>
                                                <!--<td>{{ optional($b->created_at)->format('d M Y, h:i A') }}</td>-->
                                                <td>
                                                    <form method="POST" action="{{ route('admin.blogs.toggleStatus', $b->strSlug) }}">
                                                        @csrf
                                                        <button class="btn btn-sm {{ $b->iStatus ? 'btn-success' : 'btn-warning' }}" title="Toggle Status">
                                                            {{ $b->iStatus ? 'Active' : 'Inactive' }}
                                                        </button>
                                                    </form>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.blogs.edit', $b->strSlug) }}" class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="far fa-edit"></i>
                                                    </a>
                                                    <button class="btn btn-sm btn-danger ms-1" title="Delete" onclick="confirmDelete('{{ route('admin.blogs.destroy', $b->strSlug) }}')">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">No records found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-center mt-3">
                                {!! $blogs->links() !!}
                            </div>
                        </div>

                    </div>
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
        const slugs = Array.from(document.querySelectorAll('.row-check:checked')).map(x => x.value);
        if (slugs.length === 0) {
            alert('Please select at least one record.');
            return;
        }
        if (!confirm('Are you sure you want to delete selected records?')) return;

        // No form tag: jQuery-like fetch
        fetch("{{ route('admin.blogs.bulkDelete') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ slugs })
        }).then(r => window.location.reload());
    });
</script>
@endsection
