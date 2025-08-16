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
                        <h2 class="page-header-title text-right">رزرو جلسه</h2>
                        <div class="page-breadcrumb">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" class="breadcrumb-link"></a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('consultants.show' , $consultant->id) }}" class="breadcrumb-link"> صفحه ی مشاور {{ $consultant->name }}</a></li>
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
                        <h3 class="card-header text-right">رزرو جلسه</h3>
                        <form id="form" action="{{ route('appointments.book') }}" method="post" enctype="multipart/form-data">
                            <div class="card-body">
                                @csrf

                                <div class="form-group row mb-3">
                                    <div class="col-1">
                                        <label class=" text-right">رزرو تمامیه جلسات در بازه‌ٔ‌ یک‌ ساعته است.</label>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-5">
                                        <label for="consultant" class="col-3 col-lg-2 col-form-label text-right">نام مشاور : </label>
                                        <input name="consultant_id" type="hidden" value="{{ $consultant->id }}">
                                        <input id="consultant" name="consultant" type="text" class="form-control text-left" value="{{ $consultant->name }}" disabled>
                                        @error('consultant')
                                        <small class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </small>
                                        @enderror
                                    </div>

                                    <div class="col-5">
                                        <label for="user" class="col-3 col-lg-2 col-form-label text-right">نام کاربری : </label>
                                        <input name="user_id" type="hidden" value="{{ auth()->user()->id }}">
                                        <input id="user" name="user" type="text" class="form-control text-left" value="{{ auth()->user()->name }}" disabled>
                                        @error('user')
                                        <small class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-5">
                                        <label for="start_date" class="col-3 col-lg-2 col-form-label text-right">تاریخ رزرو : </label>
                                        <input id="start_date" name="start_date" type="text" class="form-control date-inputmask datepicker p-2 text-left"
                                               autocomplete="off" placeholder="1404/10/21" value="{{old("start_date") }}" required>
                                        @error('start_date')
                                        <small class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </small>
                                        @enderror
                                    </div>

                                    <div class="col-5">
                                        <label for="time" class="col-3 col-lg-2 col-form-label text-right"> ساعت رزرو : </label>
                                        <input id="time" name="start_time" type="text" class="form-control timepicker p-2 text-left"
                                               autocomplete="off" placeholder="12:00" value="{{old("start_time") }}" required>
                                        @error('start_time')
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
                                        <button type="submit" class="btn btn-primary btn-sm">رزرو جلسه</button>
                                        <a href="{{ route('consultants.show' , $consultant->id) }}" class="btn btn-outline-danger btn-sm">بازگشت</a>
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

        $(document).ready(function () {
            $('.datepicker').persianDatepicker({
                initialValue: false,
                initialValueType: 'persian',
                format: 'YYYY-MM-DD',
            });
        });


        $(document).ready(function(){
            $('#time').timepicker({
                timeFormat: 'HH:mm',
                interval: 15,
                minTime: '08:00',
                maxTime: '22:00',
                defaultTime: '08:00',
                startTime: '08:00',
                dynamic: false,
                dropdown: true,
                scrollbar: true
            });
        });

        function convertToEnglishDigits(input) {
            const persianDigits = [/۰/g, /۱/g, /۲/g, /۳/g, /۴/g, /۵/g, /۶/g, /۷/g, /۸/g, /۹/g];
            const englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

            for (let i = 0; i < persianDigits.length; i++) {
                input = input.replace(persianDigits[i], englishDigits[i]);
            }

            return input;
        }

        function clearPlaceholder(inputElement) {
            inputElement.placeholder = "";
        }

    </script>
@endpush
