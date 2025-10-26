<?php
if(session_id() == '') {
  session_start();
}
if (!empty($_SESSION['cate_refer'])) {
  unset($_SESSION['cate_refer']);
}
$current_term = get_term_by('slug', get_query_var('term'), get_query_var('taxonomy'));

if (!empty($current_term)) {
  $_SESSION['cate_refer'] = $current_term;
  $curr_term_id = $current_term->term_id;
  $curr_term_cat = $current_term->name;
  $curr_term_slug = $current_term->slug;
  $ttl_term = $current_term->name;
} else {
  $thisPageName = 'san-pham';
}
if(!empty($current_term)){
  $title_sg =  $current_term->name;
  $titlepage = $title_sg;
}

include(APP_PATH . 'libs/head.php');

?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/sanpham.min.css?v=<?php echo APP_VER ?>">
</head>

<body id="sanpham" class="sanpham">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <div class="sec-breadcrumb">
      <div class="c-breadcrumb">
        <ul class="c-breadcrumb__inner">
          <li class="item">
            <a href="<?php echo APP_URL ?>" class="link">Trang chủ</a>
          </li>
          <?php if(!empty($current_term)) { ?>
          <li class="item">
            <a href="<?php echo APP_URL ?>san-pham/" class="link">Sản phẩm</a>
          </li>
          <li class="item"><?php echo $title_sg; ?></li>
          <?php } else {?>
            <li class="item">Sản phẩm</li>
          <?php } ?>
        </ul>
      </div>
    </div>
    <div class="sec-products">
      <div class="inner_1232">
        <div class="d-flex box-flex-product">
          <div class="col-left">
            <div class="category-left pc">
              <div class="ttl">Sản phẩm</div>
              <?php
                $parent_categories = get_terms(array(
                  'taxonomy'    => 'sanphamcat',
                  'hide_empty'  => 0,
                  'child_of'  => 0,
                  'parent'  => 0,
                ));
                if(!empty($parent_categories)) {?>
                <ul class="lst-category-left">
                  <?php foreach ($parent_categories as $parent_category) {
                    $term_id = $parent_category->term_id;
                    $term_name = $parent_category->name;
                    $product_count = new WP_Query(array(
                      'post_type'      => 'san-pham',
                      'post_status'    => 'publish',
                      'tax_query'      => array(
                          array(
                              'taxonomy' => 'sanphamcat',
                              'field'    => 'term_id',
                              'terms'    => $term_id,
                          ),
                      ),
                      'fields'         => 'ids',
                    ));
                    $count = $product_count->found_posts;
                  ?>
                    <li>
                      <a class="<?php if(!empty($curr_term_id) && $curr_term_id == $term_id) echo 'is-active'; ?>" href="<?php echo get_term_link($parent_category->slug,'sanphamcat');?>"><span><?php echo $term_name; ?></span></a>
                    </li>
                  <?php } ?>
                </ul>
              <?php } ?>
            </div>
          </div>
          <div class="col-right">
            <?php
              if (empty($current_term)) {
              if(!empty($parent_categories)) {
            ?>
            <ul class="lst-category">
              <?php foreach ($parent_categories as $parent_category) {
                $term_id = $parent_category->term_id;
                $term_name = $parent_category->name;
                $product_count = new WP_Query(array(
                  'post_type'      => 'san-pham',
                  'post_status'    => 'publish',
                  'tax_query'      => array(
                      array(
                          'taxonomy' => 'sanphamcat',
                          'field'    => 'term_id',
                          'terms'    => $term_id,
                      ),
                  ),
                  'fields'         => 'ids',
                ));
                $count = $product_count->found_posts;
                wp_reset_postdata();
              ?>
                <li>
                  <a class="<?php if(!empty($curr_term_id) && $curr_term_id == $term_id) echo 'is-active'; ?>" href="<?php echo get_term_link($parent_category->slug,'sanphamcat');?>"><span><?php echo $term_name; ?></span></a>
                </li>
              <?php } ?>
            </ul>
            <?php } } ?>
            <?php wp_reset_postdata();?>
            <?php
              $posts_per_page = 24;
              $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
              $products_wp_query = new WP_Query();
              $products_param = array(
                'post_type'       => 'san-pham',
                'posts_per_page'  => $posts_per_page,
                'orderby'         => 'menu_order',
                'order'           => 'ASC',
                'paged'           => $paged,
                );
                if(!empty($current_term)) $products_param['tax_query'] = array(array('taxonomy' => 'sanphamcat','field' => 'slug','terms' => $current_term));
                $products_wp_query->query($products_param);
                if($products_wp_query->have_posts()) {
            ?>
            <div class="products-post">
              <?php
                while($products_wp_query->have_posts()) : $products_wp_query->the_post();
                $s_ID = $post->ID;
                $s_ttl = get_the_title($s_ID);
                $s_link = get_the_permalink($s_ID);
                $icon_logo = get_field('icon_logo',$s_ID);
                $desc_pro = get_field('desc_pro',$s_ID);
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
                <div class="item-product--v2 item-product--v6">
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
                    <div class="price-pro">Giá trọn bộ: <span><?php echo $s_price;?><i>đ</i></span></div>
                  </a>
                  <div class="link-pro">
                    <a href="<?php echo $s_link; ?>">Chi tiết sản phẩm</a>
                    <a href="">Tư vấn ngay</a>
                  </div>
                </div>
              </div>
              <?php endwhile; ?>
            </div>
            <?php if(function_exists('wp_pagenavi')) { ?>
              <div class="c-pagebtn">
                <?php wp_pagenavi(array('query' => $products_wp_query)); ?>
              </div>
            <?php } ?>
            <?php } else { ?>
              <p class="comming">Nội dung đang cập nhật</p>
            <?php } ?>
            <?php wp_reset_postdata(); ?>
          </div>
        </div>



      </div>
    </div>
  </main>
  <script>
    const app_ajax_hangxe = "<?php echo get_bloginfo('template_directory') ?>/ajax_get_danhmuc.php";
    $(".js-select").change(function(){
    var idhangxe = $(this).val();
    $.ajax({
      url: app_ajax_hangxe,
      type: 'post',
      dataType: 'json',
      data: {
        'idhangxe': idhangxe
      },
      success:function(data){
        var child_categories = data['child_categories'];
        var childSelect = $("#category-model"); // Đảm bảo bạn đã có phần tử này trong HTML
        childSelect.empty(); // Xóa các option cũ

        // Thêm option mặc định
        childSelect.append('<option selected>Chọn Model</option>');

        // Duyệt qua danh sách child_categories và thêm vào select
        child_categories.forEach(function (category) {
            childSelect.append('<option value="' + category.term_id + '">' + category.name + '</option>');
        });
      }
    })

  })
  </script>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
</body>

</html>