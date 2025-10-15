@extends('layouts.app')

@section('title', ($mode === 'edit' ? 'Edit' : 'Add') . ' Blog')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            {{-- Alert Messages --}}
            @include('common.alert')

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">{{ $mode === 'edit' ? 'Edit' : 'Add' }} Blog</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.blogs.index') }}"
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

                            <form method="POST"
                                  action="{{ $mode === 'edit' ? route('admin.blogs.update', $blog->strSlug) : route('admin.blogs.store') }}"
                                  enctype="multipart/form-data">
                                @csrf
                                @if($mode === 'edit') @method('PUT') @endif

                                <div class="row">
                                    {{-- Title --}}
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Blog Title <span style="color:red;">*</span></label>
                                        <input type="text" name="strBlogTitle" value="{{ old('strBlogTitle', $blog->strBlogTitle) }}" class="form-control" placeholder="Enter blog title">
                                        @if($errors->has('strBlogTitle'))
                                            <span class="text-danger">
                                                {{ $errors->first('strBlogTitle') }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Image --}}
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Blog Image</label>
                                        <input type="file" name="strBlogImage" class="form-control">
                                        @if($errors->has('strBlogImage'))
                                            <span class="text-danger">
                                                {{ $errors->first('strBlogImage') }}
                                            </span>
                                        @endif
                                        @if($mode === 'edit' && $blog->strBlogImage)
                                            <div class="mt-2">
                                                <img src="{{ url('/blogs/'.$blog->strBlogImage) }}" style="height:70px;border-radius:8px;">
                                            </div>
                                        @endif
                                    </div>
                                     <div class="col-md-6 mb-4">
                                        <label class="form-label">Blog Date <span style="color:red;">*</span></label>
                                        <input type="date" name="blog_date" value="{{ old('blog_date', $blog->blog_date) }}" class="form-control" placeholder="Enter blog Date">
                                        @if($errors->has('blog_date'))
                                            <span class="text-danger">
                                                {{ $errors->first('blog_date') }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-md-12 mb-4">
                                        <label class="form-label">Blog Description <span style="color:red;">*</span></label>
                                        <textarea name="strBlogDescription" rows="6" class="form-control ckeditor" placeholder="Enter description">{{ old('strBlogDescription', $blog->strBlogDescription) }}</textarea>
                                        @if($errors->has('strBlogDescription'))
                                            <span class="text-danger">
                                                {{ $errors->first('strBlogDescription') }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-md-12 mb-4">
                                        <label class="form-label">Meta Title</label>
                                        <textarea name="metaTitle" rows="6" class="form-control ckeditor" placeholder="Enter description">{{ old('metaTitle', $blog->metaTitle) }}</textarea>
                                        @if($errors->has('metaTitle'))
                                            <span class="text-danger">
                                                {{ $errors->first('metaTitle') }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-md-12 mb-4">
                                        <label class="form-label">Meta Description</label>
                                        <textarea name="metaDescription" rows="6" class="form-control ckeditor" placeholder="Enter description">{{ old('metaDescription', $blog->metaDescription) }}</textarea>
                                        @if($errors->has('metaDescription'))
                                            <span class="text-danger">
                                                {{ $errors->first('metaDescription') }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Status --}}
                                    <div class="col-md-4 mb-4">
                                        <label class="form-label">Status <span style="color:red;">*</span></label>
                                        <select name="iStatus" class="form-control">
                                            <option value="1" {{ old('iStatus', $blog->iStatus ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('iStatus', $blog->iStatus ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @if($errors->has('iStatus'))
                                            <span class="text-danger">
                                                {{ $errors->first('iStatus') }}
                                            </span>
                                        @endif
                                    </div>

                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        {{ $mode === 'edit' ? 'Update' : 'Save' }}
                                    </button>
                                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-light ms-2">Cancel</a>
                                </div>
                            </form>

                            <p class="text-muted mt-3">
                                <small>Images are stored at <code>public_html/pharma_jobs/blogs</code>. Filenames are timestamp-based. On delete (single/bulk), files are unlinked from this folder.</small>
                            </p>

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