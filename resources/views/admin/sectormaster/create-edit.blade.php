@extends('layouts.app')

@section('title', isset($sector) ? 'Edit Sector' : 'Add Sector')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                @include('common.alert')
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">{{ isset($sector) ? 'Edit' : 'Add' }} Sector</h4>
                            <div class="page-title-right">
                                <a href="{{ route('admin.sectormaster.index') }}" class="btn btn-sm btn-primary">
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
                                    action="{{ isset($sector) ? route('admin.sectormaster.update', $sector->strSlug) : route('admin.sectormaster.store') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @if (isset($sector))
                                        @method('PUT')
                                    @endif
                                    <div class="mb-3">
                                        <label>Sequence No <span style="color:red">*</span></label>
                                        <input type="text" name="sequence_no" class="form-control"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                            maxlength="3" value="{{ old('sequence_no', $sector->sequence_no ?? '') }}">
                                        @if ($errors->has('sequence_no'))
                                            <span class="text-danger">{{ $errors->first('sequence_no') }}</span>
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label>Sector Name <span style="color:red">*</span></label>
                                        <input type="text" name="strSectorName" class="form-control"
                                            value="{{ old('strSectorName', $sector->strSectorName ?? '') }}">
                                        @if ($errors->has('strSectorName'))
                                            <span class="text-danger">{{ $errors->first('strSectorName') }}</span>
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label>H1 Tag</label>
                                        <input type="text" name="strH1Tag" class="form-control"
                                            value="{{ old('strH1Tag', $sector->strH1Tag ?? '') }}">
                                    </div>
                                    <div class="mb-3">
                                        <label>Photo</label>
                                        <input type="file" name="strPhoto" class="form-control">
                                        @if (isset($sector->strPhoto))
                                            <img src="{{ asset('/sector/' . $sector->strPhoto) }}" width="100">
                                        @endif
                                    </div>
                                    {{-- Icon --}}
                                    <div class="mb-3">
                                        <label class="form-label">Icon</label>
                                        <input type="file" name="strIcon"
                                            class="form-control @error('strIcon') is-invalid @enderror">
                                        @error('strIcon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        @if (!empty($sector->strIcon))
                                            <img src="{{ asset('/sector/icons/' . $sector->strIcon) }}" alt="Icon"
                                                width="40" height="40" class="mt-2">
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label>Description</label>
                                        <textarea name="strDescription" class="form-control ckeditor">{{ old('strDescription', $sector->strDescription ?? '') }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label>Status</label>
                                        <select name="iStatus" class="form-control">
                                            <option value="1"
                                                {{ old('iStatus', $sector->iStatus ?? '') == 1 ? 'selected' : '' }}>
                                                Active</option>
                                            <option value="0"
                                                {{ old('iStatus', $sector->iStatus ?? '') == 0 ? 'selected' : '' }}>
                                                Inactive</option>
                                        </select>
                                    </div>

                                    <button type="submit"
                                        class="btn btn-primary">{{ isset($sector) ? 'Update' : 'Save' }}</button>
                                    @if (isset($sector))
                                        <a href="{{ route('admin.sectormaster.index') }}" class="btn btn-danger">Cancel</a>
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
