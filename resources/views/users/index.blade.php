@extends('layouts.app')

@section('content')
    <div class="marquee-container">
    </div>
    <section class="booking-section" id="booking" aria-labelledby="booking-title">
        <h1 id="booking-title" style="color: white">จองโต๊ะและสั่งอาหารล่วงหน้า</h1>
        <div class="w3-light-grey w3-round-xlarge mb-3">
            <div class="w3-container w3-green w3-round-xlarge" style="width:33.34%">1/3</div>
        </div>
        <h5 id="booking-title" style="color: white" class="mb-5">จองง่ายและรวดเร็วเพียงแค่ 3 ขั้นตอนเท่านั้น !</h5>
        <h2 id="booking-title" style="color: white" class="mb-3">1. จองโต๊ะอาหาร</h2>
        <div class="availability-info">
            <div>
                <span class="status-icon status-standard"></span>
                <strong id="standard-table-count">โต๊ะทั่วไป: มี {{ $normal }} โต๊ะว่าง</strong>
            </div>
            <div>
                <span class="status-icon status-vip"></span>
                <strong id="vip-table-count">ห้อง VIP: มี {{ $vip }} ห้องว่าง</strong>
            </div>
        </div>
        <div class="card">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form id="booking-form" action="{{ route('app.booking.store') }}" method="POST">
                @csrf
                <div class="field">
                    <label for="name">ชื่อผู้จอง</label>
                    <input type="text" id="name" name="name" placeholder="ระบุชื่อสำหรับการจองโต๊ะ" required>
                </div>
                <div class="field">
                    <label for="date">วันที่</label>
                    <input type="date" id="date" name="date" value="{{ date('Y-m-d') }}" readonly>
                </div>
                <div class="field">
                    <label for="time">เวลา</label>
                    <select name="time" id="" required>
                        <option value="18:00">18:00 น.</option>
                        <option value="18:30">18:30 น.</option>
                        <option value="19:00">19:00 น.</option>
                        <option value="19:30">19:30 น.</option>
                        <option value="20:00">20:00 น.</option>
                        <option value="20:30">20:30 น.</option>
                    </select>
                </div>
                <div class="field">
                    <label for="phone">เบอร์ติดต่อ</label>
                    <input type="string" id="guests" name="phone" placeholder="xxx-xxxxxxx" required>
                </div>
                <div class="field">
                    <label for="order">การสั่งอาหาร</label>
                    <select id="order" name="order" required>
                        <option value="0">สั่งอาหารที่ร้าน</option>
                        <option value="1">สั่งอาหารล่วงหน้า</option>
                    </select>
                </div>
                <div class="field">
                    <label for="table-type">ประเภทโต๊ะ</label>
                    <select id="table-type" name="table_type" required>
                        <option value="ทั่วไป" data-price="0">โต๊ะทั่วไป</option>
                        <option value="vip" data-price="300">ห้อง VIP (+฿300)</option>
                    </select>
                </div>
                <button type="submit" class="btn-default">ยืนยันการจอง</button>
            </form>
        </div>
    </section>
@endsection
