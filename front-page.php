<?php get_header(); ?>

<!-- ヒーロー部分 -->
<section class="hero">
    <div class="mainimage">
        <img src="<?php echo get_theme_file_uri('images/mainimage.png'); ?>" alt="施術様子" />
    </div>
</section>

<!-- メイン -->
<section class="main">
    <div class="container one">
        <div class="subtitle">
            <h3>
                ぎっくり腰・寝違えなど急な不調に、負担をおさえた鍼施術でサポート
            </h3>
        </div>
        <!-- /.subtitle -->
        <div class="text">
            <p>
                博多区のさくら整体院では、ぎっくり腰や寝違えなどの急な痛みに対して、鍼灸施術でのケアを行っています。急性症状との相性が良い鍼灸は、つらい状態で来院された方でも、施術後には「だいぶ楽になった」と感じていただけることが多い施術です。
                「急性症状＝まずは病院へ」とお考えの方もいらっしゃると思いますが、その前に一度当院へご相談ください。レントゲン検査などが必要と判断される場合には、信頼のおける整形外科をご紹介することも可能です。
            </p>
        </div>
        <!-- /.text -->
        <div class="btn-more">
            <a href="<?php echo esc_url(home_url('/treatment/')); ?>" class="btn-more__link">
                急性症状には鍼施術
            </a>
        </div>
        <!-- /.btn-more -->
        <div class="main-visual">
            <!-- 右側に表示したいイメージ画像 -->
            <img src="<?php echo get_theme_file_uri('images/low-back-pain.jpg') ?>" alt="施術の様子" />
        </div>
        <!-- /.main-visual -->
    </div>
    <!-- /.container -->
    <div class="container two">
        <div class="subtitle">
            <h3>
                博多区エリアで、スポーツによるケガ・慢性的な痛みまで幅広く対応
            </h3>
        </div>
        <!-- /.subtitle -->
        <div class="text">
            <p>
                ケガをした際には、まず安静にすることが大切です。
                しかし「大事な試合までにどうしても間に合わせたい」「チームに迷惑をかけたくない」など、スポーツに打ち込む方であれば、できるだけ早い回復を望まれるのは当然のことだと思います。
                博多区のさくら整体院では、手技と鍼灸を組み合わせた施術で、少しでも早く競技に復帰できるようサポートしています。
            </p>
        </div>
        <!-- /.text -->
        <div class="btn-more">
            <a href="<?php echo esc_url(home_url('/about/')); ?>" class="btn-more__link">
                博多区でケガの施術は当院へ
            </a>
        </div>
        <!-- /.btn-more -->
        <div class="main-visual">
            <!-- 右側に表示したいイメージ画像 -->
            <img src="<?php echo get_theme_file_uri('images/sports-injuries.jpg') ?>" alt="施術の様子" />
        </div>
        <!-- /.main-visual -->
    </div>
    <!-- /.container -->
</section>
<!-- /.main -->
<!-- tretment menu -->
<section class="treatment-menu">
    <div class="title">
        <h2>こんなお悩みありませんか？</h2>
    </div>
    <!-- /.title -->
    <div class="container">
        <ul>
            <?php

            $postCase = new WP_Query(array(
                'post_type' => 'case',
                'posts_per_page' => 6,
                'orderby' => 'title',
                'order' => 'ASC'
            ));

            if ($postCase->have_posts()) {
                while ($postCase->have_posts()) {
                    $postCase->the_post();
            ?>
                    <li class="card">
                        <div class="card-body">
                            <div class="subtitle">
                                <h3><?php the_title(); ?></h3>
                            </div>
                            <!-- /.subtitle -->
                            <div class="text">
                                <p>
                                    <?php the_field('sub_title') ?>
                                </p>
                            </div>
                        </div>
                        <!-- /.card-body -->
                        <!-- /.text -->
                        <div class="symptoms">
                            <?php the_post_thumbnail('medium') ?>
                        </div>
                        <!-- /.symptoms -->
                    </li>

            <?php
                }
                wp_reset_postdata();
            }

            ?>
        </ul>
    </div>
    <!-- /.container -->
    <div class="more-btn">
        <button onclick="">施術内容について</button>
    </div>
    <!-- /.more-btn -->
