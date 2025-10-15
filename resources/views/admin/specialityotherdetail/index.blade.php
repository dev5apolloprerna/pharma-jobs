@extends('layouts.app')

@section('title', 'Other Details')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('common.alert')
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Other Details
                                <a href="{{ route('admin.specialityotherdetail.create', ['slug' => $specialty->strSlug]) }}" style="float: right;" class="btn btn-sm btn-primary">
                                    <i class="far fa-plus"></i> Add Sub Speciality
                                </a>
                            </h5>
                        </div>
                        <div class="card-body">
                            <button class="btn btn-danger btn-sm mb-2" id="bulkDelete">Delete All</button>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" id="selectAll"></th>
                                            <th>Title</th>
                                            <th>Photo</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($otherDetails as $detail)
                                            <tr>
                                                <td><input type="checkbox" class="recordCheckbox" value="{{ $detail->iOtherDetailId }}"></td>
                                                <td>{{ $detail->strTitle }}</td>
                                                <td>
                                                    <img src="{{ asset('/speciality_detail/' . $detail->strPhoto)  }}" width="50">
                                                    
                                                </td>
                                                <td>{!! \Illuminate\Support\Str::words(strip_tags($detail->strDescription), 20, '...') !!}</td>
                                                <td>
                                                    <form action="{{ route('admin.specialityotherdetail.toggleStatus', $detail->iOtherDetailId) }}" method="POST" style="display:inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm {{ $detail->iStatus ? 'btn-success' : 'btn-warning' }}">
                                                            {{ $detail->iStatus ? 'Active' : 'Inactive' }}
                                                        </button>
                                                    </form>


                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.specialityotherdetail.edit', [$detail->iOtherDetailId]) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                                    <button class="btn btn-sm btn-danger deleteRecord" data-id="{{ $detail->iOtherDetailId }}"><i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-center mt-3">
                                    {!! $otherDetails->links() !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('#selectAll').on('click', function() {
        $('.recordCheckbox').prop('checked', this.checked);
    });

     $('#bulkDelete').on('click', function () {
    let ids = $('.recordCheckbox:checked').map(function () {
        return $(this).val();
    }).get();

    if (ids.length > 0 && confirm('Are you sure?')) {
        $.ajax({
            url: "{{ route('admin.specialityotherdetail.bulk-delete', ['slug' => $specialty->strSlug]) }}",
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}',
                ids: ids
            },
            success: function (res) {
                location.reload();
            },
            error: function (err) {
                console.log(err.responseJSON);
                alert('Failed to delete.');
            }
        });
    }
});


let deleteRoute = "{{ route('admin.specialityotherdetail.destroy', ':id') }}";

    $('.deleteRecord').on('click', function() {
        if (confirm('Are you sure you want to delete this record?')) {
            let id  = $(this).data('id');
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
