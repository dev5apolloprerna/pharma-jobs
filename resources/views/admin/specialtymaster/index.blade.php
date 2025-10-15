@extends('layouts.app')

@section('title', 'Service List')

@section('content')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            {{-- Alert Messages --}}
            @include('common.alert')

            <div class="row mb-3">
                <div class="col-md-6">
                     <form method="GET" action="{{ route('admin.specialtymaster.index') }}" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search Service Name" value="{{ request('search') }}">
                            <div class="form-group">
                            <button class="btn btn-primary" type="submit">Search</button>
                            <button class="btn btn-primary " type="reset">Reset</button></div>
                        </div>
                    </form>
                   
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('admin.specialtymaster.create') }}" class="btn btn-sm btn-primary"> <i class="far fa-plus"></i> Add Service</a>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                     <button class="btn btn-danger mb-2 btn-sm" id="bulkDelete">Delete All</button>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" id="selectAll"></th>
                                            <th>Service Name</th>
                                            <th>H1 Tag</th>
                                            <th>Photo</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($specialties as $specialty)
                                            <tr>
                                            <td><input type="checkbox" class="recordCheckbox" value="{{ $specialty->strSlug }}"></td>
                                                <td>{{ $specialty->strSpecialtyName }}</td>
                                                <td>{{ $specialty->strH1Tag }}</td>
                                                <td>
                                                    <img src="{{ asset('/speciality/' . $specialty->strPhoto) }}" width="50">
                                                    
                                                </td>
                                             
                                                <td>{!! \Illuminate\Support\Str::words(strip_tags($specialty->strDescription), 10, '...') !!}</td>
                                                <td>
                                                     <form method="POST" action="{{ route('admin.specialtymaster.toggleStatus', $specialty->strSlug) }}">
                                                        @csrf
                                                        <button class="btn btn-sm {{ $specialty->iStatus ? 'btn-success' : 'btn-warning' }}" title="Toggle Status">
                                                            {{ $specialty->iStatus ? 'Active' : 'Inactive' }}
                                                        </button>
                                                    </form>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.specialtymaster.edit', $specialty->strSlug) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                                    <a href="{{ route('admin.specialityotherdetail.index', ['slug' => $specialty->strSlug]) }}" class="btn btn-sm btn-info" title="Manage Details">
                                                        <i class="fas fa-plus"></i>
                                                    </a>
                                                    <button class="btn btn-sm btn-danger deleteRecord" data-id="{{ $specialty->strSlug }}"><i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-center mt-3">
                                    {!! $specialties->links() !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection

@section('scripts')
<script>
    $('#selectAll').on('click', function() {
        $('.recordCheckbox').prop('checked', this.checked);
    });

    $('#bulkDelete').on('click', function () {
    var ids = $('.recordCheckbox:checked').map(function () {
        return $(this).val();
    }).get();

    if (ids.length > 0 && confirm('Are you sure you want to delete selected records?')) {
        $.ajax({
            url: "{{ route('admin.specialtymaster.bulk-delete') }}",
            type: 'DELETE',
            data: {
                ids: ids,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                location.reload();
            }
        });
    }
});



let deleteRoute = "{{ route('admin.specialtymaster.destroy', ':id') }}";

$('.deleteRecord').on('click', function() {
    if (confirm('Are you sure you want to delete this record?')) {
        let id = $(this).data('id');
        let url = deleteRoute.replace(':id', id);

        $.ajax({
            url: url,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                location.reload();
            }
        });
    }
});
</script>
@endsection