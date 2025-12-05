@extends('layouts.app')

@section('content')
    <div class="marquee-container">
        <div class="marquee">ยินดีต้อนรับสู่ครัวคุณบีม — รับทำอาหารสำหรับจัดเลี้ยงนอกสถานที่ ติดต่อสอบถามได้เลยครับ</div>
    </div>
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero__slideshow">
            <div class="slideshow-container">
                <div class="mySlides">
                    <img src="https://i.pinimg.com/1200x/b1/95/88/b19588a31a19bffd91081b67b5dcd10c.jpg"
                        alt="ต้มยำกุ้งน้ำข้น">
                    <div class="slide-text">
                        <h3>ต้มยำกุ้งน้ำข้น</h3>
                        <p>เผ็ดเปรี้ยวหอมสมุนไพรโบราณ เสิร์ฟร้อนๆ</p>
                    </div>
                </div>
                <div class="mySlides">
                    <img src="https://i.pinimg.com/1200x/b7/a6/c4/b7a6c4e08223b4820d57a92029e43388.jpg"
                        alt="สเต็กเนื้อพริกไทยดำ">
                    <div class="slide-text">
                        <h3>สเต็กเนื้อพริกไทยดำ</h3>
                        <p>เนื้อสันในนุ่มย่างหอมๆ ราดซอสพริกไทยดำรสเข้ม</p>
                    </div>
                </div>
                <div class="mySlides">
                    <img src="https://i.pinimg.com/736x/37/9b/40/379b40c726939f450996952e3873302d.jpg"
                        alt="พิซซ่ามาการิต้า">
                    <div class="slide-text">
                        <h3>พิซซ่ามาการิต้า</h3>
                        <p>แป้งบางกรอบ ชีสยืดเยิ้ม</p>
                    </div>
                </div>
                <div class="mySlides ">
                    <img src="https://i.pinimg.com/1200x/95/91/ab/9591abdbda31e4fd3de7d84d9102ee49.jpg"
                        alt="ไอศกรีมวานิลลาโฮมเมด">
                    <div class="slide-text">
                        <h3>ไอศกรีมวานิลลาโฮมเมด</h3>
                        <p>เนื้อเนียนนุ่ม หวานละมุนลิ้น</p>
                    </div>
                </div>
                <div class="mySlides ">
                    <img src="https://i.pinimg.com/736x/83/dc/13/83dc13132b07cf8b36624f0f90924816.jpg" alt="น้ำส้มคั้นสด">
                    <div class="slide-text">
                        <h3>น้ำส้มคั้นสด</h3>
                        <p>วิตามินซีสูง สดชื่น</p>
                    </div>
                </div>
                <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                <a class="next" onclick="plusSlides(1)">&#10095;</a>
            </div>
            <div class="dot-container">
                <span class="dot" onclick="currentSlide(1)"></span>
                <span class="dot" onclick="currentSlide(2)"></span>
                <span class="dot" onclick="currentSlide(3)"></span>
                <span class="dot" onclick="currentSlide(4)"></span>
                <span class="dot" onclick="currentSlide(5)"></span>
            </div>
        </div>
    </section>
    <section class="scrolling-section" id="menu" aria-label="รายการอาหาร">
        <h3 id="food-menu-title">หมวดอาหารจานหลัก</h3>
        <div class="scrolling-container" id="food-container">
            <article class="card-r" data-tags="ไทย ต้มยำ กุ้ง เผ็ด ซุป" data-name="ต้มยำกุ้งน้ำข้น" data-price="250"
                data-addons='[{"name":"เพิ่มกุ้ง","price":80}, {"name":"เพิ่มเห็ด","price":30}, {"name":"เปลี่ยนเป็นน้ำใส","price":0}, {"name":"ไม่ใส่ผักชี","price":0}, {"name":"เพิ่มความเผ็ด","price":0}]'>
                <div class="thumb">
                    <img src="https://i.pinimg.com/1200x/b1/95/88/b19588a31a19bffd91081b67b5dcd10c.jpg"
                        alt="ต้มยำกุ้งน้ำข้น">
                </div>
                <div class="body">
                    <div class="chip">ไทย</div>
                    <h4 style="margin:8px 0 6px">ต้มยำกุ้งน้ำข้น</h4>
                    <p class="muted">เผ็ดเปรี้ยวหอมสมุนไพรโบราณ เสิร์ฟร้อนๆ</p>
                    <div class="price">฿250</div>
                </div>
            </article>
            <article class="card-r" data-tags="ไทย ผัดกะเพรา ไก่ ไข่ดาว เผ็ด" data-name="กะเพราไก่ไข่ดาว" data-price="120"
                data-addons='[{"name":"เพิ่มหมูสับ","price":30}, {"name":"เพิ่มกุ้ง","price":50}, {"name":"ไข่ดาว 2 ฟอง","price":15}, {"name":"เพิ่มข้าว","price":10}, {"name":"ไม่ใส่พริก","price":0}]'>
                <div class="thumb">
                    <img src="https://lh6.googleusercontent.com/proxy/MpziArAO0EraBQ_6ZPsUwJmkeBw1zVBb-wDyDFIBohYfEzLodDcxjJHd8bXAU5j0LuqNMlW4SPh-djlF0VZ1Lz3ITrFxrK8L8luKU3XX1jRPlRkxGI7-CVkef9yz1leir9lM02Sxxu59j47NG4eZAnB9vvhlG-iybi2rluIW1sNp-twcaUAgs_MarrBhBy5vbpnwtlHxTmoukASO8V2dmZw5BHe4_MbLKA"
                        alt="กะเพราไก่ไข่ดาว">
                </div>
                <div class="body">
                    <div class="chip">ไทย</div>
                    <h4 style="margin:8px 0 6px">กะเพราไก่ไข่ดาว</h4>
                    <p class="muted">รสจัดจ้านถึงเครื่องกะเพรา</p>
                    <div class="price">฿120</div>
                </div>
            </article>
            <article class="card-r" data-tags="ไทย ข้าวผัด สับปะรด กุ้ง" data-name="ข้าวผัดสับปะรด" data-price="160"
                data-addons='[{"name":"เพิ่มกุ้ง","price":50}, {"name":"เพิ่มหมูกรอบ","price":40}, {"name":"เปลี่ยนจากข้าวเป็นเส้น","price":0}]'>
                <div class="thumb">
                    <img src="https://i.pinimg.com/1200x/f5/cf/c9/f5cfc914166d97fde522804d3ad2d10e.jpg"
                        alt="ข้าวผัดสับปะรด">
                </div>
                <div class="body">
                    <div class="chip">ไทย</div>
                    <h4 style="margin:8px 0 6px">ข้าวผัดสับปะรด</h4>
                    <p class="muted">ข้าวผัดหอมกลมกล่อม เสิร์ฟในลูกสับปะรด</p>
                    <div class="price">฿160</div>
                </div>
            </article>
            <article class="card-r" data-tags="ฝรั่ง สเต็ก เนื้อ พริกไทย" data-name="สเต็กเนื้อพริกไทยดำ" data-price="450"
                data-addons='[{"name":"เพิ่มความสุก","price":0}, {"name":"เพิ่มซอส","price":20}, {"name":"เปลี่ยนเป็นสเต็กไก่","price":0}]'>
                <div class="thumb">
                    <img src="https://i.pinimg.com/1200x/b7/a6/c4/b7a6c4e08223b4820d57a92029e43388.jpg"
                        alt="สเต็กเนื้อพริกไทยดำ">
                </div>
                <div class="body">
                    <div class="chip">ฝรั่ง</div>
                    <h4 style="margin:8px 0 6px">สเต็กเนื้อพริกไทยดำ</h4>
                    <p class="muted">เนื้อสันในนุ่มย่างหอมๆ ราดซอสรสเข้ม</p>
                    <div class="price">฿450</div>
                </div>
            </article>
            <article class="card-r" data-tags="อิตาเลียน พิซซ่า มะเขือเทศ ชีส" data-name="พิซซ่ามาการิต้า"
                data-price="280"
                data-addons='[{"name":"เพิ่มชีส","price":40}, {"name":"เพิ่มเบคอน","price":50}, {"name":"ไม่ใส่มะเขือเทศ","price":0}]'>
                <div class="thumb">
                    <img src="https://i.pinimg.com/736x/37/9b/40/379b40c726939f450996952e3873302d.jpg"
                        alt="พิซซ่ามาการิต้า">
                </div>
                <div class="body">
                    <div class="chip">อิตาเลียน</div>
                    <h4 style="margin:8px 0 6px">พิซซ่ามาการิต้า</h4>
                    <p class="muted">แป้งบางกรอบ ชีสยืดเยิ้ม</p>
                    <div class="price">฿280</div>
                </div>
            </article>
            <article class="card-r" data-tags="จีน กุ้งอบวุ้นเส้น" data-name="กุ้งอบวุ้นเส้น" data-price="220"
                data-addons='[{"name":"เพิ่มวุ้นเส้น","price":30}, {"name":"ไม่ใส่พริกไทย","price":0}]'>
                <div class="thumb">
                    <img src="https://i.pinimg.com/1200x/6a/69/3b/6a693bc1092992944e5712df23c43495.jpg"
                        alt="กุ้งอบวุ้นเส้น">
                </div>
                <div class="body">
                    <div class="chip">จีน</div>
                    <h4 style="margin:8px 0 6px">กุ้งอบวุ้นเส้น</h4>
                    <p class="muted">วุ้นเส้นเหนียวนุ่มหอมเครื่องเทศ</p>
                    <div class="price">฿220</div>
                </div>
            </article>
        </div>
        <h3 id="dessert-menu-title">หมวดของหวาน</h3>
        <div class="scrolling-container" id="dessert-container">
            <article class="card-r" data-tags="ไอศกรีม ของหวาน วานิลลา" data-name="ไอศกรีมวานิลลาโฮมเมด" data-price="90"
                data-addons='[{"name":"เพิ่มซอสช็อกโกแลต","price":15}, {"name":"เพิ่มวิปครีม","price":20}]'>
                <div class="thumb">
                    <img src="https://i.pinimg.com/1200x/95/91/ab/9591abdbda31e4fd3de7d84d9102ee49.jpg"
                        alt="ไอศกรีมวานิลลาโฮมเมด">
                </div>
                <div class="body">
                    <div class="chip">โฮมเมด</div>
                    <h4 style="margin:8px 0 6px">ไอศกรีมวานิลลาโฮมเมด</h4>
                    <p class="muted">เนื้อเนียนนุ่ม หวานละมุนลิ้น</p>
                    <div class="price">฿90</div>
                </div>
            </article>
            <article class="card-r" data-tags="ช็อกโกแลต เค้ก ของหวาน" data-name="เค้กช็อกโกแลตฟัดจ์" data-price="140"
                data-addons='[{"name":"เพิ่มไอศกรีมวนิลา","price":40}]'>
                <div class="thumb">
                    <img src="https://i.pinimg.com/736x/87/72/9f/87729fa20cbadbf4cb403edf7258533c.jpg"
                        alt="เค้กช็อกโกแลตฟัดจ์">
                </div>
                <div class="body">
                    <div class="chip">อบใหม่</div>
                    <h4 style="margin:8px 0 6px">เค้กช็อกโกแลตฟัดจ์</h4>
                    <p class="muted">เข้มข้น หวานฉ่ำ</p>
                    <div class="price">฿140</div>
                </div>
            </article>
            <article class="card-r" data-tags="แพนเค้ก ของหวาน" data-name="แพนเค้กสตรอว์เบอร์รี" data-price="110"
                data-addons='[{"name":"เพิ่มเมเปิลไซรัป","price":20}]'>
                <div class="thumb">
                    <img src="https://i.pinimg.com/1200x/49/83/02/498302bd8c03f784b9275e74fe34c020.jpg"
                        alt="แพนเค้กสตรอว์เบอร์รี">
                </div>
                <div class="body">
                    <div class="chip">ยอดนิยม</div>
                    <h4 style="margin:8px 0 6px">แพนเค้กสตรอว์เบอร์รี</h4>
                    <p class="muted">เนื้อนุ่มฟู ทานคู่กับผลไม้สด</p>
                    <div class="price">฿110</div>
                </div>
            </article>
            <article class="card-r" data-tags="บิงซู ของหวาน" data-name="บิงซูมะม่วง" data-price="180"
                data-addons='[{"name":"เพิ่มมะม่วง","price":50}, {"name":"เพิ่มนมข้น","price":10}]'>
                <div class="thumb">
                    <img src="https://i.pinimg.com/1200x/a1/97/dc/a197dcbf7a221397a9353d4d7ed87bb1.jpg" alt="บิงซูมะม่วง">
                </div>
                <div class="body">
                    <div class="chip">เกาหลี</div>
                    <h4 style="margin:8px 0 6px">บิงซูมะม่วง</h4>
                    <p class="muted">บิงซูเกล็ดหิมะนุ่มละลายในปาก</p>
                    <div class="price">฿180</div>
                </div>
            </article>
        </div>

        <h3 id="beverage-menu-title">หมวดเครื่องดื่ม</h3>
        <div class="scrolling-container" id="beverage-container">
            <article class="card-r" data-tags="กาแฟ เครื่องดื่ม" data-name="อเมริกาโน่เย็น" data-price="80"
                data-addons='[{"name":"เพิ่มหวาน","price":0}, {"name":"ไม่ใส่น้ำตาล","price":0}, {"name":"เพิ่มช็อตกาแฟ","price":20}]'>
                <div class="thumb">
                    <img src="https://www.gourmetandcuisine.com/Images/cooking/recipes/recipe_925detail.jpg"
                        alt="อเมริกาโน่เย็น">
                </div>
                <div class="body">
                    <div class="chip">กาแฟ</div>
                    <h4 style="margin:8px 0 6px">อเมริกาโน่เย็น</h4>
                    <p class="muted">กาแฟดำรสเข้มข้น</p>
                    <div class="price">฿80</div>
                </div>
            </article>
            <article class="card-r" data-tags="ชา เครื่องดื่ม" data-name="ชาเขียวมัทฉะลาเต้" data-price="100"
                data-addons='[{"name":"เพิ่มหวาน","price":0}, {"name":"ไม่ใส่นม","price":0}, {"name":"เพิ่มฟองนม","price":15}]'>
                <div class="thumb">
                    <img src="https://i.pinimg.com/1200x/81/f2/74/81f274778abeda22a4f8ba4955c9090b.jpg"
                        alt="ชาเขียวมัทฉะลาเต้">
                </div>
                <div class="body">
                    <div class="chip">ยอดนิยม</div>
                    <h4 style="margin:8px 0 6px">ชาเขียวมัทฉะลาเต้</h4>
                    <p class="muted">หอมมัทฉะแท้ๆ</p>
                    <div class="price">฿100</div>
                </div>
            </article>
            <article class="card-r" data-tags="น้ำผลไม้ เครื่องดื่ม" data-name="น้ำส้มคั้นสด" data-price="70"
                data-addons='[{"name":"ไม่ใส่น้ำแข็ง","price":0}, {"name":"เพิ่มเนื้อส้ม","price":0}]'>
                <div class="thumb">
                    <img src="https://i.pinimg.com/736x/83/dc/13/83dc13132b07cf8b36624f0f90924816.jpg" alt="น้ำส้มคั้นสด">
                </div>
                <div class="body">
                    <div class="chip">สุขภาพ</div>
                    <h4 style="margin:8px 0 6px">น้ำส้มคั้นสด</h4>
                    <p class="muted">วิตามินซีสูง สดชื่น</p>
                    <div class="price">฿70</div>
                </div>
            </article>
            <article class="card-r" data-tags="โซดา เครื่องดื่ม" data-name="มิกซ์เบอร์รีโซดา" data-price="85"
                data-addons='[{"name":"เพิ่มหวาน","price":0}, {"name":"ไม่ใส่น้ำตาล","price":0}]'>
                <div class="thumb">
                    <img src="https://img.wongnai.com/p/1920x0/2020/05/05/dfad185b0f404b22973388fcf82641f4.jpg"
                        alt="มิกซ์เบอร์รีโซดา">
                </div>
                <div class="body">
                    <div class="chip">ซิกเนเจอร์</div>
                    <h4 style="margin:8px 0 6px">มิกซ์เบอร์รีโซดา</h4>
                    <p class="muted">หวานอมเปรี้ยว ซ่าสดชื่น</p>
                    <div class="price">฿85</div>
                </div>
            </article>
        </div>
    </section>
    <div class="text-center">
        <a href="{{route('app.booking.index')}}" class="btn-default">คลิกเพื่อจองโต๊ะอาหาร</a>
    </div>
    
@endsection
