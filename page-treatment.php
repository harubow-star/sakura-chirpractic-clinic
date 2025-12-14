<?php
/*
Template Name: 施術メニュー
*/
get_header();
?>

<main class="treatment-page">

    <!-- ヒーロー部分 -->
    <section class="hero">
        <div class="mainimage">
            <img src="<?php echo get_theme_file_uri('/images/sijyutu-hero.png') ?>" alt="施術様子" />
        </div>
    </section>

    <!-- ページタイトル / ヒーロー -->
    <section class="page-hero page-hero--treatment">
        <div class="container">
            <h1 class="page-hero__title">施術メニュー</h1>
            <p class="page-hero__lead">
                さくら鍼灸整骨院では、症状やお悩みに合わせて<br>
                整骨・鍼灸・スポーツケア・産前産後ケアなど、複数のメニューをご用意しています。<br>
                「どのメニューを選べばいいかわからない」という方も、まずはお気軽にご相談ください。
            </p>
        </div>
    </section>

    <!-- ページ内メニューリンク -->
    <section class="treatment-nav">
        <div class="container">
            <ul class="treatment-nav__list">
                <li><a href="#menu-seitai">整体・骨盤調整</a></li>
                <li><a href="#menu-shinkyu">鍼灸治療</a></li>
                <li><a href="#menu-sports">スポーツケア</a></li>
                <li><a href="#menu-beauty">美容メニュー</a></li>
            </ul>
        </div>
    </section>

    <!-- メニュー① 整体・骨盤調整 -->
    <section class="treatment-block" id="menu-seitai">
        <div class="container treatment-block__inner">
            <div class="treatment-block__text">
                <h2 class="treatment-block__title">整体・骨盤調整</h2>
                <p class="treatment-block__catch">
                    日常のクセや姿勢の乱れからくる、慢性的なコリや痛みに。
                </p>
                <p class="treatment-block__desc">
                    長時間のデスクワークや同じ姿勢が続くことで、背骨や骨盤のバランスが崩れると、
                    腰痛・肩こり・首のこり・頭痛など、さまざまな不調につながります。<br>
                    当院の整体・骨盤調整は、バキバキしないやさしい施術を基本としながら、
                    お一人おひとりの姿勢や筋肉の状態を確認し、負担の少ない方法で全身のバランスを整えていきます。
                </p>

                <div class="treatment-block__box">
                    <p class="treatment-block__box-title">こんな方におすすめです</p>
                    <ul class="treatment-block__list">
                        <li>慢性的な肩こり・腰痛がなかなか良くならない</li>
                        <li>朝起きると身体が重だるく、スッキリしない</li>
                        <li>猫背・反り腰・姿勢のゆがみが気になる</li>
                        <li>整体が初めてで、やさしい施術から試したい</li>
                    </ul>
                </div>

                <div class="btn-more">
                    <a href="<?php echo esc_url(home_url('/price/')); ?>" class="btn-more__link">
                        整体・骨盤調整の料金を見る
                    </a>
                </div>
            </div>

            <div class="treatment-block__image">
                <img src="<?php echo esc_url(get_theme_file_uri('/images/menu-seitai.jpg')); ?>" alt="整体・骨盤調整の施術イメージ">
            </div>
        </div>
    </section>

    <!-- メニュー② 鍼灸治療 -->
    <section class="treatment-block treatment-block--reverse" id="menu-shinkyu">
        <div class="container treatment-block__inner">
            <div class="treatment-block__text">
                <h2 class="treatment-block__title">鍼灸治療</h2>
                <p class="treatment-block__catch">
                    ぎっくり腰・寝違えなどの急性症状から、慢性的な不調まで。
                </p>
                <p class="treatment-block__desc">
                    鍼灸は、筋肉の緊張をやわらげ、血流を促すことで、つらい痛みやコリの軽減を目指す施術です。<br>
                    さくら鍼灸整骨院では、髪の毛ほどの細い鍼を使用し、刺激の強さもお身体の状態に合わせて調整しますので、
                    鍼が初めての方や痛みに敏感な方でも安心して受けていただけます。
                </p>

                <div class="treatment-block__box">
                    <p class="treatment-block__box-title">こんな症状でお悩みの方に</p>
                    <ul class="treatment-block__list">
                        <li>ぎっくり腰・寝違えなど急な痛みが出てしまった</li>
                        <li>肩・首のコリからくる頭痛がつらい</li>
                        <li>手足のしびれ・重だるさが気になる</li>
                        <li>自律神経の乱れからくる不調（だるさ・不眠 など）</li>
                    </ul>
                </div>

                <div class="btn-more">
                    <a href="<?php echo esc_url(home_url('/price/')); ?>" class="btn-more__link">
                        鍼灸治療の料金を見る
                    </a>
                </div>
            </div>

            <div class="treatment-block__image">
                <img src="<?php echo esc_url(get_theme_file_uri('/images/menu-shinkyu.jpg')); ?>" alt="鍼灸治療の施術イメージ">
            </div>
        </div>
    </section>

    <!-- メニュー③ スポーツケア -->
    <section class="treatment-block" id="menu-sports">
        <div class="container treatment-block__inner">
            <div class="treatment-block__text">
                <h2 class="treatment-block__title">スポーツケア</h2>
                <p class="treatment-block__catch">
                    早期回復と、ケガをくり返さない身体づくりをサポート。
                </p>
                <p class="treatment-block__desc">
                    スポーツ中の捻挫・肉離れ・打撲などのケガはもちろん、
                    同じ動作のくり返しによるオーバーユース（使い過ぎ）が原因の痛みや違和感にも対応しています。<br>
                    痛みを和らげるだけでなく、フォームや柔軟性、筋力のバランスも確認しながら、
                    「ケガをしにくい身体づくり」を一緒に目指していきます。
                </p>

                <div class="treatment-block__box">
                    <p class="treatment-block__box-title">こんなケースでご相談ください</p>
                    <ul class="treatment-block__list">
                        <li>部活・クラブ活動で足首を捻ってしまった</li>
                        <li>大会前に少しでもベストな状態に近づけたい</li>
                        <li>同じ場所の痛みを何度もくり返している</li>
                        <li>運動後のケアやストレッチ方法も知りたい</li>
                    </ul>
                </div>

                <div class="btn-more">
                    <a href="<?php echo esc_url(home_url('/price/')); ?>" class="btn-more__link">
                        スポーツケアの料金を見る
                    </a>
                </div>
            </div>

            <div class="treatment-block__image">
                <img src="<?php echo esc_url(get_theme_file_uri('/images/menu-sports.jpg')); ?>" alt="スポーツケアの施術イメージ">
            </div>
        </div>
    </section>

    <!-- メニュー⑤ 美容メニュー -->
    <section class="treatment-block" id="menu-beauty">
        <div class="container treatment-block__inner">
            <div class="treatment-block__text">
                <h2 class="treatment-block__title">美容メニュー（美容鍼・小顔調整など）</h2>
                <p class="treatment-block__catch">
                    お顔だけでなく、身体の内側から整える「美容 × 整体」のアプローチ。
                </p>
                <p class="treatment-block__desc">
                    お顔のたるみ・むくみ・くすみなどのお悩みに対して、美容鍼や小顔調整などのメニューもご用意しています。<br>
                    一時的な見た目の変化だけを追いかけるのではなく、血行や筋肉の状態、自律神経のバランスなど、
                    お身体の内側から整えることで、より自然で健康的な美しさを目指します。
                </p>

                <div class="treatment-block__box">
                    <p class="treatment-block__box-title">このような方におすすめです</p>
                    <ul class="treatment-block__list">
                        <li>顔のむくみ・たるみ・フェイスラインの崩れが気になる</li>
                        <li>写真やオンライン会議での印象を良くしたい</li>
                        <li>肌のハリやくすみが気になり始めた</li>
                        <li>リラックスしながら定期的なメンテナンスをしたい</li>
                    </ul>
                </div>

                <div class="btn-more">
                    <a href="<?php echo esc_url(home_url('/price/')); ?>" class="btn-more__link">
                        美容メニューの料金を見る
                    </a>
                </div>
            </div>

            <div class="treatment-block__image">
                <img src="<?php echo esc_url(get_theme_file_uri('/images/menu-beauty.jpg')); ?>" alt="美容メニューのイメージ">
            </div>
        </div>
    </section>



</main>

<?php get_footer(); ?>