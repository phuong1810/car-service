<?php
$thisPageName = 'lien-he';
include_once(dirname(__DIR__) . '/app_config.php');
include(APP_PATH . 'libs/head.php');


$mota_lh = get_field('mota_lh', 'option');
$hinh_anh = get_field('hinh_anh', 'option');
$name_lh = get_field('name_lh', 'option');
$dia_chi = get_field('dia_chi', 'option');
$gio_lam_viec = get_field('gio_lam_viec', 'option');
$dien_thoai = get_field('dien_thoai', 'option');
$link_google_maps = get_field('link_google_maps', 'option');
$iframe_map = get_field('iframe_map', 'option');
?>
<link rel="stylesheet" href="<?php echo APP_ASSETS ?>css/page/lien-he.min.css?v=<?php echo APP_VER ?>">
<style>
  .box-top-item-button {
    background: #239F40;
    text-align: center;
    color: #fff !important;
    padding: 0 !important;
    margin-top: 15px;
    background-image: none !important;
  }
</style>
</head>

<body id="lien-he" class="lien-he">
  <?php include(APP_PATH . 'libs/header.php'); ?>
  <main id="wrap">
    <div class="sec-breadcrumb">
      <div class="c-breadcrumb">
        <ul class="c-breadcrumb__inner">
          <li class="item">
            <a href="<?php echo APP_URL ?>" class="link">Trang chủ</a>
          </li>
          <li class="item">Liên hệ</li>
        </ul>
      </div>
    </div>
    <div class="inner_1232">
      <div class="d-flex">
        <div class="col-left">
          <div class="c-box box-map">
            <?php echo $iframe_map; ?>
          </div>
          <div class="c-box box-thongtin">
            <div class="item-daily">
              <h3 class="daily-ttl"> <?php echo $name_lh; ?></h3>
              <p class="daily-address"> <?php echo $dia_chi; ?></p>
              <p class="daily-clock"> <?php echo $gio_lam_viec; ?></p>
              <p class="d-flex justify-content-between mb-0">
                <a class="daily-phone" href="tel: <?php echo $dien_thoai; ?>"> <?php echo $dien_thoai; ?></a>
                <a class="daily-map" target="_blank" href=" <?php echo $link_google_maps; ?>" rel="noopener nofollow">Xem chỉ đường</a>
              </p>
            </div>
          </div>
        </div>
        <div class="col-right">
          <div class="c-box box-form">
            <div class="ttl">THÔNG TIN LIÊN HỆ</div>
            <div class="desc">
            <?php echo $mota_lh; ?>
            </div>
            <form class="lh">
              <input type="text" placeholder="Họ và tên quý khách">
              <input type="text" placeholder="Số điện thoại">
              <input type="text" placeholder="Địa chỉ">
              <div class="c-radio">
                <label>
                  <input type="radio" name="color" value="red" checked>
                  Sản phẩm
                </label>
                <label>
                  <input type="radio" name="color" value="red" checked>
                  Dịch vụ
                </label>
                <label>
                  <input type="radio" name="color" value="red" checked>
                  Góp ý
                </label>
              </div>

              <textarea type="text" placeholder="Ghi chú"></textarea>
              <div class="button-lh"><button>GỬI LIÊN HỆ</button></div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </main>
  <?php include(APP_PATH . 'libs/footer.php'); ?>
</body>
</html>