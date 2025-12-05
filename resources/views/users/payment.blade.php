@extends('layouts.app')

@section('content')
    <div class="marquee-container">
    </div>
    <section class="booking-section" id="booking" aria-labelledby="booking-title">
            <h1 id="booking-title" style="color: white" class="mb-2">จองโต๊ะและสั่งอาหารล่วงหน้า</h1>
            <div class="w3-light-grey w3-round-xlarge mb-3">
                <div class="w3-container w3-green w3-round-xlarge" style="width:100%">3/3</div>
            </div>
            <h5 id="booking-title" style="color: white" class="mb-5">จองง่ายและรวดเร็วเพียงแค่ 3 ขั้นตอนเท่านั้น !</h5>
            <h2 id="booking-title" style="color: white" class="mb-3">3. ชำระเงินค่ามัดจำ</h2>
            <h5 id="booking-title" style="color: white" class="mb-5">โปรดสแกน QR Code ที่ขึ้นบนหน้าจอเพื่อชำระเงินมัดจำสำหรับการยืนยันการจอง</h5>
        </section>
    <section class="booking-section" id="booking" aria-labelledby="booking-title">
        <div class="d-flex justify-content-center mb-5">
            <img src="https://www.theodoostore.com/web/image/app/54311/app_icon" alt="promptpay QR"
                width="auto" height="400px">
        </div>
        @php
            if($table->table_type == 'vip'){
                $cost = '฿400';
            }else{
                $cost = '฿100';
            }
        @endphp
        <h1 id="booking-title" style="color: white">จำนวนเงินค่ามัดจำ : {{$cost}}</h1>
        <a href="{{ route('login') }}" class="btn btn-default mb-3" style="width: 30%; color:white; font-size:20px">เสร็จสิ้นการจอง</a>
        <h5 id="booking-title" style="color: white" class="mb-5">ในกรณีไม่สามารถเข้ามารับประทานอาหารที่ร้านได้ 
            โปรดติดต่อทางร้านก่อนถึงเวลาจอง 1 ชั่วโมง<br>เพื่อรับค่ามัดจำคืน โปรดโทร 066-1234567</h5>
    </section>
@endsection
