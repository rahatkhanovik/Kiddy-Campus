@extends('layouts.app')

@section('title', 'Product Attributes')

@section('body')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">
                            Product Attributes

                            <a href="{{ route('product.attribute.create') }}"
                               class="btn btn-success float-right">
                                <i class="mdi mdi-plus mr-1"></i> Add New
                            </a>
                        </h4>

                        @if ($message = Session::get('success'))
                            <div class="alert alert-success text-center">
                                {{ $message }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <table id="datatable-buttons"
                               class="table table-striped table-bordered dt-responsive nowrap"
                               style="width:100%">

                            <thead>
                            <tr>
                                <th style="width: 5%; text-align: center">#</th>
                                <th>ID</th>
                                <th>Attribute Name</th>
                                <th>Attribute Values</th>
                                <th class="text-center" style="width: 12%">Option</th>
                            </tr>
                            </thead>

                            <tbody>
                            @foreach($attributes as $attribute)
                                <tr>
                                    <td style="text-align: center; vertical-align: middle">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td style="vertical-align: middle">
                                        {{ $attribute->id }}
                                    </td>

                                    <td style="vertical-align: middle">
                                        {{ $attribute->name }}
                                    </td>

                                    <td style="vertical-align: middle">
                                        @foreach($attribute->values as $value)
                                            <span class="badge badge-info">
                                                    {{ $value->value }}
                                                </span>
                                        @endforeach
                                    </td>

                                    <td class="text-center" style="vertical-align: middle">

                                        <a href="{{ route('product.attribute.edit', $attribute->id) }}"
                                           class="btn btn-info btn-sm"
                                           title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <form action="{{ route('product.attribute.destroy', $attribute->id) }}"
                                              method="POST"
                                              style="display:inline">

                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="Delete"
                                                    onclick="return confirm('Are you sure you want to delete this attribute?')">

                                                <i class="fa fa-trash"></i>

                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                            </tbody>

                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
