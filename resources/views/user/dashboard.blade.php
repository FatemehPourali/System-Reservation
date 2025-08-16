@extends('layouts.layout')
@section('content')
    <style>
        html, body {
            overflow-y: hidden;
            height: 100%;
        }
    </style>
    <div class="dashboard-ecommerce">
        <div class="container-fluid dashboard-content">
            <!-- ============================================================== -->
            <!-- pageheader  -->
            <!-- ============================================================== -->
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="page-header">
                        <h2 class="pageheader-title"></h2>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- end pageheader  -->
            <!-- ============================================================== -->
            <div class="row" style="direction: rtl; text-align: right;">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="card">
                        <h4 class="card-header">لیست مشاوران</h4>
                        <div class="card-body">
                            <!-- ============================================================== -->
                            <!-- Filter -->
                            <!-- ============================================================== -->
                            <form action="{{ route('user.dashboard') }}" method="get" class="form" id="search-form">
                                <div class="mb-3">
                                    <div class="row align-items-end">
                                        <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 col-6 mb-2">
                                            <input id="name" autocomplete="off" placeholder="جستجوی نام "
                                                   class="form-control" value="{{ request('name') }}" name="name">
                                        </div>

                                        <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 col-6 mb-2">
                                            <input id="email" autocomplete="off" class="form-control"
                                                   placeholder="جستجوی ایمیل " value="{{ request('email') }}"
                                                   name="email">
                                        </div>

                                        <div class="col-xl-3 col-lg-2 col-md-6 col-sm-6 col-6 mb-2">
                                            <button type="submit"
                                                    class="btn px-3 btn-primary height flex align-items-center"
                                                    style="padding: 5.5px">جستجو
                                            </button>
                                            <button type="submit"
                                                    class="btn px-3 btn-primary height flex align-items-center"
                                                    style="padding: 5.5px" onclick="clearFilter()">پاک کردن جستجو
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <!-- ============================================================== -->
                            <!-- end Filter -->
                            <!-- ============================================================== -->
                            <!-- basic table  -->
                            <!-- ============================================================== -->
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered first">
                                    @if(count($consultants) > 0)
                                        <thead>
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>نام</th>
                                            <th>ایمیل</th>
                                            <th>عملیات</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($consultants as $consultant)
                                            <tr>
                                                <td class="text-center">
                                                    {{ $consultant->id }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $consultant->name }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $consultant->email }}
                                                </td>
                                                <td class="text-center" style="width: 40%">
                                                    <form action="{{ route("consultants.show" , $consultant->id) }}"
                                                          method="GET">
                                                        <button type="submit" class="btn bg-transparent text-primary">
                                                            زمان‌های آزاد رزرو
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    @else
                                        <thead>
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>نام</th>
                                            <th>ایمیل</th>
                                            <th>عملیات</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @include('partials.emptyTableView')
                                        </tbody>
                                    @endif
                                </table>
                            </div>
                            <!-- ============================================================== -->
                            <!-- end basic table  -->
                            <!-- ============================================================== -->
                        </div>
                        <div class="card-footer">
                            {{ $consultants->links("pagination::bootstrap-4") }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endsection
        @push('js')
            <script type="text/javascript" src="{{ asset('js/jquery-1.10.1.min.js') }}"></script>
            <script type="text/javascript" src="{{ asset('js/persianDatepicker.js') }}"></script>

            <script>
                function clearFilter() {
                    document.getElementById("name").value = '';
                    document.getElementById("email").value = '';
                }
            </script>
    @endpush
