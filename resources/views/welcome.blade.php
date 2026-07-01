@extends('layout.theme')
@section('content')
    <div class="side-app">

        <!-- CONTAINER -->
        <div class="main-container container-fluid">

            <!-- PAGE-HEADER -->
            <div class="page-header">
                <div>
                    <h1 class="page-title">Blog</h1>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Pages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Blog</li>
                    </ol>
                </div>
                <div class="ms-auto pageheader-btn">
                    <a href="/login" class="btn btn-primary btn-icon text-white me-2">
                        <span>
                            <i class="fe fe-plus"></i>
                        </span> Sign In
                    </a>
                    <a href="/register" class="btn btn-success btn-icon text-white">
                        <span>
                            <i class="fe fe-log-in"></i>
                        </span> Register
                    </a>
                </div>
            </div>
            <!-- PAGE-HEADER END -->

            <!-- ROW-1 OPEN -->
            <div class="row row-cards ">
                <div class="col-md-4">
                    <div class="card">
                        <img class="card-img-top br-tr-7 br-tl-7" src="{{ asset('theme/images/media/19.jpg') }}"
                            alt="Card image cap">
                        <div class="card-header">
                            <h5 class="card-title">Blog title </h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Some quick example text to build on the card title and
                                make up the bulk of the card's content.</p>
                            <a href="javascript:void(0);" class="float-end">Read more <i
                                    class="fa fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>



            </div>
        </div>
    @endsection
