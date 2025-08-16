@extends('layouts.layout')
@push("style")
    <link rel="stylesheet" href="{{ asset('css/persianDatepicker-default.css') }}" />
@endpush
@section('content')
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
                        <div class="card-header card-header-primary d-flex justify-content-between align-items-center">
                            <h4 class="card-title">لیست رزرو های شما</h4>
                        </div>
                        <div class="card-body">
                            <!-- ============================================================== -->
                            <!-- Filter -->
                            <!-- ============================================================== -->

                            <form action="{{route('appointments.userAppointment')}}" method="get" class="form" id="search-form">
                                <div class="mb-3">
                                    <div class="row align-items-end">
                                        <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 col-6 mb-2">
                                            <label for="start_time">از تاریخ : </label>
                                            <input id="start_time" autocomplete="off" class="form-control date-inputmask  datepicker" name="start_time" value="{{old('start_time' , request('start_time'))}}" style="padding: 3px">
                                        </div>

                                        <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 col-6 mb-2">
                                            <label for="end_time">تا تاریخ : </label>
                                            <input id="end_time" autocomplete="off" class="form-control date-inputmask datepicker" name="end_time" value="{{old('end_time' , request('end_time'))}}" style="padding: 3px">
                                        </div>

                                        <div class="col-md-6 col-sm-6 mb-2">
                                            <button type="submit"
                                                    class="btn px-3 btn-primary height flex align-items-center"
                                                    style="padding: 5.5px" onclick="convertPersianToEnglishAndSubmit()">جستجو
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
                                    @if(count($appointments) > 0)
                                        <thead>
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>وضعیت</th>
                                            <th>زمان و تاریخ شروع</th>
                                            <th>تا</th>
                                            <th>عملیات</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($appointments as $appointment)
                                            <tr>
                                                <td class="text-center">
                                                    {{ $appointment->id }}
                                                </td>
                                                <td class="text-center">
                                                    {{ \App\Models\Appointment::AppointmentText[$appointment->status] ?? '' }}
                                                </td>
                                                <td class="text-center">
                                                    {{ Verta::instance($appointment->start_time)->format('H:i  - - - Y-m-d') }}
                                                </td>
                                                <td class="text-center">
                                                    {{ Verta::instance($appointment->end_time)->format('H:i') }}
                                                </td>
                                                <td class="text-center">
                                                    @if ($appointment->status == \App\Models\Appointment::Reserved)
                                                        <form method="post" action="{{ route('appointments.cancel', $appointment->id) }}">
                                                            @csrf
                                                            <button type="submit" onclick="return confirm('آیا از کنسلی جلسه خود مطمئن هستید؟')"
                                                                    class="btn btn-outline-danger btn-sm">لغو جلسه</button>
                                                        </form>
                                                    @else
                                                        - - - - - -
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    @else
                                        <thead>
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>وضعیت</th>
                                            <th>زمان و تاریخ شروع</th>
                                            <th>تا</th>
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
                            {{ $appointments->links("pagination::bootstrap-4") }}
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

                $(document).ready(function () {
                    $('.datepicker').persianDatepicker({
                        initialValue: false,
                        initialValueType: 'persian',
                        format: 'YYYY-MM-DD',
                    });
                });

                function convertPersianToEnglishAndSubmit() {
                    const startDateInput = document.getElementById('start_time');
                    const endDateInput = document.getElementById('end_time');

                    startDateInput.value = convertToEnglishDigits(startDateInput.value);
                    endDateInput.value = convertToEnglishDigits(endDateInput.value);

                    document.getElementById('search-form').submit();
                }

                function convertToEnglishDigits(input) {
                    const persianDigits = [/۰/g, /۱/g, /۲/g, /۳/g, /۴/g, /۵/g, /۶/g, /۷/g, /۸/g, /۹/g];
                    const englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

                    for (let i = 0; i < persianDigits.length; i++) {
                        input = input.replace(persianDigits[i], englishDigits[i]);
                    }

                    return input;
                }

                function clearFilter() {
                    document.getElementById("start_time").value = '';
                    document.getElementById("end_time").value = '';
                }
            </script>
    @endpush
