@extends('layouts.app')

@section('title', isset($detail) ? 'Edit Service Detail' : 'Add Service Detail')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('common.alert')
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">{{ isset($detail) ? 'Edit' : 'Add' }} Service Detail for {{ $specialty->strSpecialtyName }}</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.specialityotherdetail.index', ['slug' => $specialty->strSlug]) }}" class="btn btn-sm btn-primary">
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
                            <form action="{{ isset($detail) ? route('admin.specialityotherdetail.update', ['iOtherDetailId' => $detail->iOtherDetailId]) : route('admin.specialityotherdetail.store', ['slug' => $specialty->strSlug]) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @if(isset($detail))
                                    @method('PUT')
                                @endif
                                
                                <div class="row mb-3">
                                    {{-- Title --}}
                                    <div class="col-md-6">
                                        <label for="strTitle" class="form-label">
                                            Title <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="strTitle" id="strTitle"
                                               value="{{ old('strTitle', $detail->strTitle ?? '') }}"
                                               class="form-control @error('strTitle') is-invalid @enderror">
                                        @error('strTitle')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Photo --}}
                                    <div class="col-md-6">
                                        <label for="strPhoto" class="form-label">Photo</label>
                                        <input type="file" name="strPhoto" id="strPhoto"
                                               class="form-control @error('strPhoto') is-invalid @enderror">
                                        @error('strPhoto')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @if(isset($detail->strPhoto))
                                            <img src="{{ asset('/speciality_detail/' . $detail->strPhoto) }}" width="100" class="mt-2">
                                        @endif
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div class="mb-3">
                                    <label for="strDescription" class="form-label">Description</label>
                                    <textarea name="strDescription" id="strDescription"
                                              class="form-control ckeditor @error('strDescription') is-invalid @enderror"
                                              rows="4">{{ old('strDescription', $detail->strDescription ?? '') }}</textarea>
                                    @error('strDescription')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Status --}}
                                <div class="mb-3">
                                    <label class="form-label">
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <select name="iStatus" class="form-select @error('iStatus') is-invalid @enderror">
                                        <option value="1" {{ old('iStatus', $detail->iStatus ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('iStatus', $detail->iStatus ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('iStatus')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Actions --}}
                                <button type="submit" class="btn btn-primary">
                                    {{ isset($detail) ? 'Update' : 'Save' }}
                                </button>
                                 @if(isset($detail))
                                <a href="{{ route('admin.specialityotherdetail.index', ['slug' => $specialty->strSlug]) }}" class="btn btn-danger">Cancel</a>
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