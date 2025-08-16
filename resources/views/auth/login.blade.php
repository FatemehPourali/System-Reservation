@extends('layouts.app')

@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 50vh;">
        <div class="row w-100 justify-content-center">
        <div class="col-md-8 ">
            <div class="card" style="direction: rtl">
                <div class="card-header" style="background-color: #f2f2f8">{{ __('ورود') }}</div>

                <div class="card-body align-items-center">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="p-5">
                            <div class="row mb-3">
                                <label for="email" class="col-md-3 col-form-label text-md-end">{{ __('آدرس ایمیل') }}</label>

                                <div class="col-md-7">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-5">
                                <label for="password" class="col-md-3 col-form-label text-md-end">{{ __('رمز') }}</label>

                                <div class="col-md-7">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-10 offset-md-10">
                                    <div class="pr-5">
                                        <label class="form-check-label" for="remember">
                                            {{ __('مرا به خاطر بسپار') }}
                                        </label>
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-10 offset-md-10">
                                    <button type="submit" class="btn p mb-0t-0 pl-2 pr-2 btn-primary text-center">
                                        {{ __('ورود') }}
                                    </button>

                                    @if (Route::has('password.request'))
                                        <a class="btn btn-link" href="{{ route('password.request') }}">
                                            {{ __('فراموشی رمزعبور') }}
                                        </a>
                                    @endif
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
