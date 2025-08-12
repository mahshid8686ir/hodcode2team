    <?php get_header(); ?>

    <nav class="font-normal bg-white shadow p-2 px-4 pl-0 md:px-70">
      <div class="max-w-7xl mx-auto flex items-center justify-between">
        <div class="flex items-center space-x-4 space-x-reverse">
          
      <div class="flex items-center  space-x-6">
        <a href="<?php echo home_url(); ?>">
              <img src="<?php echo get_template_directory_uri(); ?>/HodeCode2.png" alt="لوگو" class="h-15">
        </a>

        <div><a href="#" class="hidden sm:inline-block text-gray-700 hover:text-red-500">خانه</a></div>
        <div><a href="#" class="hidden sm:inline-block text-gray-700 hover:text-red-500">محصولات</a></div>

        </div>
      </div>

        <div class="flex items-center space-x-6 space-x-reverse text-gray-700">
          <div><a href="#" class="hidden sm:inline-block hover:text-red-500">ارتباط با ما</a></div>
          <a href="<?php echo home_url(); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/shop.png" alt="سبد خرید" class="h-15">
          </a>
        </div>
      </div>
    </nav>


      <div id="page" class="pt-10 pb-0 mt-5 site">

      <div class="px-4 md:px-70">
        
        <div class="sm:flex hidden gap-3">

      <button class="px-5 font-extralight py-1.5 bg-blue-500 text-white rounded-full hover:bg-blue-400">
        همه محصولات
      </button>
      <button class="px-5 font-light py-1.5 bg-white border border-gray-300 rounded-full text-gray-700 hover:bg-gray-100">
        دوربین
      </button>
      <button class="px-5 font-light py-1.5 bg-white border border-gray-300 rounded-full text-gray-700 hover:bg-gray-100">
        کنسول بازی
      </button>
      <button class="px-5 font-light py-1.5 bg-white border border-gray-300 rounded-full text-gray-700 hover:bg-gray-100">
        هدفون
      </button>
      <button class="px-5 font-light py-1.5 bg-white border border-gray-300 rounded-full text-gray-700 hover:bg-gray-100">
        وسایل گیمینگ
      </button>
      <button class="px-5 font-light py-1.5 bg-white border border-gray-300 rounded-full text-gray-700 hover:bg-gray-100">
        هدست
      </button>
      
    </div>

    <div class="cards flex flex-col md:flex-row gap-5 w-full mt-8">
      <div class="card bg-white w-full md:w-1/3 pb-5 rounded-lg">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/1.png" alt="محصول دوربین" class="w-full h-auto">
        <div class="title mt-4 mx-3 font-bold text-neutral-900 text-base">دوربین دیجیتال آکسون مدل AX6062</div>
        <div class="cate mt-2 mx-3 text-slate-500 text-sm">دوربین</div>
        <div class="price flex items-center m-3 flex-row-reverse justify-between">
          <div class="flex flex-row-reverse gap-2 items-center">
            <p class="font-semibold text-xs text-slate-400">تومان</p>
          <p class="font-semibold text-base">۲۷٫۳۹۹٬۰۰۰</p>
          <del class="font-normal text-sm text-slate-400">۲۸٬۴۴۰٬۰۰۰</del>
          </div>
          <div class="dis bg-red-600 p-1 px-2.5 rounded-lg">
            <p class="font-normal text-xs text-white">۴%</p>
          </div>
        </div>
        <div class="groupbtn flex justify-between h-[40px] mt-8 gap-2 mx-3">
          <button class="font-normal text-sm bg-[#7092c5] w-1/2 h-full rounded-lg text-white">افزودن به سبد</button>
          <button class="font-normal text-sm bg-[#edeeef] w-1/2 h-full rounded-lg text-slate-500">مشاهده جزئیات</button>
        </div>
      </div>

      <div class="card bg-white w-full md:w-1/3 pb-5 rounded-lg">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/2.png" alt="محصول ایرپاد" class="w-full h-auto">
        <div class="title mt-4 mx-3 font-bold text-neutral-900 text-base">دوربین دیجیتال کانن مدل EOS 250D</div>
        <div class="cate mt-2 mx-3 text-slate-500 text-sm">دوربین</div>
        <div class="price flex items-center m-3 flex-row-reverse justify-between">
          <div class="flex flex-row-reverse gap-2 items-center">
            <p class="font-semibold text-xs text-slate-400">تومان</p>
          <p class="font-semibold text-base">۲۷٫۳۹۹٬۰۰۰</p>
          <del class="font-normal text-sm text-slate-400">۲۸٬۴۴۰٬۰۰۰</del>
          </div>
          <div class="dis bg-red-600 p-1 px-2.5 rounded-lg">
            <p class="font-normal text-xs text-white">۴%</p>
          </div>
        </div>
        <div class="groupbtn flex justify-between h-[40px] mt-8 gap-2 mx-3">
          <button class="font-normal text-sm bg-[#7092c5] w-1/2 h-full rounded-lg text-white">افزودن به سبد</button>
          <button class="font-normal text-sm bg-[#edeeef] w-1/2 h-full rounded-lg text-slate-500">مشاهده جزئیات</button>
        </div>
      </div>

      <div class="card bg-white w-full md:w-1/3 pb-5 rounded-lg">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/3.png" alt="محصول دوربین" class="w-full h-auto">
        <div class="title mt-4 mx-3 font-bold text-neutral-900 text-base">هدفون بلوتوثی هایلو مدل X1 2023</div>
        <div class="cate mt-2 mx-3 text-slate-500 text-sm">هدفون</div>
        <div class="price flex items-center m-3 flex-row-reverse justify-between">
          <div class="flex flex-row-reverse gap-2 items-center">
            <p class="font-semibold text-xs text-slate-400">تومان</p>
          <p class="font-semibold text-base">۲۷٫۳۹۹٬۰۰۰</p>
          <del class="font-normal text-sm text-slate-400">۲۸٬۴۴۰٬۰۰۰</del>
          </div>
          <div class="dis bg-red-600 p-1 px-2.5 rounded-lg">
            <p class="font-normal text-xs text-white">۴%</p>
          </div>
        </div>
        <div class="groupbtn flex justify-between h-[40px] mt-8 gap-2 mx-3">
          <button class="font-normal text-sm bg-[#7092c5] w-1/2 h-full rounded-lg text-white">افزودن به سبد</button>
          <button class="font-normal text-sm bg-[#edeeef] w-1/2 h-full rounded-lg text-slate-500">مشاهده جزئیات</button>
        </div>
      </div>

    </div>
      


    <div class="cards flex flex-col md:flex-row gap-5 w-full mt-8">
      <div class="card bg-white w-full md:w-1/3 pb-5 rounded-lg">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/4.png" alt="محصول دوربین" class="w-full h-auto">
        <div class="title mt-4 mx-3 font-bold text-neutral-900 text-base">هدست بلوتوثی سونی مدل WH-CH720N</div>
        <div class="cate mt-2 mx-3 text-slate-500 text-sm">هدفون</div>
        <div class="price flex items-center m-3 flex-row-reverse justify-between">
          <div class="flex flex-row-reverse gap-2 items-center">
            <p class="font-semibold text-xs text-slate-400">تومان</p>
          <p class="font-semibold text-base">۲۷٫۳۹۹٬۰۰۰</p>
          <del class="font-normal text-sm text-slate-400">۲۸٬۴۴۰٬۰۰۰</del>
          </div>
          <div class="dis bg-red-600 p-1 px-2.5 rounded-lg">
            <p class="font-normal text-xs text-white">۴%</p>
          </div>
        </div>
        <div class="groupbtn flex justify-between h-[40px] mt-8 gap-2 mx-3">
          <button class="font-normal text-sm bg-[#7092c5] w-1/2 h-full rounded-lg text-white">افزودن به سبد</button>
          <button class="font-normal text-sm bg-[#edeeef] w-1/2 h-full rounded-lg text-slate-500">مشاهده جزئیات</button>
        </div>
      </div>

      <div class="card bg-white w-full md:w-1/3 pb-5 rounded-lg">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/5.png" alt="محصول ایرپاد" class="w-full h-auto">
        <div class="title mt-4 mx-3 font-bold text-neutral-900 text-base">هدست گیمینگ بلوتوثی سونی مدل inZone H9</div>
        <div class="cate mt-2 mx-3 text-slate-500 text-sm">هدفون</div>
        <div class="price flex items-center m-3 flex-row-reverse justify-between">
          <div class="flex flex-row-reverse gap-2 items-center">
            <p class="font-semibold text-xs text-slate-400">تومان</p>
          <p class="font-semibold text-base">۲۷٫۳۹۹٬۰۰۰</p>
          <del class="font-normal text-sm text-slate-400">۲۸٬۴۴۰٬۰۰۰</del>
          </div>
          <div class="dis bg-red-600 p-1 px-2.5 rounded-lg">
            <p class="font-normal text-xs text-white">۴%</p>
          </div>
        </div>
        <div class="groupbtn flex justify-between h-[40px] mt-8 gap-2 mx-3">
          <button class="font-normal text-sm bg-[#7092c5] w-1/2 h-full rounded-lg text-white">افزودن به سبد</button>
          <button class="font-normal text-sm bg-[#edeeef] w-1/2 h-full rounded-lg text-slate-500">مشاهده جزئیات</button>
        </div>
      </div>

      <div class="card bg-white w-full md:w-1/3 pb-5 rounded-lg">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/6.png" alt="محصول دوربین" class="w-full h-auto">
        <div class="title mt-4 mx-3 font-bold text-neutral-900 text-base">هدست بلوتوث استریو سونی مدل SBH54</div>
        <div class="cate mt-2 mx-3 text-slate-500 text-sm">هدفون</div>
        <div class="price flex items-center m-3 flex-row-reverse justify-between">
          <div class="flex flex-row-reverse gap-2 items-center">
            <p class="font-semibold text-xs text-slate-400">تومان</p>
          <p class="font-semibold text-base">۲۷٫۳۹۹٬۰۰۰</p>
          <del class="font-normal text-sm text-slate-400">۲۸٬۴۴۰٬۰۰۰</del>
          </div>
          <div class="dis bg-red-600 p-1 px-2.5 rounded-lg">
            <p class="font-normal text-xs text-white">۴%</p>
          </div>
        </div>
        <div class="groupbtn flex justify-between h-[40px] mt-8 gap-2 mx-3">
          <button class="font-normal text-sm bg-[#7092c5] w-1/2 h-full rounded-lg text-white">افزودن به سبد</button>
          <button class="font-normal text-sm bg-[#edeeef] w-1/2 h-full rounded-lg text-slate-500">مشاهده جزئیات</button>
        </div>
      </div>
    </div>
      

    <div class="pages flex gap-3 mt-10 items-center justify-center">
      <div class="bg-white p-2 px-3 rounded-lg font-normal text-sm text-slate-300 border border-slate-300">قبلی</div>
      <div class="bg-blue-500 p-2 px-4 rounded-lg font-normal text-sm text-white border border-blue-500">۱</div>
      <div class="bg-white p-2 px-4 rounded-lg font-normal text-sm text-slate-400 border border-slate-400">۲</div>
      <div class="bg-white p-2 px-3 rounded-lg font-normal text-sm text-slate-400 border border-slate-400">بعدی</div>
    </div>

    </div>
        <main id="main" class="site-main">
          <?php
          if ( have_posts() ) {
            while ( have_posts() ) {
              the_post();
              the_title( '<h2>', '</h2>' );
              the_content();
            }
          } else {
            echo '<p> </p>';
          }
          ?>
        </main>

    <?php get_footer(); ?>