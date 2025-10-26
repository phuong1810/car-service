<?php
$thisPageName = 'trang-chu';

include(APP_PATH . 'libs/head.php');
?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/libs/swiper-bundle.min.css?v=<?php echo APP_VER ?>">

<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/top.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="top" class="top">
  <?php include(APP_PATH . 'libs/header.php'); ?>

  <main id="wrap">
    <?php
      $re_slider = get_field('gallery_slider', 'option');
      if(!empty($re_slider)){
    ?>
      <div class="slide pc">
        <div class="inner_1232">
          <div class="swiper mySwiper">
            <div class="swiper-wrapper">
            <?php foreach($re_slider as $v){
                $image        = $v['url'];
              ?>
              <div class="swiper-slide">
                <img rel="js-lazy" src="<?php echo createSVG(1400,480); ?>" data-src="<?php echo $image; ?>" alt="Slider" width="1400" height="480">
              </div>
            <?php } ?>
            </div>
            <div class="pagination-swiper"><div class="swiper-pagination"></div></div>


          </div>
        </div>
      </div>
    <?php } ?>

    <?php
      $re_slider_sp = get_field('gallery_slider_sp', 'option');
      if(!empty($re_slider_sp)){
    ?>
      <div class="slide sp">
        <div class="inner_1232">
          <div class="swiper mySwiper">
            <div class="swiper-wrapper">
            <?php foreach($re_slider_sp as $v){
                $image        = $v['url'];
              ?>
              <div class="swiper-slide">
                <img rel="js-lazy" src="<?php echo createSVG(1400,480); ?>" data-src="<?php echo $image; ?>" alt="Slider" width="1400" height="480">
              </div>
            <?php } ?>
            </div>
            <div class="pagination-swiper"><div class="swiper-pagination"></div></div>

          </div>
        </div>
      </div>
    <?php } ?>

    <?php
      $bv_slide = get_field('bv_slide', 'option');
      if(!empty($bv_slide)){
    ?>
    <div class="wrap-bvslide">
      <div class="inner_1232">
        <div class="box-bvslide">
          <?php foreach($bv_slide as $v){
            $hinh_anh      = $v['hinh_anh'];
            $ten_1         = $v['ten_1'];
            $ten_2         = $v['ten_2'];
          ?>
            <div class="item-bvslide">
              <div class="content">
                <div class="img">
                  <img class="p-img" rel="js-lazy" src="<?php echo createSVG(220,110); ?>" data-src="<?php echo $hinh_anh['url']; ?>" alt="<?php echo $ten_1?>" width="220" height="110">
                </div>
                <div class="info">
                  <div class="ttl-01"><?php echo $ten_1?></div>
                  <div class="ttl-02"><?php echo $ten_2?></div>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
    <?php } ?>


    <?php
    $banner_01 = get_field('banner_01', 'option');
    if(!empty($banner_01)) {
   ?>
     <div class="banner-top01">
       <div class="inner_1232">
       <img rel="js-lazy" src="<?php echo createSVG(1235,205); ?>" data-src="<?php echo $banner_01['url']?>" alt="<?php echo $tencongty; ?>" width="1235" height="205">
       </div>
     </div>
   <?php } ?>

    <?php
      $re_ttnoibat = get_field('re_ttnoibat', 'option');
      if($re_ttnoibat){
    ?>
    <div class="wrap-thongtinnoibat">
      <div class="inner_1232">

        <div class="box-thongtinnoibat">
          <?php foreach($re_ttnoibat as $v) {
              $img = $v['img_ttnoibat'];
              $name = $v['name_ttnoibat'];
              $desc = $v['desc_ttnoibat'];
              $link = $v['link_ttnoibat'];
          ?>
            <a class="item-thongtinnoibat" href="<?php echo $link;?>">
              <div class="item-thongtinnoibat-box">
                <div class="img">
                  <img rel="js-lazy" class="p-img" src="<?php echo createSVG(94,94); ?>" data-src="<?php echo $img['url']?>" width="94" height="94" alt="<?php echo $name;?>">
                </div>
                <div class="info">
                  <div class="ttl">
                    <?php echo $name; ?>
                  </div>
                  <div class="desc">
                    <?php echo $desc; ?>
                  </div>
                </div>
              </div>
            </a>
          <?php } ?>
        </div>
      </div>
    </div>
    <?php } ?>

    <div class="wrap-sanpham">
      <div class="inner_1232">
        <div class="ttl-global">
          <h2 class="ttl">Sản phẩm nổi bật</h2>
          <a class="xtc" href="<?php echo APP_URL ?>san-pham/">Xem tất cả</a>
        </div>

        <?php wp_reset_postdata();?>
        <?php
          $wp_query = new WP_Query();
          $param = array(
            'post_type'=>'san-pham',
            'order' => 'DESC',
            'orderby' => 'date',
            'posts_per_page' => 15,
             'meta_query' => array(
                array(
                  'key' => 'check',
                  'value' => true,
                  'type' => 'BOOLEAN',
                  )
                )
          );
          $wp_query->query($param);
          if($wp_query->have_posts()){?>
          <div class="slide-products-common">
            <div class="c-box-arrow">
              <div class="productsslide-btnnext c-arrow c-arrow-left"></div>
              <div class="productsslide-btnprev c-arrow c-arrow-right"></div>
            </div>
            <div class="product-slide js-c-product">
              <div class="swiper-wrapper">
                <?php
                  while($wp_query->have_posts()) : $wp_query->the_post();
                  $s_ID = $post->ID;
                  $s_ttl = get_the_title($s_ID);
                  $s_link = get_the_permalink($s_ID);
                  $icon_logo = get_field('icon_logo',$s_ID);
                  $s_price = get_field('price_full',$s_ID);
                  $n_thumbnail = get_the_post_thumbnail_url($s_ID);
                  if (!empty($n_thumbnail)) {
                    $s_photo = $n_thumbnail;
                  } else {
                    $s_photo = APP_NO_IMG;
                  }
                  $sanpham_cats_other    = get_the_terms($s_ID,'sanphamcat');
                ?>
                <div class="item-product item-product--v4 swiper-slide">
                  <a class="item-pro" href="<?php echo $s_link; ?>">
                    <div class="scale-img thumb">
                      <img rel="js-lazy" class="p-img" src="<?php echo createSVG(215,215); ?>" data-src="<?php echo $s_photo;?>" width="156" height="104" alt="<?php echo $s_ttl;?>">
                    </div>
                   <h3 class="ttl"><?php echo $s_ttl; ?></h3>
                    <?php if(!empty($sanpham_cats_other)){ ?>
                        <p class="desc-pro">
                          <?php foreach ($sanpham_cats_other as $key1 => $val1) { if($key1==0){ ?>
                            <span><?php echo $val1->name; ?></span>
                          <?php  } } ?>
                        </p>
                      <?php } ?>
                    <div class="price-pro">Giá: <span><?php echo $s_price;?><i>đ</i></span></div>
                  </a>
                  <div class="link-pro">
                    <a href="<?php echo $s_link; ?>">Chi tiết sản phẩm</a>
                    <a href="">Tư vấn ngay</a>
                  </div>
                </div>
                <?php endwhile;?>
              </div>
            </div>
          </div>
          <?php } ?>
        <?php wp_reset_postdata();?>
      </div>
    </div>
    <?php
      $banner_top02 = get_field('banner_top02', 'option');
      if(!empty($banner_top02)) {
    ?>
      <div class="banner-top">
        <div class="inner_1232">
        <img rel="js-lazy" src="<?php echo createSVG(1400,213); ?>" data-src="<?php echo $banner_top02['url']?>" alt="<?php echo $tencongty; ?>" width="1400" height="213">
        </div>
      </div>
    <?php } ?>



    <?php
      $wp_query = new WP_Query();
      $param = array(
        'post_type'=>'san-pham',
        'orderby' => 'post_date',
        'order' => "DESC",
        'posts_per_page' => 8
      );
      $wp_query->query($param);
      if($wp_query->have_posts()){
    ?>

    <div class="sec-products">
      <div class="inner_1232">
        <div class="ttl-global">
          <h2 class="ttl">Sản phẩm mới</h2>
          <a class="xtc" href="<?php echo APP_URL ?>san-pham/">Xem tất cả</a>
        </div>
        <div class="products-post">
          <?php
            while($wp_query->have_posts()) : $wp_query->the_post();
            $s_ID = $post->ID;
            $s_ttl = get_the_title($s_ID);
            $s_link = get_the_permalink($s_ID);
            $icon_logo = get_field('icon_logo',$s_ID);
            $s_price = get_field('price_full',$s_ID);
            $n_thumbnail = get_the_post_thumbnail_url($s_ID);
            if (!empty($n_thumbnail)) {
              $s_photo = $n_thumbnail;
            } else {
              $s_photo = APP_NO_IMG;
            }
            $sanpham_cats_other    = get_the_terms($s_ID,'sanphamcat');
          ?>
          <div class="item-product item-product--v5">
            <div class="item-product--v2">
              <a class="item-pro" href="<?php echo $s_link; ?>">
                <div class="scale-img thumb">
                  <img rel="js-lazy" class="p-img" src="<?php echo createSVG(215,215); ?>" data-src="<?php echo $s_photo;?>" width="156" height="104" alt="<?php echo $s_ttl;?>">
                </div>
                <h3 class="ttl"><?php echo $s_ttl; ?></h3>
                <?php if(!empty($sanpham_cats_other)){ ?>
                    <p class="desc-pro">
                      <?php foreach ($sanpham_cats_other as $key1 => $val1) { if($key1==0){ ?>
                        <span><?php echo $val1->name; ?></span>
                      <?php  } } ?>
                    </p>
                  <?php } ?>
                <div class="price-pro">Giá: <span><?php echo $s_price;?><i>đ</i></span></div>
              </a>
              <div class="link-pro">
                <a href="<?php echo $s_link; ?>">Chi tiết sản phẩm</a>
                <a href="">Tư vấn ngay</a>
              </div>
            </div>
          </div>
          <?php endwhile;?>
        </div>
      </div>
    </div>
    <?php } ?>

    <div class="wrap-sanpham">
      <div class="inner_1232">
        <div class="ttl-global">
          <h2 class="ttl">Dịch vụ</h2>
          <a class="xtc" href="<?php echo APP_URL ?>dich-vu/">Xem tất cả</a>
        </div>

        <?php wp_reset_postdata();?>
        <?php
          $wp_query = new WP_Query();
          $param = array(
            'post_type'=>'dich-vu',
            'orderby' => 'post_date',
            'order' => "DESC",
            'posts_per_page' => 8
          );
          $wp_query->query($param);
          if($wp_query->have_posts()){?>
          <div class="slide-products-common">
            <div class="c-box-arrow">
              <div class="productsslide-btnnext c-arrow c-arrow-left"></div>
              <div class="productsslide-btnprev c-arrow c-arrow-right"></div>
            </div>
            <div class="product-slide js-c-product">
              <div class="swiper-wrapper">
                <?php
                  while($wp_query->have_posts()) : $wp_query->the_post();
                  $s_ID = $post->ID;
                  $s_ttl = get_the_title($s_ID);
                  $s_link = get_the_permalink($s_ID);
                  $icon_logo = get_field('icon_logo',$s_ID);
                  $s_price = get_field('price_full',$s_ID);
                  $n_thumbnail = get_the_post_thumbnail_url($s_ID);
                  if (!empty($n_thumbnail)) {
                    $s_photo = $n_thumbnail;
                  } else {
                    $s_photo = APP_NO_IMG;
                  }
                  $dichvu_cats_other    = get_the_terms($s_ID,'dichvucat');
                ?>
                <div class="item-product item-product--v4 swiper-slide">
                  <a class="item-pro" href="<?php echo $s_link; ?>">
                    <div class="scale-img thumb">
                      <img rel="js-lazy" class="p-img" src="<?php echo createSVG(215,215); ?>" data-src="<?php echo $s_photo;?>" width="156" height="104" alt="<?php echo $s_ttl;?>">
                    </div>
                   <h3 class="ttl"><?php echo $s_ttl; ?></h3>
                    <?php if(!empty($dichvu_cats_other)){ ?>
                        <p class="desc-pro">
                          <?php foreach ($dichvu_cats_other as $key1 => $val1) { if($key1==0){ ?>
                            <span><?php echo $val1->name; ?></span>
                          <?php  } } ?>
                        </p>
                      <?php } ?>
                  </a>
                  <div class="link-pro">
                    <a href="<?php echo $s_link; ?>">Chi tiết sản phẩm</a>
                    <a href="">Tư vấn ngay</a>
                  </div>
                </div>
                <?php endwhile;?>
              </div>
            </div>
          </div>
          <?php } ?>
        <?php wp_reset_postdata();?>
      </div>
    </div>

    <?php
      $posts_per_page = 4;
      $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
      $news_wp_query = new WP_Query();
      $news_param = array(
        'post_type'       => 'tin-tuc',
        'posts_per_page'  => $posts_per_page,
        'orderby'         => 'date',
        'order'           => 'DESC',
        'paged'           => $paged,
        'meta_query' => array(
        array(
          'key' => 'check',
          'value' => true,
          'type' => 'BOOLEAN',
          )
        ),
      );

      $news_wp_query->query($news_param);
      if($news_wp_query->have_posts()) {
    ?>
    <div class="sec-news-category-02">
      <div class="inner_1232">
        <div class="ttl-global">
          <h2 class="ttl">Tin tức</h2>
          <a class="xtc" href="<?php echo APP_URL ?>dich-vu/">Xem tất cả</a>
        </div>
        <?php
          $i=0;while($news_wp_query->have_posts()) : $news_wp_query->the_post();$i++;
          $news_ID      = $post->ID;
          $title        = get_the_title();
          $link         = get_the_permalink();
          $thumbimage   = get_the_post_thumbnail_url();
          $news_cats    = get_the_terms($news_ID,'newscat');
          $desc = get_field('desc_news',$news_ID);
          if(!empty($thumbimage)) {
            $thumb = $thumbimage;
          } else {
            $thumb = get_first_image($post->post_content);
          }
          if($i < 2){
        ?>
          <div class="news-item02 news-item04">
            <a href="<?php echo $link; ?>" class="post-link">
              <div class="post-thumb">
                <img class="p-img" src="<?php echo createSVG(780,323); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="780" height="323" rel="js-lazy">
              </div>
              <div class="info">
                <div class="content">
                  <p class="ttl"><?php echo $title; ?></p>
                  <p class="desc"><?php echo $desc; ?></p>
                </div>
                <p class="info-date"><?php the_time('d/m/Y');?></p>
              </div>
            </a>
          </div>
        <?php } endwhile;?>
        <?php wp_reset_postdata(); ?>
        <div class="box-category-lst02">
          <?php
            $i=0;while($news_wp_query->have_posts()) : $news_wp_query->the_post();$i++;
            $news_ID      = $post->ID;
            $title        = get_the_title();
            $link         = get_the_permalink();
            $thumbimage   = get_the_post_thumbnail_url();
            $news_cats    = get_the_terms($news_ID,'newscat');
            $desc = get_field('desc_news',$news_ID);
            if(!empty($thumbimage)) {
              $thumb = $thumbimage;
            } else {
              $thumb = get_first_image($post->post_content);
            }
            if($i > 1 && $i < 5){
          ?>
            <div class="news-item02 news-item05">
              <a href="<?php echo $link; ?>" class="post-link">
                <div class="post-thumb">
                  <img class="p-img" src="<?php echo createSVG(144,144); ?>" data-src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" width="144" height="144" rel="js-lazy">
                </div>
                <div class="info">
                  <div class="content">
                    <p class="ttl"><?php echo $title; ?></p>
                    <p class="desc"><?php echo $desc; ?></p>
                  </div>
                  <p class="info-date"><?php the_time('d/m/Y');?></p>
                </div>
              </a>
            </div>
          <?php } endwhile;?>
        </div>
        <?php } ?>
        <?php wp_reset_postdata(); ?>

  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>

  <script src="<?php echo APP_ASSETS ?>js/lib/swiper-bundle.min.js?v=<?php echo APP_VER ?>"></script>
  <script src="<?php echo APP_ASSETS ?>js/page/top.min.js?v=<?php echo APP_VER ?>"></script>
</body>

</html>