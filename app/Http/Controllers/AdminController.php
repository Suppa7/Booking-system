<?php

namespace App\Http\Controllers;

use App\Models\BookingConfirm;
use App\Models\Menu;
use App\Models\TableBooking;

class AdminController extends Controller
{
    public function index()
    {
        $data = TableBooking::paginate(10);
        return view('admin.index',compact('data'));
    }

    public function show($id)
    {
        $data = Menu::where('table_booking_id',$id)->get();
        return view('admin.show',compact('data'));
    }

    public function status($id)
    {
        $data = TableBooking::find($id);
        if ($data->status == 'Complete'){
                $data->update([
                'status'=>'Incomplete'
            ]);
            return back();
        }else{
            $data->update([
                'status'=>'Complete'
            ]);
            return back();
        }
    }

    public function destroy($id)
    {
        $table = TableBooking::find($id); 
        $menu = Menu::where('table_booking_id',$id)->get();
        foreach($menu as $item){
            $item->delete();
        }
        $table->delete();
        return back();
    }
}
