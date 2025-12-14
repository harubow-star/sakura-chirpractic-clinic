<?php

function sakura_chiropractic_clinic() {

    // GSAP 本体
    wp_enqueue_script(
        'gsap',
        'https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js',
        array(),   // 依存スクリプトなし
        null,      // バージョン（CDNなら null でOK）
        true       // フッターで読み込み
    );

    // ScrollTrigger プラグイン（gsap に依存）
    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js',
        array('gsap'), // 先に 'gsap' を読む
        null,
        true
    );

    // あなたの main.js（gsap & ScrollTrigger に依存）
    wp_enqueue_script(
        'main-script',
        get_theme_file_uri('/js/main.js'),
        array('gsap', 'gsap-scrolltrigger'), // これらの後に読み込む
        true
    );

    // CSS
    wp_enqueue_style(
        'main-styles',
        get_theme_file_uri('/css/style.css'),
        array(),
    );
}
add_action('wp_enqueue_scripts', 'sakura_chiropractic_clinic');

add_filter('show_admin_bar', '__return_true');

function sakura_post_types() {
    // ブログカテゴリー
    register_post_type('blog_category', array(
        'public' => true,
        'has_archive' => true,
        'supports' => array(
            'title',
            'editor'
        ),
        'rewrite' => array('slug' => 'blog-category'),
        'show_in_rest' => true,
        'labels' => array(
            'name' => 'ブログカテゴリー',
            'add_new_item' => '新規追加',
            'edit_item' => '編集',
            'all_items' => '一覧を表示',
            'singular_name' => 'ブログカテゴリー'
        ),
        'menu_icon' => 'dashicons-category',
    ));

    //　ブログ
    register_post_type('blog', array(
        'public' => true,
        'has_archive' => false,
        'supports' => array(
            'title',
            'editor',
            'thumbnail'
        ),
        'rewrite' => array('slug' => 'blog'),
        'show_in_rest' => true,
        'labels' => array(
            'name' => 'ブログ',
            'add_new_item' => '新規追加',
            'edit_item' => '編集',
            'all_items' => '一覧を表示',
            'singular_name' => 'ブログ'
        ),
        'menu_icon' => 'dashicons-welcome-write-blog',
    ));

    //　症例事例
    register_post_type('case', array(
        'public' => true,
        'has_archive' => false,
        'supports' => array(
            'title',
            'editor',
            'thumbnail'
        ),
        'rewrite' => array('slug' => 'case'),
        'show_in_rest' => true,
        'labels' => array(
            'name' => '症例事例',
            'add_new_item' => '新規追加',
            'edit_item' => '編集',
            'all_items' => '一覧を表示',
            'singular_name' => '症例事例'
        ),
        'menu_icon' => 'dashicons-tag',
    ));

    //　お客様の声
    register_post_type('voice', array(
        'public' => true,
        'has_archive' => true,
        'supports' => array(
            'title',
            'editor',
        ),
        'rewrite' => array('slug' => 'voice'),
        'show_in_rest' => true,
        'labels' => array(
            'name' => 'お客様の声',
            'add_new_item' => '新規追加',
            'edit_item' => '編集',
            'all_items' => '一覧を表示',
            'singular_name' => 'お客様の声'
        ),
        'menu_icon' => 'dashicons-businessperson',
    ));
}

add_action('init', 'sakura_post_types');

function univarsity_features() {
    // register_nav_menu('headerMenuLocation', 'Header Menu Location');
    // register_nav_menu('footerLocationOne', 'footer Location One');
    // register_nav_menu('footerLocationTwo', 'footer Location Two');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_image_size('thumnail-image', 400, 260, true);
    // add_image_size('professorPortrait', 480, 650, true);
    // add_image_size('pageBanner', 1500, 350, true);
}

add_action('after_setup_theme', 'univarsity_features');
