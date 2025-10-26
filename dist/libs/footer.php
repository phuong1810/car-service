<?php include(APP_PATH . 'libs/call.php'); ?>
<div class="scrollToTop"><i class="arr"></i></div>
<footer id="footer">
  <div class="top-footer">
    <div class="inner_1232">
      <div class="top-footer-box">
        <div class="ttl">Hãy để chúng tôi đồng hành cùng bạn!</div>
        <form>
          <input type="text" placeholder="Số điện thoại">
          <button>GỬI</button>
        </form>
      </div>
    </div>
  </div>
  <div class="inner_1232">
    <div class="box-footer">

      <div class="box-footer-right">
        <?php
          $parent_categories = get_terms(array(
            'taxonomy'    => 'sanphamcat',
            'hide_empty'  => 0,
            'child_of'  => 0,
            'parent'  => 0,
          ));

        ?>
        <div class="cont-footer">
          <div class="ttl-footer js-ttl-footer">Sản phẩm</div>
          <?php if(!empty($parent_categories)) { ?>
            <ul class="ul-footer js-accordion">
            <?php foreach ($parent_categories as $parent_category) {?>
                <li>
                  <a href="<?php echo get_term_link($parent_category->slug,'sanphamcat');?>"><span><?php echo $parent_category->name; ?></span></a>
                </li>
              <?php } ?>
            </ul>
          <?php } ?>
        </div>


        <?php
          $parent_dichvucat = get_terms(array(
            'taxonomy'    => 'dichvucat',
            'hide_empty'  => 0,
            'child_of'  => 0,
            'parent'  => 0,
          ));

        ?>
        <div class="cont-footer">
          <div class="ttl-footer js-ttl-footer">Dịch vụ</div>
          <?php if(!empty($parent_dichvucat)) { ?>
            <ul class="ul-footer js-accordion">
            <?php foreach ($parent_dichvucat as $parent_category) {?>
                <li>
                  <a href="<?php echo get_term_link($parent_category->slug,'dichvucat');?>"><span><?php echo $parent_category->name; ?></span></a>
                </li>
              <?php } ?>
            </ul>
          <?php } ?>
        </div>


        <?php
          $wp_query_chinh_sach = new WP_Query();
          $param_chinh_sach = array(
            'post_type'=>'chinh-sach',
            'order'          => 'DESC',
            'orderby'        => 'post_date',
            'posts_per_page' => 10,
            'post_status'    => 'publish',
          );
          $wp_query_chinh_sach->query($param_chinh_sach);
        ?>
        <div class="cont-footer">
          <div class="ttl-footer js-ttl-footer">Chính sách</div>
          <?php  if($wp_query_chinh_sach->have_posts()) { ?>
            <ul class="ul-footer js-accordion">
              <?php while($wp_query_chinh_sach->have_posts()) : $wp_query_chinh_sach->the_post();
                $n_ID = $post->ID;
                $n_ttl = get_the_title();
                $n_link = get_the_permalink($n_ID);
              ?>
                <li>
                  <a href="<?php echo $n_link; ?>"><?php echo esc_html(strip_tags(stripslashes(preg_replace('/\r\n|\n|\r/','', $n_ttl))))?></a>
                </li>
              <?php endwhile; ?>
            </ul>
          <?php } wp_reset_postdata();?>
        </div>
        <div class="cont-footer">
          <div class="ttl-footer js-ttl-footer">LIÊN HỆ VỚI CHÚNG TÔI</div>
          <ul class="ul-footer js-accordion">
            <li>
              HOTLINE: <?php echo $hotline; ?><br>
              <span style="opacity: 0">HOTLINE:</span> <?php echo $hotline_2; ?>
            </li>
            <li>Email: <?php echo $email; ?></li>
            <li>Website: <?php echo $website; ?></li>
          </ul>
          <?php if(!empty($re_social)) {?>
            <ul class="social">
              <?php foreach($re_social as $v) {
                $img = $v['img'];
                $link = $v['link'];
              ?>
                <li>
                  <a href="<?php echo $link; ?>">
                    <img src="<?php echo $img['url']?>" alt="Mạng xã hội">
                  </a>
                </li>
              <?php } ?>
            </ul>
          <?php } ?>
        </div>
      </div>
      <div class="box-footer-left">
        <div class="ttl-footer js-ttl-footer sp">Thông tin</div>
        <div class="js-accordion">
          <?php echo $thong_tin_footer;?>
          <div class="d-flex copyright">
            <p id="logo-bct">
              <a href="<?php echo $link_bct; ?>">
                <img src="<?php echo $logo_bct['url']?>" alt="<?php echo $tencongty; ?>" width="169" height="65">
              </a>
            </p>
            <div class="txt-copyright"><?php echo $copyright;?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>
<?php ?>
<script>
  var JS_APP_URL = '<?php echo APP_URL ?>';
</script>
<script src="<?php echo APP_ASSETS; ?>js/common.min.js?v=<?php echo APP_VER ?>"></script>


