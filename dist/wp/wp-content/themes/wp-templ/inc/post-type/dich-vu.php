<?php
add_action('init', 'create_custom_post_type_dich_vu', 0);
function create_custom_post_type_dich_vu()
{
  register_post_type('dich-vu', array(
    'labels'                  => array(
      'name'                  => __('Dịch vụ'),
      'singular_name'         => __('Dịch vụ'),
      'add_new'               => __('Thêm bài viết mới'),
      'add_new_item'          => __('Thêm Dịch vụ mới'),
      'edit_item'             => __('Sửa Dịch vụ'),
      'new_item'              => __('Các bài viết Dịch vụ mới'),
      'view_item'             => __('Xem bài viết Dịch vụ'),
      'search_staff'          => __('Tìm bài viết Dịch vụ'),
      'not_found'             => __('Chưa có bài viết Dịch vụ nào'),
      'not_found_in_trash'    => __('Chưa có bài viết Dịch vụ nào trong thùng rác'),
      'parent_item_colon'     => ''
    ),
    'public'                  => true,
    'rewrite'                 => true,
    'show_ui'                 => true,
    'supports'                => array('title', 'editor', 'thumbnail', 'revisions'),
    'query_var'               => true,
    'menu_icon'               => 'dashicons-welcome-write-blog',
    'has_archive'             => true,
    'hierarchical'            => true,
    'menu_position'           => 5,
    'capability_type'         => 'post',
    // 'map_meta_cap'            => true, // For role permission
    'show_in_admin_bar'       => true,
    'publicly_queryable'      => true,
    // 'show_in_rest'            => true, // For Gutenberg block editor
  ));
}

// Taxonomy as Category
add_action('init', 'create_custom_tax_dichvucat', 0);
function create_custom_tax_dichvucat()
{
  register_taxonomy('dichvucat', 'dich-vu', array(
    'labels'                  => array(
      'name'                  => __('Danh mục Dịch vụ'),
      'menu_name'             => __('Danh mục Dịch vụ'),
      'edit_item'             => __('Sửa danh mục Dịch vụ'),
      'all_items'             => __('Danh mục Dịch vụ'),
      'parent_item'           => __('Danh mục cha'),
      'add_new_item'          => __('Thêm danh mục Dịch vụ'),
      'search_items'          => __('Danh mục Dịch vụ'),
      'singular_name'         => __('Danh mục Dịch vụ'),
      'parent_item_colon'     => __('Danh mục cha:'),
    ),
    'show_ui'                 => true,
    'rewrite'                 => array('slug' => 'danh-muc-dich-vu'),
    'query_var'               => true,
    'has_archive'             => true,
    'hierarchical'            => true,
    'show_admin_column'       => true,
    // 'show_in_rest'            => true, // For Gutenberg block editor
  ));
}
