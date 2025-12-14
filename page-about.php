<?php get_header(); ?>

<!-- ヒーロー部分 -->
<section class="hero">
    <div class="mainimage">
        <img src="<?php echo get_theme_file_uri('images/about-hero.png') ?>" alt="施術様子" />
    </div>
</section>

<section class="about-main">
    <div class="title">
        <h2>
            さくら鍼灸整骨院では、整骨・鍼灸治療に加えて、
            内臓バランスなど美容をサポートするメニューまで、
            お身体全体をトータルでケアできる体制を整えています。
        </h2>
    </div>
    <!-- /.tit -->
    <div class="subtitle">
        <p>
            さくら整体院では、「根本から良くすること」を大切にしています。
            その場しのぎの痛みの軽減ではなく、時間をかけて原因を見極め、
            原因そのものにアプローチする施術で、根本改善を目指します。
            急に出てきたつらい痛みから、長年続いている慢性的な不調まで、
            「少しでも気になる…」という症状があれば、どうぞご相談ください。
        </p>
    </div>
    <!-- /.subtitle -->
</section>

<hr />

<?php
$postCase = new WP_Query(array(
    'post_type' => 'case',
    'orderby' => 'title',
    'order' => 'ASC'
));

if ($postCase->have_posts()) {
    while ($postCase->have_posts()) {
        $postCase->the_post();
?>
        <section class="case case-lower-back">
            <div class="container">
                <div class="title">
                    <h2><?php the_title(); ?></h2>
                </div>
                <!-- /.title -->
                <div class="text">
                    <p>
                        <?php the_field('main_text') ?>
                    </p>
                </div>
                <!-- /.text -->
                <div class="main-case-box">
                    <p class="message">主な症例</p>
                    <p>
                        <?php the_field('main_cases') ?>
                    </p>
                </div>
                <!-- /.main-case -->
                <div class="case-image">
                    <?php the_post_thumbnail('midium') ?>
                </div>
                <!-- /.case-image -->
            </div>
            <!-- /.container -->
        </section>
        <!-- /.case -->

<?php
    }
    wp_reset_postdata();
}

?>

<!-- /.case -->
<hr />

<div class="price-button">
    <button>料金についてみる</button>
</div>
<!-- /.price-button -->

<?php get_footer(); ?>