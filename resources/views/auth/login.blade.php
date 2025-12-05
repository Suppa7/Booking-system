@extends('layouts.login')

@section('content')
<div class="gate__wrap ">
    <div class="card">
        <div class="brand">
            <div class="brand__logo" aria-hidden="true"></div>
            <div>
                <h1 id="login-title">ยินดีต้อนรับสู่ <span style="color:var(--accent)">ครัวคุณบีม</span></h1>
                <div class="muted">ร้านอาหาร & จองอาหารออนไลน์ </div>
            </div>
        </div>

        <form action="{{ route('login') }}" id="login-form" autocomplete="on" method="POST">
            @csrf
                <div class="field">
                    <label for="email">อีเมล</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus />
                     @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="field">
                    <label for="password">รหัสผ่าน</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required />
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="row">
                    <label class="checkbox">
                        <input  type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}/> จำฉันไว้</label>
                    <a href="{{ route('password.request') }}" class="muted">ลืมรหัสผ่าน?</a>
                </div>
                <button type="submit" class="btn" aria-label="เข้าสู่ระบบ">เข้าสู่ระบบ</button>
        </form>
    </div>
</div>
@endsection