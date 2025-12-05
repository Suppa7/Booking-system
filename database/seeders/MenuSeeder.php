<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            ['name' => 'ต้มยำกุ้งน้ำข้น','price' => 250,'category' => 'main_dish'],
            ['name' => 'กะเพราไก่ไข่ดาว','price' => 120,'category' => 'main_dish'],
            ['name' => 'ข้าวผัดสับปะรด','price' => 160,'category' => 'main_dish'],
            ['name' => 'สเต็กเนื้อพริกไทยดำ','price' => 450,'category' => 'main_dish'],
            ['name' => 'พิซซ่ามาการิต้า','price' => 280,'category' => 'main_dish'],
            ['name' => 'กุ้งอบวุ้นเส้น','price' => 220,'category' => 'main_dish'],
            ['name' => 'ไอศกรีมวานิลลาโฮมเมด','price' => 90,'category' => 'dessert'],
            ['name' => 'เค้กช็อกโกแลตฟัดจ์','price' => 140,'category' => 'dessert'],
            ['name' => 'แพนเค้กสตรอว์เบอร์รี','price' => 110,'category' => 'dessert'],
            ['name' => 'บิงซูมะม่วง','price' => 180,'category' => 'dessert'],
            ['name' => 'อเมริกาโน่เย็น','price' => 80,'category' => 'drink'],
            ['name' => 'ชาเขียวมัทฉะลาเต้','price' => 100,'category' => 'drink'],
            ['name' => 'น้ำส้มคั้นสด','price' => 70,'category' => 'drink'],
            ['name' => 'มิกซ์เบอร์รีโซดา','price' => 85,'category' => 'drink'],
            
        ];

        foreach ($menus as $menu) {
            DB::table('menu_lists')->insert([
                'menu_name' => $menu['name'],
                'menu_price' => $menu['price'],
                'category' => $menu['category'],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
