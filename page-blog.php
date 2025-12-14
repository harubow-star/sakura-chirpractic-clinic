<?php
get_header();
$current_page_id = get_queried_object_id();
?>

<!-- ヒーロー部分 -->
<section class="hero">
    <div class="mainimage">
        <img src="<?php echo get_theme_file_uri('images/blog-hero.png') ?>" alt="施術様子" />
    </div>
</section>

<main class="blog">
    <!-- ページヘッダー -->
    <section class="blog-header">
        <div class="container">
            <h1>ブログ</h1>
            <p>
                さくら鍼灸整骨院からのお知らせや、セルフケア・健康情報をお届けします。
            </p>
        </div>
    </section>

    <!-- レイアウト：メイン + サイドバー -->
    <div class="blog-layout">
        <div class="container">
            <!-- メインカラム -->
            <div class="blog-main">
                <?php
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

                $current_blog_cat = isset($_GET['blog_cat']) ? (int) $_GET['blog_cat'] : 0;

                $args = array(
                    'posts_per_page' => 6,
                    'paged' => $paged,
                    'post_type' => 'blog',
                    'orderby' => 'date',
                    'order' => 'DESC',
                );

                if ($current_blog_cat) {
                    $args['meta_query'] = array(
                        array(
                            'key' => 'category',
                            'value'    => '"' . $current_blog_cat . '"',
                            'compare'    => 'LIKE',
                        ),
                    );
                }

                $blog = new WP_Query($args);

                if ($blog->have_posts()) {
                    while ($blog->have_posts()) {
                        $blog->the_post();
                ?>
                        <article class="blog-card">
                            <a href="<?php the_permalink(); ?>" class="blog-card__link">
                                <div class="blog-card__thumb">
                                    <?php
                                    $thumb_url = get_the_post_thumbnail_url(null, 'medium');

                                    // サムネイルが設定されていない時のデフォルト画像
                                    if (!$thumb_url) {
                                        $thumb_url = get_theme_file_uri('/images/sample-blog-03.jpg');
                                    }
                                    ?>

                                    <img
                                        src="<?php echo esc_url($thumb_url); ?>"
                                        alt="<?php echo esc_attr(get_the_title()); ?>">
                                </div>
                                <div class="blog-card__body">
                                    <div class="blog-card__meta">
                                        <span class="blog-card__cat"><?php
                                                                        $cats = get_field('category');

                                                                        if ($cats) {

                                                                            // 複数選択（配列）の場合
                                                                            if (is_array($cats)) {
                                                                                $labels = array();

                                                                                foreach ($cats as $cat) {
                                                                                    // Post Object 形式（WP_Post）の場合
                                                                                    if ($cat instanceof WP_Post) {
                                                                                        $labels[] = get_the_title($cat); // 投稿タイトルを文字列に
                                                                                    }
                                                                                    // Taxonomy Term オブジェクトの場合（$cat->name がある）
                                                                                    elseif (is_object($cat) && isset($cat->name)) {
                                                                                        $labels[] = $cat->name;
                                                                                    }
                                                                                    // それ以外（IDや文字列）の場合
                                                                                    else {
                                                                                        $labels[] = (string) $cat;
                                                                                    }
                                                                                }

                                                                                echo esc_html(implode(' / ', $labels));

                                                                                // 単一選択の場合
                                                                            } else {
                                                                                if ($cats instanceof WP_Post) {
                                                                                    echo esc_html(get_the_title($cats));
                                                                                } elseif (is_object($cats) && isset($cats->name)) {
                                                                                    echo esc_html($cats->name);
                                                                                } else {
                                                                                    echo esc_html((string) $cats);
                                                                                }
                                                                            }
                                                                        }
                                                                        ?></span>
                                    </div>
                                    <!-- the_title() に差し替え予定 -->
                                    <h2 class="blog-card__title">
                                        <?php the_title(); ?>
                                    </h2>
                                    <!-- the_excerpt() に差し替え予定 -->
                                    <p class="blog-card__excerpt">
                                        <?php the_excerpt(); ?>
                                    </p>
                                    <span class="blog-card__more">続きを読む</span>
                                </div>
                            </a>
                        </article>
                <?php
                    }
                    global $wp_query;
                    $orig_query = $wp_query;
                    $wp_query = $blog;

                    the_posts_pagination(array(
                        'mid_size' => 2,
                        'prev_text' => '＜ 前へ',
                        'mext_tet' => '次へ ＞',
                    ));

                    $wp_wuery = $orig_query;
                    wp_reset_postdata();
                }
                ?>
            </div>
            <!-- /.blog-main -->

            <!-- サイドバー -->
            <aside class="blog-sidebar">
                <!-- カテゴリー一覧（wp_list_categories() に差し替え予定） -->
                <section class="sidebar-section sidebar-categories">
                    <h2>カテゴリー</h2>
                    <ul>
                        <?php
                        $current_blog_cat = isset($_GET['blog_cat'])
                            ? sanitize_text_field($_GET['blog_cat'])
                            : '';

                        $base_url = get_permalink($current_page_id);

                        // 「すべての記事」
                        $all_class = $current_blog_cat === '' ? ' class="is-current"' : '';
                        ?>
                        <li<?php echo $all_class; ?>>
                            <a href="<?php echo esc_url($base_url); ?>">すべての記事</a>
                            </li>

                            <?php
                            // ★ カテゴリ用カスタム投稿を取得
                            $cat_posts = get_posts(array(
                                'post_type'      => 'blog_category',
                                'posts_per_page' => -1,
                                'orderby'        => 'menu_order',
                                'order'          => 'ASC',
                            ));

                            if ($cat_posts) :
                                foreach ($cat_posts as $cat_post) :
                                    // URLに載せる値 → ここでは「ID」を使う
                                    $value = $cat_post->ID;
                                    $label = get_the_title($cat_post);

                                    $url   = add_query_arg('blog_cat', $value, $base_url);
                                    $class = ($current_blog_cat == $value) ? ' class="is-current"' : '';
                            ?>
                                    <li<?php echo $class; ?>>
                                        <a href="<?php echo esc_url($url); ?>">
                                            <?php echo esc_html($label); ?>
                                        </a>
                                        </li>
                                <?php
                                endforeach;
                            endif;
                                ?>
                    </ul>
                </section>

                <!-- 最近の投稿（wp_get_recent_posts() などに差し替え予定） -->
                <section class="sidebar-section sidebar-recent">
                    <h2>最近の投稿</h2>
                    <ul>
                        <?php
                        // カスタム投稿「blog」の最新3件を取得
                        $recent = new WP_Query(array(
                            'post_type'      => 'blog',
                            'posts_per_page' => 3,
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        ));

                        if ($recent->have_posts()) :
                            while ($recent->have_posts()) : $recent->the_post(); ?>
                                <li>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </li>
                            <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            ?>
                            <li>まだ投稿がありません。</li>
                        <?php endif; ?>
                    </ul>
                </section>
            </aside>
            <!-- /.blog-sidebar -->
        </div>
        <!-- /.container -->
    </div>
    <!-- /.blog-layout -->
</main>

<?php get_footer(); ?>