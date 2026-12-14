@extends('layouts.app')

@section('title', 'Create Product Attribute')

@section('body')
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title mb-4">Create Product Attribute</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('product.attribute.store') }}">
                    @csrf

                    <!-- Attribute Name -->
                    <div class="form-group row mb-4">
                        <label class="col-sm-3 col-form-label">
                            Attribute Name <span class="text-danger">*</span>
                        </label>

                        <div class="col-sm-9">
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control"
                                placeholder="Example: Size, Color, Material"
                                required
                            >
                        </div>
                    </div>

                    <!-- Attribute Values -->
                    <div class="form-group row mb-4">
                        <label class="col-sm-3 col-form-label">
                            Attribute Values <span class="text-danger">*</span>
                        </label>

                        <div class="col-sm-9">

                            <div id="attribute-values">

                                @if(old('values'))
                                    @foreach(old('values') as $value)
                                        <div class="input-group mb-2 value-row">
                                            <input
                                                type="text"
                                                name="values[]"
                                                value="{{ $value }}"
                                                class="form-control"
                                                placeholder="Enter value"
                                                required
                                            >

                                            <div class="input-group-append">
                                                <button type="button"
                                                        class="btn btn-danger remove-value">
                                                    Remove
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="input-group mb-2 value-row">
                                        <input
                                            type="text"
                                            name="values[]"
                                            class="form-control"
                                            placeholder="Enter value (Example: S)"
                                            required
                                        >

                                        <div class="input-group-append">
                                            <button type="button"
                                                    class="btn btn-danger remove-value">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                @endif

                            </div>

                            <button type="button"
                                    id="add-value"
                                    class="btn btn-success btn-sm mt-2">
                                <i class="mdi mdi-plus"></i> Add Another Value
                            </button>

                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="form-group row justify-content-end">
                        <div class="col-sm-9">
                            <a href="{{ route('product.attribute') }}"
                               class="btn btn-danger">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Save Attribute
                            </button>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- Add / Remove Value Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const container = document.getElementById('attribute-values');
            const addButton = document.getElementById('add-value');

            addButton.addEventListener('click', function () {

                const newRow = document.createElement('div');

                newRow.className = 'input-group mb-2 value-row';

                newRow.innerHTML = `
                    <input
                        type="text"
                        name="values[]"
                        class="form-control"
                        placeholder="Enter value"
                        required
                    >

                    <div class="input-group-append">
                        <button type="button"
                                class="btn btn-danger remove-value">
                            Remove
                        </button>
                    </div>
                `;

                container.appendChild(newRow);
            });

            container.addEventListener('click', function (event) {

                if (event.target.classList.contains('remove-value')) {

                    const rows = container.querySelectorAll('.value-row');

                    if (rows.length > 1) {
                        event.target.closest('.value-row').remove();
                    } else {
                        alert('At least one value is required.');
                    }

                }

            });

        });
    </script>

@endsection
