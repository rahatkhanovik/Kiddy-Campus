@extends('layouts.app')

@section('title', 'Edit Category')

@section('body')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Edit Category</h4>

                    <div class="page-title-right">
                        <a href="{{ route('category') }}" class="btn btn-secondary btn-sm">
                            Back to Categories
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="name">
                                    Category Name <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $category->name) }}"
                                    required
                                >

                                @error('name')
                                <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="description">Description</label>

                                <input
                                    type="text"
                                    name="description"
                                    id="description"
                                    class="form-control @error('description') is-invalid @enderror"
                                    value="{{ old('description', $category->description) }}"
                                >

                                @error('description')
                                <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="image">Category Image</label>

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

                                @if ($category->image)
                                    <div class="mt-2">
                                        <p class="mb-1">Current Image:</p>
                                        <img
                                            src="{{ asset('storage/' . $category->image) }}"
                                            alt="Current Category Image"
                                            width="100"
                                        >
                                    </div>
                                @endif
                            </div>

                            <div class="form-group mb-3">
                                <label for="status">
                                    Status <span class="text-danger">*</span>
                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    class="form-control @error('status') is-invalid @enderror"
                                    required
                                >
                                    <option value="1" {{ old('status', $category->status) == '1' ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0" {{ old('status', $category->status) == '0' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>

                                @error('status')
                                <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Update Category
                            </button>

                            <a href="{{ route('category') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
