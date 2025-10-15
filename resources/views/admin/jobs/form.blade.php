@extends('layouts.app')

@section('title', ($mode === 'edit' ? 'Edit' : 'Add') . ' Job')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            {{-- Alert Messages --}}
            @include('common.alert')

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">{{ $mode === 'edit' ? 'Edit' : 'Add' }} Job</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.jobs.index') }}"
                               class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Card --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">

                            <form method="POST"
                                  action="{{ $mode === 'edit'
                                        ? route('admin.jobs.update', $job->job_id)
                                        : route('admin.jobs.store') }}">
                                @csrf
                                @if($mode === 'edit') @method('PUT') @endif

                                <div class="row">
                                    {{-- Job Title --}}
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Job Title <span style="color:red;">*</span></label>
                                        <input type="text" name="job_title"
                                               value="{{ old('job_title', $job->job_title ?? '') }}"
                                               class="form-control" placeholder="Enter job title">
                                        @if($errors->has('job_title'))
                                            <span class="text-danger">{{ $errors->first('job_title') }}</span>
                                        @endif
                                    </div>

                                    {{-- Location --}}
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Location <span style="color:red;">*</span></label>
                                        <input type="text" name="location"
                                               value="{{ old('location', $job->location ?? '') }}"
                                               class="form-control" placeholder="Enter location">
                                        @if($errors->has('location'))
                                            <span class="text-danger">{{ $errors->first('location') }}</span>
                                        @endif
                                    </div>

                                    {{-- Sector --}}
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Sector <span style="color:red;">*</span></label>
                                        <select name="sector_id" class="form-control">
                                            <option value="">-- Select Sector --</option>
                                            @foreach($sectors as $s)
                                                <option value="{{ $s->iSectorId }}"
                                                    {{ (string)old('sector_id', $job->sector_id ?? '') === (string)$s->iSectorId ? 'selected' : '' }}>
                                                    {{ $s->strSectorName }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if($errors->has('sector_id'))
                                            <span class="text-danger">{{ $errors->first('sector_id') }}</span>
                                        @endif
                                    </div>

                                     {{-- Function --}}
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Function <span style="color:red;">*</span></label>
                                        <select name="function_id" class="form-control">
                                            <option value="">-- Select Function --</option>
                                            @foreach($function as $f)
                                                <option value="{{ $f->functionId }}"
                                                    {{ (string)old('function_id', $job->function_id ?? '') === (string)$f->functionId  ? 'selected' : '' }}>
                                                    {{ $f->functionName }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if($errors->has('function_id'))
                                            <span class="text-danger">{{ $errors->first('function_id') }}</span>
                                        @endif
                                    </div>


                                    {{-- Salary Range --}}
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Salary Range <span style="color:red;">*</span></label>
                                        <input type="text" name="salary_range"
                                               value="{{ old('salary_range', $job->salary_range ?? '') }}"
                                               class="form-control"
                                               placeholder="e.g. ₹6–8 LPA / ₹50,000–₹70,000 per month">
                                        @if($errors->has('salary_range'))
                                            <span class="text-danger">{{ $errors->first('salary_range') }}</span>
                                        @endif
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-md-12 mb-4">
                                        <label class="form-label">Job Description <span style="color:red;">*</span></label>
                                        <textarea name="job_description" rows="6"
                                                  class="form-control ckeditor"
                                                  placeholder="Enter description">{{ old('job_description', $job->job_description ?? '') }}</textarea>
                                        @if($errors->has('job_description'))
                                            <span class="text-danger">{{ $errors->first('job_description') }}</span>
                                        @endif
                                    </div>

                                    {{-- Status --}}
                                    <div class="col-md-4 mb-4">
                                        <label class="form-label">Status <span style="color:red;">*</span></label>
                                        <select name="iStatus" class="form-control">
                                            <option value="1" {{ old('iStatus', $job->iStatus ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('iStatus', $job->iStatus ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @if($errors->has('iStatus'))
                                            <span class="text-danger">{{ $errors->first('iStatus') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        {{ $mode === 'edit' ? 'Update' : 'Save' }}
                                    </button>
                                    <a href="{{ route('admin.jobs.index') }}" class="btn btn-light ms-2">Cancel</a>
                                </div>
                            </form>

                            <!--<p class="text-muted mt-3">
                                <small>
                                    Records are soft-deleted via <code>isDelete</code>. Use Bulk Delete on listing to remove multiple jobs.
                                </small>
                            </p>-->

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
