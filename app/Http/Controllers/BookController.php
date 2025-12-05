<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\StoreTableBookingRequest;
use App\Models\Menu;
use App\Models\MenuList;
use App\Models\TableBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index()
    {
        $table = TableBooking::where('table_type', 'ทั่วไป')->count();
        $normal = 10 - $table;
        $table_vip = TableBooking::where('table_type', 'vip')->count();
        $vip = 5 - $table_vip;
        return view('users.index', compact('normal', 'vip'));
    }

    public function store(StoreTableBookingRequest $request)
    {
        $validated = $request->validated();
        $id = Auth::user()->id;
        if (TableBooking::where('date', $validated['date'])->where('time', $validated['time'])->exists()) {
            return redirect()->back()->withErrors(['time' => 'This time is selected'])
                ->withInput();
        }

        if ($validated['order'] == 1) {
            $booking = TableBooking::create([
                'name' => $validated['name'],
                'date' => $validated['date'],
                'time' => $validated['time'],
                'phone' => $validated['phone'],
                'table_type' => $validated['table_type'],
                'user_id' => $id,
            ]);
            
            $booking_id = $booking->id;
            return redirect()->route('app.booking.menu', ['id' => $booking_id]);
        } else {
            $booking = TableBooking::create([
                'name' => $validated['name'],
                'date' => $validated['date'],
                'time' => $validated['time'],
                'phone' => $validated['phone'],
                'table_type' => $validated['table_type'],
                'user_id' => $id,
            ]);

            $booking_id = $booking->id;
            return redirect()->route('app.booking.payment', ['id' => $booking_id]);
        }
    }

    public function menu($id)
    {
        return view('users.menu', compact('id'));
    }

    public function store_order(StoreMenuRequest $request, $id)
    {
        $validated = $request->validated();
        // กรองค่าที่เป็น 0 และ null ออก
        $orders = array_filter($validated);
        foreach ($orders as $menuName => $quantity) {
            Menu::create([
                'table_booking_id' => $id, 
                'menu_list_id'  => $menuName,  
                'amount'   => $quantity,  
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        return redirect()->route('app.booking.payment', ['id' => $id]);
    }


    public function payment($id)
    {
        $table = TableBooking::find($id);
        
        return view('users.payment',compact('table'));
    }

    public function history()
    {
        $id = Auth::user()->id;
        $data = TableBooking::where('user_id',$id)->orderBy('date','desc')->orderBy('time','desc')->get();
        return view('users.history',compact('data'));
    }

    public function show($id)
    {
        $data = Menu::where('table_booking_id',$id)->get();
        return view('users.show',compact('data'));
    }
}
