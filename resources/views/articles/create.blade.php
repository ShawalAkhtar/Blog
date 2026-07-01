@extends('layout.theme')
@section('content')
    <div class="main-container container-fluid">

        <!-- PAGE-HEADER -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Blog Post</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Blog Post</li>
                </ol>
            </div>
            <div class="ms-auto pageheader-btn">
                <a href="javascript:void(0);" class="btn btn-primary btn-icon text-white me-2">
                    <span>
                        <i class="fe fe-plus"></i>
                    </span> Add Account
                </a>
                <a href="javascript:void(0);" class="btn btn-success btn-icon text-white">
                    <span>
                        <i class="fe fe-log-in"></i>
                    </span> Export
                </a>
            </div>
        </div>
        <!-- PAGE-HEADER END -->

        <!-- ROW-1 OPEN -->
        <div class="row">
            <div class="col-xl-12">
                <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
                    <!-- Mandatory security token for Laravel POST requests -->
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Add New Post</div>
                        </div>

                        <div class="card-body">
                            <div class="row mb-4">
                                <label class="col-md-3 form-label">Post Title :</label>
                                <div class="">
                                    <input type="text" name="title" class="form-control" placeholder="Typing.....">
                                </div>
                            </div>
                            <div class="row mb-4">
                                <label class="col-md-3 form-label">Categories :</label>
                                <div class="mb-4">
                                    <select name="category_id" class="form-control form-select "
                                        data-bs-placeholder="Select Country" tabindex="-1" aria-hidden="true">
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <label class="col-md-3 form-label">Tags :</label>
                                <div class="mb-4">
                                    <select name="tags[]" multiple class="form-control form-select "
                                        data-bs-placeholder="Select Country" tabindex="-1" aria-hidden="true">
                                        @foreach ($tags as $tag)
                                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Row -->
                            <div class="row">
                                <label class="col-md-3 form-label mb-4">Post Description :</label>
                                <div class="mb-4 col-md-9">
                                    <textarea class="form-control" name="body" id="exampleFormControlTextarea1" rows="3"></textarea>
                                </div>
                            </div>
                            <!--End Row-->

                            <div class="form-group mb-0">
                                <label class="col-md-3 form-label mb-4">File Upload :</label>
                                <input class="form-control" name="image" type="file" id="formFile">
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Post</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
        <!-- ROW-1 CLOSED -->
    </div>
@endsection
