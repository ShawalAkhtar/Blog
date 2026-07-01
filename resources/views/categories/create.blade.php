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
                <form action="{{ route('categories.store') }}" method="POST">
                    <!-- Mandatory security token for Laravel POST requests -->
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Add New Category</div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <label class="col-md-1 form-label">Category Title :</label>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="name" placeholder="Typing.....">
                                </div>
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
