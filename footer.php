    <!-- access -->
    <section class="access" id="#access">
        <div class="container">
            <div class="info">
                <div class="clinic-img">
                    <img src="/images/clinic.jpg" alt="" />
                </div>
                <!-- /.clinic-img -->
                <div class="text">
                    <p>〒123-4567福岡県博多区〇〇1-2-3</p>
                    <p>駐車場有（5台）</p>
                </div>
                <!-- /.text -->
                <div class="number">012-345-6789</div>
                <!-- /.number -->
                <div class="business-days">
                    <table>
                        <tr class="title">
                            <th>診療時間</th>
                            <th>月</th>
                            <th>火</th>
                            <th>水</th>
                            <th>木</th>
                            <th>金</th>
                            <th>土</th>
                            <th>日</th>
                        </tr>
                        <tr>
                            <th>8:30~13:00</th>
                            <td><span class="circle"></span></td>
                            <td><span class="circle"></span></td>
                            <td><span class="circle"></span></td>
                            <td><span class="circle"></span></td>
                            <td><span class="circle"></span></td>
                            <td>休</td>
                            <td>休</td>
                        </tr>
                        <tr>
                            <th>14:00~19:00</th>
                            <td><span class="circle"></span></td>
                            <td><span class="circle"></span></td>
                            <td><span class="circle"></span></td>
                            <td><span class="circle"></span></td>
                            <td><span class="circle"></span></td>
                            <td>休</td>
                            <td>休</td>
                        </tr>
                    </table>
                </div>
                <!-- /.business-days -->
            </div>
            <!-- /.info -->
            <div class="map">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3323.600230959749!2d130.41815247657263!3d33.58972747333466!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x354191c7e6f9b375%3A0x2ee22b3d45b98b90!2z5Y2a5aSa6aeF!5e0!3m2!1sja!2sjp!4v1765055000469!5m2!1sja!2sjp"
                    width="600"
                    height="450"
                    style="border: 0"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <!-- /.map -->
        </div>
        <!-- /.container -->
    </section>

    <footer>
        <div class="container">
            <ul>
                <li><a href="<?php echo site_url() ?>">HOME</a></li>
                <li><a href="<?php echo site_url('/first-time-custmer') ?>">初めての方へ</a></li>
                <li><a href="<?php echo site_url('/treatment') ?>">施術メニュー</a></li>
                <li><a href="<?php echo site_url('/about') ?>">当院について</a></li>
                <li><a href="/voice/">お客様の声</a></li>
                <li><a href="<?php echo site_url('/blog') ?>">ブログ</a></li>
                <li><a href="#access">アクセス・お問い合わせ</li>
            </ul>
            <hr />
            <div class="info">
                <div class="logo">
                    <img src="/images/logo.png" alt="" />
                </div>
                <!-- /.logo -->
                <div class="text">
                    <p>〒123-4567福岡県博多区〇〇1-2-3</p>
                    <p>駐車場有（5台）</p>
                </div>
                <!-- /.text -->
            </div>
            <!-- /.info -->
            <p>©︎2025 Sakura seitaiin ALL RIGHTS RESERVED</p>
        </div>
        <!-- /.container -->
    </footer>
    <?php wp_footer(); ?>
    </body>

    </html>