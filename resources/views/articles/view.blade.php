@extends('layout.theme')
@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="row">
        <div class="col-12 col-sm-12">
            <div class="card ">
                <div class="card-header">
                    <h3 class="card-title mb-0">Product Sales</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <div id="data-table_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                            <div class="row">
                                <div class="col-sm-12 col-md-6">
                                    <div class="dataTables_length" id="data-table_length"><label>Show <select
                                                name="data-table_length" aria-controls="data-table"
                                                class="form-select form-select-sm select2 select2-hidden-accessible"
                                                tabindex="-1" aria-hidden="true">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                            </select><span class="select2 select2-container select2-container--default"
                                                dir="ltr" style="width: 60px;"><span class="selection"><span
                                                        class="select2-selection select2-selection--single" role="combobox"
                                                        aria-haspopup="true" aria-expanded="false" tabindex="0"
                                                        aria-labelledby="select2-data-table_length-d2-container"><span
                                                            class="select2-selection__rendered"
                                                            id="select2-data-table_length-d2-container"
                                                            title="10">10</span><span class="select2-selection__arrow"
                                                            role="presentation"><b
                                                                role="presentation"></b></span></span></span><span
                                                    class="dropdown-wrapper" aria-hidden="true"></span></span>
                                            entries</label></div>
                                </div>
                                <div class="col-sm-12 col-md-6">
                                    <div id="data-table_filter" class="dataTables_filter"><label><input type="search"
                                                class="form-control form-control-sm" placeholder="Search..."
                                                aria-controls="data-table"></label></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <table id="data-table" class="table table-bordered text-nowrap mb-0 dataTable no-footer"
                                        role="grid" aria-describedby="data-table_info">
                                        <thead class="border-top">
                                            <tr role="row">
                                                <th class="bg-transparent border-bottom-0 w-5 sorting sorting_asc"
                                                    tabindex="0" aria-controls="data-table" rowspan="1" colspan="1"
                                                    aria-sort="ascending"
                                                    aria-label="S.no: activate to sort column descending"
                                                    style="width: 31.95px;">S.no</th>
                                                <th class="bg-transparent border-bottom-0 sorting" tabindex="0"
                                                    aria-controls="data-table" rowspan="1" colspan="1"
                                                    aria-label="Name: activate to sort column ascending"
                                                    style="width: 323px;">Name</th>
                                                <th class="bg-transparent border-bottom-0 sorting" tabindex="0"
                                                    aria-controls="data-table" rowspan="1" colspan="1"
                                                    aria-label="Name: activate to sort column ascending"
                                                    style="width: 323px;">Category</th>
                                                <th class="bg-transparent border-bottom-0 sorting" tabindex="0"
                                                    aria-controls="data-table" rowspan="1" colspan="1"
                                                    aria-label="Name: activate to sort column ascending"
                                                    style="width: 323px;">Tags</th>
                                                <th class="bg-transparent border-bottom-0 sorting" tabindex="0"
                                                    aria-controls="data-table" rowspan="1" colspan="1"
                                                    aria-label="Action: activate to sort column ascending"
                                                    style="width: 153.363px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>







                                            @foreach ($articles as $article)
                                                <tr class="border-bottom odd">
                                                    <td class="text-muted fs-15 fw-semibold text-center sorting_1">01.</td>
                                                    <td>
                                                        <div class="d-flex">
                                                            <div class="ms-2 mt-0 mt-sm-2 d-block">
                                                                <h6 class="mb-0 fs-14 fw-semibold">{{ $article->title }}
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex">
                                                            <div class="ms-2 mt-0 mt-sm-2 d-block">
                                                                <h6 class="mb-0 fs-14 fw-semibold">
                                                                    {{ $article->category->name }}
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex">
                                                            <div class="ms-2 mt-0 mt-sm-2 d-block">
                                                                <h6 class="mb-0 fs-14 fw-semibold">
                                                                    @foreach ($article->tags as $tag)
                                                                        {{ $tag->name }}
                                                                    @endforeach
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </td>

                                                    <td class="">
                                                        <a href="{{ route('articles.edit', $article->id) }}"
                                                            class="btn btn-primary btn-sm rounded-11 me-2"
                                                            data-bs-toggle="tooltip" data-bs-original-title="Edit"><i><svg
                                                                    class="table-edit" xmlns="http://www.w3.org/2000/svg"
                                                                    height="20" viewBox="0 0 24 24" width="16">
                                                                    <path d="M0 0h24v24H0V0z" fill="none"></path>
                                                                    <path
                                                                        d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM5.92 19H5v-.92l9.06-9.06.92.92L5.92 19zM20.71 5.63l-2.34-2.34c-.2-.2-.45-.29-.71-.29s-.51.1-.7.29l-1.83 1.83 3.75 3.75 1.83-1.83c.39-.39.39-1.02 0-1.41z">
                                                                    </path>
                                                                </svg></i></a>
                                                        <form action="{{ route('articles.destroy', $article->id) }}"
                                                            method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-danger btn-sm rounded-11"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-original-title="Delete"><i><svg
                                                                        class="table-delete"
                                                                        xmlns="http://www.w3.org/2000/svg" height="20"
                                                                        viewBox="0 0 24 24" width="16">
                                                                        <path d="M0 0h24v24H0V0z" fill="none"></path>
                                                                        <path
                                                                            d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM8 9h8v10H8V9zm7.5-5l-1-1h-5l-1 1H5v2h14V4h-3.5z">
                                                                        </path>
                                                                    </svg></i></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach


                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 col-md-5">
                                    <div class="dataTables_info" id="data-table_info" role="status" aria-live="polite">
                                        Showing 1 to 8 of 8 entries</div>
                                </div>
                                <div class="col-sm-12 col-md-7">
                                    <div class="dataTables_paginate paging_simple_numbers" id="data-table_paginate">
                                        <ul class="pagination">
                                            <li class="paginate_button page-item previous disabled"
                                                id="data-table_previous"><a href="#" aria-controls="data-table"
                                                    data-dt-idx="0" tabindex="0" class="page-link">Previous</a></li>
                                            <li class="paginate_button page-item active"><a href="#"
                                                    aria-controls="data-table" data-dt-idx="1" tabindex="0"
                                                    class="page-link">1</a></li>
                                            <li class="paginate_button page-item next disabled" id="data-table_next"><a
                                                    href="#" aria-controls="data-table" data-dt-idx="2"
                                                    tabindex="0" class="page-link">Next</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- COL END -->
    </div>
@endsection
