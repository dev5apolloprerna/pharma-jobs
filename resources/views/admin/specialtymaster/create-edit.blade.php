@extends('layouts.app')

@section('title', isset($specialty) ? 'Edit Service' : 'Add Specialty')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('common.alert')
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">{{ isset($specialty) ? 'Edit' : 'Add' }} Service</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.specialtymaster.index') }}" class="btn btn-sm btn-primary">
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
                           <form action="{{ isset($specialty) ? route('admin.specialtymaster.update', $specialty->strSlug) : route('admin.specialtymaster.store') }}" 
                                  method="POST" enctype="multipart/form-data">
                                @csrf
                                @if(isset($specialty))
                                    @method('PUT')
                                @endif

                                {{-- Specialty Name --}}
                                <div class="mb-3">
                                    <label class="form-label">
                                        Service Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="strSpecialtyName" 
                                           value="{{ old('strSpecialtyName', $specialty->strSpecialtyName ?? '') }}"
                                           class="form-control @error('strSpecialtyName') is-invalid @enderror">
                                    @error('strSpecialtyName')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- H1 Tag --}}
                                <div class="mb-3">
                                    <label class="form-label">H1 Tag</label>
                                    <input type="text" name="strH1Tag"
                                           value="{{ old('strH1Tag', $specialty->strH1Tag ?? '') }}"
                                           class="form-control @error('strH1Tag') is-invalid @enderror">
                                    @error('strH1Tag')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Photo --}}
                                <div class="mb-3">
                                    <label class="form-label">Photo</label>
                                    <input type="file" name="strPhoto" 
                                           class="form-control @error('strPhoto') is-invalid @enderror">
                                    @error('strPhoto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    @if(isset($specialty->strPhoto))
                                        <img src="{{ asset('/speciality/' . $specialty->strPhoto) }}" width="100" class="mt-2">
                                    @endif
                                </div>

                                 
                                {{-- Description --}}
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="strDescription" 
                                              class="form-control ckeditor @error('strDescription') is-invalid @enderror">{{ old('strDescription', $specialty->strDescription ?? '') }}</textarea>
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
                                        <option value="1" {{ old('iStatus', $specialty->iStatus ?? '') == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('iStatus', $specialty->iStatus ?? '') == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('iStatus')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Actions --}}
                                <button type="submit" class="btn btn-primary">
                                    {{ isset($specialty) ? 'Update' : 'Save' }}
                                </button>
                                @if(isset($speciality))
                                <a href="{{ route('admin.specialtymaster.index') }}" class="btn btn-danger">Cancel</a>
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