@extends('layouts.app')

@section('title', isset($detail) ? 'Edit sector Detail' : 'Add sector Detail')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('common.alert')
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">{{ isset($detail) ? 'Edit' : 'Add' }} sector Detail for {{ $sector->strSectorName }}</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.subsectordetail.index', ['slug' => $sector->strSlug]) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <form 
                                action="{{ isset($detail) 
                                    ? route('admin.subsectordetail.update', ['iSubSectorId' => $detail->iSubSectorId]) 
                                    : route('admin.subsectordetail.store', ['slug' => $sector->strSlug]) }}" 
                                method="POST" 
                                enctype="multipart/form-data"
                            >
                                @csrf
                                @if(isset($detail))
                                    @method('PUT')
                                @endif
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="strTitle" class="form-label">Title <span style="color:red">*</span></label>
                                        <input type="text" name="strTitle" class="form-control" 
                                            value="{{ old('strTitle', $detail->strTitle ?? '') }}">
                                        @if($errors->has('strTitle'))
                                            <span class="text-danger">{{ $errors->first('strTitle') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-6">
                                        <label for="strPhoto" class="form-label">Photo</label>
                                        <input type="file" name="strPhoto" class="form-control">
                                        @if($errors->has('strPhoto'))
                                            <span class="text-danger">{{ $errors->first('strPhoto') }}</span>
                                        @endif
                                        @if(isset($detail->strPhoto))
                                            <img src="{{ asset('/sector_detail/' . $detail->strPhoto) }}" width="100" class="mt-2">
                                        @endif
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="strDescription" class="form-label">Description</label>
                                    <textarea name="strDescription" class="form-control ckeditor" rows="4">{{ old('strDescription', $detail->strDescription ?? '') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="iStatus" class="form-select">
                                        <option value="1" {{ (old('iStatus', $detail->iStatus ?? 1) == 1) ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ (old('iStatus', $detail->iStatus ?? 1) == 0) ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary">{{ isset($detail) ? 'Update' : 'Save' }}</button>
                                 @if(isset($detail))
                                <a href="{{ route('admin.subsectordetail.index', ['slug' => $sector->strSlug]) }}" class="btn btn-danger">Cancel</a>
                                @else
                                <button type="reset" class="btn btn-danger">Clear</button>
                                @endif
                            </form>
                          </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="https://cdn.ckeditor.com/4.12.1/standard/ckeditor.js"></script>

@endsection