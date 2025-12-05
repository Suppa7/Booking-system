@extends('layouts.admin')

@section('content')
    <div class="marquee-container">
    </div>
    <section class="booking-section" id="booking" aria-labelledby="booking-title">
        <h1 id="booking-title" style="color: white" class="mb-5">รายการอาหาร</h1>
        
        <table class="w3-table-all table-bordered" >
            <thead>
                <tr class="w3-green">
                    <th>ชื่อเมนู</th>
                    <th>จำนวน</th>
                    <th>ประเภทอาหาร</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $items)
                    <tr>
                        <td>{{ $items->menu_list->menu_name }}</td>
                        <td>{{ $items->menu_list->menu_price }}</td>
                        <td>{{ $items->menu_list->category }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
