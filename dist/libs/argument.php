<?php
$pagename = str_replace(array('/', '.php'), '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$pagename = $pagename ? $pagename : 'default';
$pagename = (isset($thisPageName)) ? $thisPageName : $pagename;
$seo_page = get_field('seo_page', 'option');

foreach ($seo_page as $v) {
  if ($v['title_link'] === $thisPageName) {
    switch ($thisPageName) {
      case 'gioi-thieu':
      case 'tin-tuc':
      case 'trang-chu':
      case 'san-pham':
      case 'lien-he':
      case 'dich-vu':
        $titlepage = $v['title'];
        $desPage = $v['desc'];
        $keyPage = $v['keywords'];
        break;
    }
    break;
  }
}




// switch ($pagename) {
//   case '':
//     if (empty($titlepage)) $titlepage = 'TEIN Việt Nam | Giảm Xóc Êm Ái Số 1 Nhật Bản';
//     if (empty($desPage)) $desPage = 'Giải pháp giảm xóc tối ưu cho xe của bạn.';
//     if (empty($keyPage)) $keyPage = '';
//     if (empty($txtH1)) $txtH1 = '';
//     break;

//   case '404':
//     if (empty($titlepage)) $titlepage = '404エラー（Not Found）';
//     if (empty($desPage)) $desPage = '';
//     if (empty($keyPage)) $keyPage = '';
//     if (empty($txtH1)) $txtH1 = '';
//     break;
//   default:
//     if (empty($titlepage)) $titlepage = 'TEIN Việt Nam | Giảm Xóc Êm Ái Số 1 Nhật Bản';
//     if (empty($desPage)) $desPage = 'Giải pháp giảm xóc tối ưu cho xe của bạn.';
//     if (empty($keyPage)) $keyPage = '';
//     if (empty($txtH1)) $txtH1 = '';
// }

if (defined("ABSPATH")) {
  // IN WP
  if (is_singular()) {
    // ALL SINGLE
    $titlepage = get_field('tp_meta_title') ? get_field('tp_meta_title') : esc_html(strip_tags(stripslashes(preg_replace('/\r\n|\n|\r/','', get_the_title())))).'｜Tein';
    $desCnt = mb_substr(preg_replace('/\r\n|\n|\r?\[.*\]/', '', strip_tags($post->post_content)), 0, 120);
    $desPage = get_field('tp_meta_desc') ? get_field('tp_meta_desc') : $desCnt;
  }
}