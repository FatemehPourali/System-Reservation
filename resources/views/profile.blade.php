@extends('layouts.layout')
@push("style")
    <link rel="stylesheet" href="{{ asset('css/persianDatepicker-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/jquery.timepicker.min.css') }}">
@endpush
@section('content')
    <div class="dashboard-ecommerce">
        <div class="container-fluid dashboard-content">
            <!-- ============================================================== -->
            <!-- pageheader -->
            <!-- ============================================================== -->
            <div class="row" style="direction: rtl; text-align: right;">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="page-header">
                        <h3 class="page-header-title text-right">صفحه‌ی پروفایل شما</h3>
                        <div class="page-breadcrumb">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#" class="breadcrumb-link"></a></li>
                                    <li class="breadcrumb-item"><a href="#" class="breadcrumb-link"></a></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- end pageheader -->
            <!-- ============================================================== -->
            <div class="row" style="direction: rtl; text-align: right;">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="card">
                        <h3 class="card-header text-right"></h3>
                        <form id="form" action="{{ route('update.profile') }}" method="post" enctype="multipart/form-data">
                            <div class="card-body">
                                @csrf

                                <div class="row mb-3 mt-5">
                                    <div class="col-md-5">
                                        <label for="name" class="form-label text-right">نام : </label>
                                        <input id="name" name="name" type="text" class="form-control text-left" value="{{ auth()->user()->name }}">
                                        @error('name')
                                        <small class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </small>
                                        @enderror
                                    </div>

                                    <div class="col-md-5">
                                        <label for="email" class="form-label text-right">آدرس ایمیل : </label>
                                        <input id="email" name="email" type="text" class="form-control text-left" value="{{ auth()->user()->email }}">
                                        @error('email')
                                        <small class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </small>
                                        @enderror
                                    </div>

                                </div>
                                <div class="row mb-5">
                                    <div class="col-md-5">
                                        <label for="role_id" class="form-label text-right">در نقش : </label>
                                        <input id="role_id" name="role_id" type="text" class="form-control text-left" disabled value="{{ \App\Models\User::RoleTypeText[auth()->user()->role_id] ?? '' }}">
                                        @error('role_id')
                                        <small class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </small>
                                        @enderror
                                    </div>

                                    <div class="col-md-5">
                                        <label for="password" class="form-label text-right">تغییر رمزعبور : </label>
                                        <input id="password" name="password" onclick="clearPlaceholder(this)" type="text" class="form-control text-left" placeholder="* * * *">
                                        @error('password')
                                        <small class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="form-group row text-right">
                                    <div class="col col-sm-9 col-lg-11 offset-sm-1 offset-lg-0">
                                        <button type="submit" class="btn btn-primary btn-sm">ویرایش پروفایل</button>
                                        <a href="{{ route('home') }}" class="btn btn-outline-danger btn-sm">بازگشت</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script type="text/javascript" src="{{ asset('js/jquery-1.10.1.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/persianDatepicker.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/jquery.timepicker.min.js') }}"></script>

    <script>
        function clearPlaceholder(inputElement) {
            inputElement.placeholder = "";
        }
    </script>
@endpush
