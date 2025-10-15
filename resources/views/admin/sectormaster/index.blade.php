@extends('layouts.app')

@section('title', 'sector List')

@section('content')

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                {{-- Alert Messages --}}
                @include('common.alert')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <form method="GET" action="{{ route('admin.sectormaster.index') }}" class="mb-3">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search sector Name"
                                    value="{{ request('search') }}">
                                <div class="form-group">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    <button class="btn btn-primary " type="reset">Reset</button>
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('admin.sectormaster.create') }}" class="btn btn-sm btn-primary"> <i
                                class="far fa-plus"></i> Add Sector</a>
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
                                        <th>Sequence No</th>
                                        <th>Sector Name</th>
                                        <th>H1 Tag</th>
                                        <th>Photo</th>
                                        <th>Icon</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sectors as $sector)
                                        <tr>
                                            <td><input type="checkbox" class="recordCheckbox"
                                                    value="{{ $sector->strSlug }}"></td>
                                            <td>{{ $sector->sequence_no }}</td>
                                            <td>{{ $sector->strSectorName }}</td>
                                            <td>{{ $sector->strH1Tag }}</td>
                                            <td>
                                                <img src="{{ asset('/sector/' . $sector->strPhoto) }}" width="50">

                                            </td>
                                            <td>
                                                @if (!empty($sector->strIcon))
                                                    <img src="{{ asset('/sector/icons/' . $sector->strIcon) }}" alt="Icon"
                                                        width="40" height="40" class="mt-2">
                                                @endif
                                            </td>
                                            <td>{!! \Illuminate\Support\Str::words(strip_tags($sector->strDescription), 10, '...') !!}</td>
                                            <td>
                                                <form method="POST"
                                                    action="{{ route('admin.sectormaster.toggleStatus', $sector->strSlug) }}">
                                                    @csrf
                                                    <button
                                                        class="btn btn-sm {{ $sector->iStatus ? 'btn-success' : 'btn-warning' }}"
                                                        title="Toggle Status">
                                                        {{ $sector->iStatus ? 'Active' : 'Inactive' }}
                                                    </button>
                                                </form>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.sectormaster.edit', $sector->strSlug) }}"
                                                    class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                                <a href="{{ route('admin.subsectordetail.index', ['slug' => $sector->strSlug]) }}"
                                                    class="btn btn-sm btn-info" title="Manage Details">
                                                    <i class="fas fa-plus"></i>
                                                </a>
                                                <button class="btn btn-sm btn-danger deleteRecord"
                                                    data-id="{{ $sector->strSlug }}"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center mt-3">
                                {!! $sectors->links() !!}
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

        $('#bulkDelete').on('click', function() {
            var ids = $('.recordCheckbox:checked').map(function() {
                return $(this).val();
            }).get();

            if (ids.length > 0 && confirm('Are you sure you want to delete selected records?')) {
                $.ajax({
                    url: "{{ route('admin.sectormaster.bulk-delete') }}",
                    type: 'DELETE',
                    data: {
                        ids: ids,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        location.reload();
                    }
                });
            }
        });


        let deleteRoute = "{{ route('admin.sectormaster.destroy', ':id') }}";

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
