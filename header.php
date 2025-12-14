<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- <link rel="stylesheet" href="/ccs/style.css" /> -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap"
        rel="stylesheet" />

    <title>Document</title>
    <?php wp_head(); ?>
</head>

<body>
    <header class="site-header">
        <div class="header-top">
            <div class="container">
                <div class="logo">
                    <img src="<?php echo get_theme_file_uri('images/logo.png'); ?>" alt="さくら整体院ロゴ" />
                </div>
                <!-- /.logo -->
                <div class="info">
                    <div class="number">
                        <p>012-345-6789</p>
                    </div>
                    <!-- /.number -->
                    <div class="open-info">
                        <p>月〜金 8:30-12:00 14:00-18:30</p>
                    </div>
                    <div class="open-info">
                        <p>※ 土曜 8:30-15:00 日・祝定休</p>
                    </div>
                </div>
                <!-- /.info -->
            </div>
            <!-- /.container -->
        </div>
        <!-- /.header-top -->
    </header>

    <div class="global-nav">
        <nav>
            <button
                class="hamburger js-hamburger"
                aria-expanded="false"
                aria-controls="global-menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <ul>
                <li><a href="<?php echo site_url(); ?>">HOME</a></li>
                <li><a href="<?php echo site_url('/about') ?>">当院について</a></li>
                <li><a href="<?php echo site_url('/treatment') ?>">施術メニュー</a></li>
                <li><a href="<?php echo site_url('/blog') ?>">ブログ</a></li>
            </ul>
        </nav>
    </div>
    <!-- /.header-nav -->