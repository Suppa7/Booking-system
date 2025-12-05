@extends('layouts.admin')

@section('content')
    <div class="marquee-container">
    </div>
    <section class="booking-section" id="booking" aria-labelledby="booking-title">
        <h1 id="booking-title" style="color: white" class="mb-5">รายการจองโต๊ะ</h1>
    </section>
    <section class="scrolling-section" id="menu" aria-label="รายการอาหาร" style="color:black; height:400px">
        <table class="w3-table-all table-bordered">
            <thead>
                <tr class="w3-green">
                    <th scope="col">หมายเลขการจอง</th>
                    <th>ชื่อผู้จอง</th>
                    <th scope="col">วันที่จอง</th>
                    <th scope="col">เวลาที่จอง</th>
                    <th scope="col">สถานะการโอนค่ามัดจำ</th>
                    <th>ดูรายการอาหาร</th>
                    <th>สถานะ</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $items)
                    <tr>
                        <td>{{ $items->id }}</td>
                        <td>{{ $items->name }}</td>
                        <td>{{ $items->date }}</td>
                        <td>{{ $items->time }}</td>
                        <td class="text-center">
                            <span class="badge text-bg-success" style="font-size: 14px">Success</span>
                        </td>
                        <td class="text-center">
                            @if ($items->menu->isNotEmpty())
                                <a href="{{ route('admin.show', $items->id) }}" class="badge text-bg-primary"
                                    style="font-size: 14px">กดเพื่อดูรายละเอียด</a>
                            @else
                                <button class="btn btn-warning">ไม่มีการสั่งอาหารล่วงหน้า</button>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($items->status == 'Complete')
                                <form action="{{ route('admin.status', ['id' => $items->id]) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you change this table status?');">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="badge text-bg-success" style="font-size: 14px">
                                        Complete
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.status', ['id' => $items->id]) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you change this table status?');">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="badge text-bg-secondary" style="font-size: 14px">
                                        Incomplete
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.destroy', ['id' => $items->id]) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="badge text-bg-danger" style="font-size: 14px">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
    <div class="d-flex justify-content-center mt-3">
        {{ $data->links() }}
    </div>
@endsection
