@extends('layouts.app')

@section('title')
    Category
@endsection

@section('body')
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Create Category</h4>

                <form method="POST" action="{{ route('category.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group row mb-4">
                        <label for="name" class="col-sm-3 col-form-label">
                            Category Name <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                required
                            >

                            @error('name')
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-4">
                        <label for="description" class="col-sm-3 col-form-label">
                            Description
                        </label>
                        <div class="col-sm-9">
                            <input
                                type="text"
                                name="description"
                                id="description"
                                value="{{ old('description') }}"
                                class="form-control @error('description') is-invalid @enderror"
                            >

                            @error('description')
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-4">
                        <label for="image" class="col-sm-3 col-form-label">
                            Category Image
                        </label>
                        <div class="col-sm-9">
                            <input
                                type="file"
                                name="image"
                                id="image"
                                accept="image/*"
                                class="form-control @error('image') is-invalid @enderror"
                            >

                            @error('image')
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row justify-content-end">
                        <div class="col-sm-9">
                            <a class="btn btn-danger" href="{{ route('category') }}">Cancel</a>
                            <button type="submit" class="btn btn-primary w-md">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
