@extends('layouts.app')

@section('content')
    <div class="marquee-container">
    </div>
    <section class="booking-section" id="booking" aria-labelledby="booking-title">
        <h1 id="booking-title" style="color: white" class="mb-5">ประวัติการจอง</h1>
        
        <table class="w3-table-all table-bordered">
            <thead>
                <tr class="w3-green">
                    <th scope="col">หมายเลขการจอง</th>
                    <th scope="col">วันที่จอง</th>
                    <th scope="col">เวลาที่จอง</th>
                    <th scope="col">สถานะการโอนค่ามัดจำ</th>
                    <th>ดูรายการอาหาร</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $items)
                    <tr>
                        <td>{{ $items->id }}</td>
                        <td>{{ $items->date }}</td>
                        <td>{{ $items->time }}</td>
                        <td class="text-center">
                            <span class="badge text-bg-success" style="font-size: 14px">Success</span>
                        </td>
                        <td>
                            @if ($items->menu->isNotEmpty())
                                <a href="{{ route('app.booking.show',$items->id) }}" class="btn btn-primary">กดเพื่อดูรายละเอียด</a>
                            @else
                                <button class="btn btn-warning">ไม่มีการสั่งอาหารล่วงหน้า</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
