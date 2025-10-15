@extends('layouts.app')

@section('title', isset($team) ? 'Edit Team Member' : 'Add Team Member')

@section('content')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            {{-- Alert Messages --}}
            @include('common.alert')

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">{{ isset($team) ? 'Edit Team Member' : 'Add Team Member' }}</h4>
                        <div class="page-title-right">
                            <a href="{{ route('our_team.index') }}"
                                class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ isset($team) ? route('our_team.update', $team->slug) : route('our_team.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @if(isset($team))
                                    @method('PUT')
                                @endif

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Name <span style="color:red;">*</span></label>
                                        <input type="text" name="strName" class="form-control" value="{{ old('strName', $team->strName ?? '') }}">
                                        @if($errors->has('strName'))
                                            <span class="text-danger">{{ $errors->first('strName') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Designation <span style="color:red;">*</span></label>
                                        <input type="text" name="strDesignation" class="form-control" value="{{ old('strDesignation', $team->strDesignation ?? '') }}">
                                        @if($errors->has('strDesignation'))
                                            <span class="text-danger">{{ $errors->first('strDesignation') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-12 mb-4">
                                        <label class="form-label">Description</label>
                                        <textarea name="strDescription" class="form-control ckeditor">{{ old('strDescription', $team->strDescription ?? '') }}</textarea>
                                        @if($errors->has('strDescription'))
                                            <span class="text-danger">{{ $errors->first('strDescription') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Photo</label>
                                        <input type="file" name="strPhoto" class="form-control">
                                        @if(isset($team->strPhoto))
                                            <img src="{{ asset('/our_team/' . $team->strPhoto) }}" alt="" width="80" class="mt-2">
                                        @endif
                                        @if($errors->has('strPhoto'))
                                            <span class="text-danger">{{ $errors->first('strPhoto') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Status <span style="color:red;">*</span></label>
                                        <select name="iStatus" class="form-control">
                                            <option value="1" {{ old('iStatus', $team->iStatus ?? '') == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('iStatus', $team->iStatus ?? '') == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @if($errors->has('iStatus'))
                                            <span class="text-danger">{{ $errors->first('iStatus') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-success">{{ isset($team) ? 'Update' : 'Save' }}
                                    </button>
                                    @if(!isset($team))
                                    <button type="reset" class="btn btn-light">{{ 'Clear' }}</button>
                                    @else
                                    <a href="{{ route('our_team.index') }}" class="btn btn-light">{{ 'Cancel' }}</a>
                                    @endif
                                </div>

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