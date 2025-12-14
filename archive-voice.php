<?php

/**
 * お客様の声 アーカイブ
 * post_type: case
 */
get_header();
?>

<main class="voice-archive">

    <!-- ページタイトルエリア -->
    <section class="page-hero page-hero--voice">
        <div class="container">
            <h1 class="page-hero__title">お客様の声</h1>
            <p class="page-hero__lead">
                さくら整体院に通われている方からいただいた、実際のお声をご紹介します。<br>
                つらかったお悩みが、どのように変化していったのか、ぜひご参考ください。
            </p>
        </div>
    </section>

    <!-- お客様の声一覧 -->
    <section class="voice-list">
        <div class="container">

            <?php if (have_posts()) : ?>

                <div class="voice-list__grid">
                    <?php
                    while (have_posts()) :
                        the_post();

                        // ▼ ACFなどで追加している項目があればここで取得
                        // 例）フィールド名は適宜あなたの環境に合わせて変えてください
                        $area   = get_field('name');   // 例：福岡市在住
                        $age    = get_field('age');    // 例：30代
                        $gender = get_field('gender'); // 例：女性
                        $job    = get_field('working');    // 例：デスクワーク
                        $symptom = get_field('case'); // 例：首・肩こり / 頭痛
                    ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('voice-card'); ?>>

                            <!-- 上部：基本情報 -->
                            <header class="voice-card__header">
                                <p class="voice-card__area">
                                    <?php if ($name) : ?>
                                        <?php echo esc_html($name); ?>
                                    <?php endif; ?>
                                </p>

                                <?php if ($age || $gender || $job) : ?>
                                    <p class="voice-card__profile">
                                        <?php if ($age) : ?>
                                            <?php echo esc_html($age); ?>
                                        <?php endif; ?>
                                        <?php if ($gender) : ?>
                                            ・<?php echo esc_html($gender); ?>
                                        <?php endif; ?>
                                        <?php if ($job) : ?>
                                            / <?php echo esc_html($job); ?>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ($symptom) : ?>
                                    <p class="voice-card__symptom">
                                        <?php echo esc_html($symptom); ?>
                                    </p>
                                <?php endif; ?>

                                <h2 class="voice-card__title">
                                    <?php the_title(); ?>
                                </h2>
                            </header>

                            <!-- 本文（抜粋 or 一部） -->
                            <div class="voice-card__content">
                                <?php
                                // 固定長にしたいなら the_excerpt() でもOK
                                the_field('comment');
                                ?>
                            </div>

                        </article>
                    <?php endwhile; ?>
                </div><!-- /.voice-list__grid -->

                <!-- ページネーション -->
                <div class="voice-archive__pagination">
                    <?php
                    the_posts_pagination(array(
                        'mid_size'           => 1,
                        'prev_text'          => '&lt; 前のページ',
                        'next_text'          => '次のページ &gt;',
                        'screen_reader_text' => 'お客様の声ページ送り',
                    ));
                    ?>
                </div>

            <?php else : ?>

                <p class="voice-archive__empty">
                    まだお客様の声は登録されていません。
                </p>

            <?php endif; ?>

        </div><!-- /.container -->
    </section>

</main>

<?php get_footer(); ?>