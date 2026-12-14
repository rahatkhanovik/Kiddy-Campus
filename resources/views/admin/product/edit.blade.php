@extends('layouts.app')

@section('title', 'Edit Product')

@section('body')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Edit Product</h4>
                    <div class="page-title-right">
                        <a href="{{ route('product') }}" class="btn btn-secondary btn-sm">Back to Products</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('product.update', ['id' => $products->id]) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            {{-- Category --}}
                            <div class="form-group mb-3">
                                <label for="category_id">Category</label>
                                <select name="category_id" id="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                                @if($products->category_id == $category->id) selected @endif>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Brand --}}
                            <div class="form-group mb-3">
                                <label for="brand_id">Brand</label>
                                <select name="brand_id" id="brand_id" class="form-control" required>
                                    <option value="">Select Brand</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}"
                                                @if($products->brand_id == $brand->id) selected @endif>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Product Name --}}
                            <div class="form-group mb-3">
                                <label for="name">Product Name</label>
                                <input type="text" name="name" id="name" class="form-control"
                                       value="{{ $products->name }}" required>
                            </div>

                            {{-- Description --}}
                            <div class="form-group mb-3">
                                <label for="description">Description</label>
                                <input type="text" name="description" id="description"
                                       class="form-control" value="{{ $products->description }}">
                            </div>

                            {{-- Product Image --}}
                            <div class="form-group mb-3">
                                <label for="image">Product Image</label>
                                <input type="file" name="image" id="image" class="form-control">

                                @if ($products->image)
                                    <img src="{{ asset($products->image) }}"
                                         alt="Current Image" width="100" class="mt-2">
                                @endif
                            </div>

                            {{-- Status --}}
                            <div class="form-group mb-3">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1" @if($products->status == '1') selected @endif>Active</option>
                                    <option value="0" @if($products->status == '0') selected @endif>Inactive</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Update Product</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
