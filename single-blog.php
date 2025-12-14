<?php
// single-blog.php
get_header();
?>

<main class="blog-single">
    <div class="container">

        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class('blog-single__article'); ?>>

                    <!-- タイトル -->
                    <header class="blog-single__header">
                        <h1 class="blog-single__title"><?php the_title(); ?></h1>

                        <div class="blog-single__meta">
                            <time class="blog-single__date" datetime="<?php echo get_the_date('c'); ?>">
                                <?php echo get_the_date('Y.m.d'); ?>
                            </time>

                            <?php
                            // ACFのカテゴリ表示（一覧で使っていたものを流用）
                            $cats = get_field('category');
                            if ($cats) :
                            ?>
                                <span class="blog-single__cat">
                                    <?php
                                    if (is_array($cats)) {
                                        $labels = array();
                                        foreach ($cats as $cat) {
                                            if ($cat instanceof WP_Post) {
                                                $labels[] = get_the_title($cat);
                                            } elseif (is_object($cat) && isset($cat->name)) {
                                                $labels[] = $cat->name;
                                            } else {
                                                $labels[] = (string) $cat;
                                            }
                                        }
                                        echo esc_html(implode(' / ', $labels));
                                    } else {
                                        if ($cats instanceof WP_Post) {
                                            echo esc_html(get_the_title($cats));
                                        } elseif (is_object($cats) && isset($cats->name)) {
                                            echo esc_html($cats->name);
                                        } else {
                                            echo esc_html((string) $cats);
                                        }
                                    }
                                    ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </header>

                    <!-- アイキャッチ -->
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="blog-single__thumb">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <!-- 本文 -->
                    <div class="blog-single__content">
                        <?php the_content(); ?>
                    </div>

                    <!-- 前後記事ナビ -->
                    <nav class="blog-single__nav">
                        <div class="blog-single__nav-prev">
                            <?php previous_post_link('%link', '＜ 前の記事'); ?>
                        </div>
                        <div class="blog-single__nav-next">
                            <?php next_post_link('%link', '次の記事 ＞'); ?>
                        </div>
                    </nav>

                    <!-- 一覧へ戻る -->
                    <div class="blog-single__back">
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('blog'))); ?>">
                            記事一覧に戻る
                        </a>
                    </div>

                </article>

            <?php endwhile; ?>
        <?php else : ?>

            <p>記事が見つかりませんでした。</p>

        <?php endif; ?>

    </div><!-- /.container -->
</main>

<?php get_footer(); ?>