</section>
<!-- /.treatment-menu -->

<!-- news -->
<section class="news">
    <div class="container">
        <h2>お知らせ</h2>
    </div>
    <!-- /.container -->
    <ul>
        <?php
        // 1. blog_category CPT の中から「news（お知らせ）」を探す
        $news_category = get_page_by_path('news', OBJECT, 'blog_category');
        // ↑ 'news' は「お知らせ」カテゴリ用CPTのスラッグ（例）

        if ($news_category) {

            $news_id = $news_category->ID;

            // 2. ブログCPTから「category に news が含まれているもの」だけを取得
            $news_query = new WP_Query(array(
                'post_type'      => 'blog',
                'posts_per_page' => 3,          // トップには最新3件だけ
                'orderby'        => 'date',
                'order'          => 'DESC',
                'meta_query'     => array(
                    array(
                        'key'     => 'category',               // ACFフィールド名
                        'value'   => '"' . $news_id . '"',     // "20" のようにIDを含むかどうか
                        'compare' => 'LIKE',                   // 単一/複数どちらにも対応
                    ),
                ),
            ));

            if ($news_query->have_posts()) :
                while ($news_query->have_posts()) :
                    $news_query->the_post();
        ?>
                    <li>
                        <div class="news-item">
                            <div class="items-img">
                                <?php the_post_thumbnail('medium') ?>
                            </div>
                            <div class="item-title">
                                <h3><?php the_title(); ?></h3>
                            </div>
                            <!-- /.item-title -->
                            <div class="item-date">
                                <p>2025.11.30</p>
                            </div>
                            <!-- /.item-date -->
                        </div>
                        <!-- /.news-item -->
                    </li>

                <?php
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <li class="top-news__item">現在、お知らせはありません。</li>
            <?php
            endif;
        } else {
            // 「news」カテゴリ自体が存在しない場合
            ?>
            <li class="top-news__item">お知らせカテゴリがまだ登録されていません。</li>
        <?php
        }
        ?>


    </ul>
    <div class="more-btn">
        <a href="<?php echo site_url('/blog') ?>">他の記事を見る</a>
    </div>
    <!-- /.more-btn -->
</section>
<!-- /.news -->

<!-- お客様の声 -->
<section class="voice">
    <div class="container">
        <!-- セクションヘッダー -->
        <div class="voice-header">
            <h2>お客様の声</h2>
            <p>
                さくら鍼灸整骨院に通われている患者さまからいただいたご感想の一部をご紹介します。
            </p>
        </div>

        <!-- お客様の声リスト -->

        <div class="voice-list">

            <?php
            $postCase = new WP_Query(array(
                'post_type' => 'voice',
                'posts_per_page' => 3,
                'orderby' => 'title',
                'order' => 'ASC'
            ));

            if ($postCase->have_posts()) {
                while ($postCase->have_posts()) {
                    $postCase->the_post();

            ?>
                    <article class="voice-card">
                        <div class="voice-card__meta">
                            <p class="voice-card__name"><?php the_title(); ?></p>
                            <p class="voice-card__profile">
                                <?php the_field('age'); ?>・<?php the_field('gender'); ?> / <?php the_field('working'); ?>
                            </p>
                            <p class="voice-card__tag"><?php the_field('case'); ?></p>
                        </div>
                        <div class="voice-card__body">
                            <h3 class="voice-card__title">
                                <?php the_field('title'); ?>
                            </h3>
                            <p class="voice-card__text">
                                <?php the_field('comment'); ?>
                            </p>
                        </div>
                    </article>
            <?php
                }
                wp_reset_postdata();
            }
            ?>
        </div>

        <div class="voice-more">
            <a href="/voice/" class="voice-more__link">もっとお客様の声を見る</a>
        </div>
    </div>
</section>
<!-- お客様の声 -->

<?php get_footer(); ?>