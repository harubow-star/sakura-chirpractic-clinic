document.addEventListener('DOMContentLoaded', function () {
    const hamburger = document.querySelector('.js-hamburger');
    const globalNav = document.querySelector('.global-nav');

    if (!hamburger || !globalNav) return;

    hamburger.addEventListener('click', function () {
        const isOpen = globalNav.classList.toggle('is-open');
        hamburger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
});

document.addEventListener('DOMContentLoaded', () => {
    gsap.registerPlugin(ScrollTrigger);

    // ロゴのアニメーション
    gsap.from('.site-header .header-top .container .logo img', {
        duration: 3,
        opacity: 0,
        ease: 'power2.out'
    });

    // infoのnumberアニメーション
    gsap.from('.site-header .header-top .container .info', {
        duration: 3,
        opacity: 0,
        ease: 'power2.out'
    });

    // ヒーロー画像をふわっと表示
    gsap.from('.hero .mainimage img', {
        duration: 2,
        opacity: 0,
        scale: 0.8,
        ease: 'power2.out'
    });

    //////// メインのアニメーション ///////
    //////// container one ///////////
    const mainAnimationOne = gsap.timeline({
        scrollTrigger: {
            trigger: '.main',
            start: 'top 80%'
        }
    });

    mainAnimationOne
        .from('.main .one .subtitle', {
            duration: 1.0,
            y: 100,
            opacity: 0
        })
        .from(
            '.main .one .text',
            {
                opacity: 0,
                scale: 0.9,
                duration: 2.0
            },
            '<0.3'
        )
        .from(
            '.main .one .main-visual',
            {
                opacity: 0,
                scale: 0.9,
                duration: 2.0
            },
            '<0.3'
        )
        .from(
            '.main .one .btn-more',
            {
                opacity: 0,
                y: 100,
                scale: 0.9,
                duration: 2.0
            },
            '<0.3'
        );

    //////// container one ///////////
    const mainAnimationTwo = gsap.timeline({
        scrollTrigger: {
            trigger: '.main .two',
            start: 'top 80%'
        }
    });

    mainAnimationTwo
        .from('.main .two .subtitle', {
            duration: 1.0,
            y: 100,
            opacity: 0
        })
        .from(
            '.main .two .text',
            {
                opacity: 0,
                scale: 0.9,
                duration: 2.0
            },
            '<0.3'
        )
        .from(
            '.main .two .main-visual',
            {
                opacity: 0,
                scale: 0.9,
                duration: 2.0
            },
            '<0.3'
        )
        .from(
            '.main .two .btn-more',
            {
                opacity: 0,
                y: 100,
                scale: 0.9,
                duration: 2.0
            },
            '<0.3'
        );

    //////// treatment menuのアニメーション ///////

    const treatmentMenuAnimation = gsap.timeline({
        scrollTrigger: {
            trigger: '.treatment-menu',
            start: 'top 60%'
        }
    });

    treatmentMenuAnimation
        .from('.treatment-menu .title', {
            duration: 1.0,
            y: 100,
            opacity: 0
        })
        .from(
            '.treatment-menu .card',
            {
                opacity: 0,
                scale: 0.9,
                duration: 1.5,
                stagger: 0.5
            },
            '>'
        )
        .from(
            '.treatment-menu .more-btn',
            {
                opacity: 0,
                scale: 0.9,
                duration: 1.5
            },
            '>'
        );

    //////// newsのアニメーション ///////
    const newsAnimation = gsap.timeline({
        scrollTrigger: {
            trigger: '.news',
            start: 'top 60%'
        }
    });

    newsAnimation
        .from('.news .container', {
            duration: 1.0,
            y: 100,
            opacity: 0
        })
        .from(
            '.news .news-item',
            {
                opacity: 0,
                scale: 0.9,
                duration: 1.5,
                stagger: 1.0
            },
            '>'
        )
        .from(
            '.news .more-btn',
            {
                opacity: 0,
                scale: 0.9,
                duration: 1.5
            },
            '<0.3'
        );

    //////// お客様の声のアニメーション ///////
    const voiceAnimation = gsap.timeline({
        scrollTrigger: {
            trigger: '.voice',
            start: 'top 60%'
        }
    });

    voiceAnimation
        .from('.voice .container .voice-header h2', {
            duration: 1.0,
            y: 100,
            opacity: 0
        })
        .from(
            '.voice .container .voice-header p',
            {
                duration: 1.0,
                y: 100,
                opacity: 0
            },
            '<0.3'
        )
        .from(
            '.voice .container .voice-list .voice-card',
            {
                opacity: 0,
                scale: 0.9,
                duration: 1.5,
                stagger: 0.1
            },
            '>'
        )
        .from(
            '.voice .container .voice-more',
            {
                opacity: 0,
                scale: 0.9,
                duration: 1.5
            },
            '<0.3'
        );

    //////// お客様の声のアニメーション ///////
    const accessAnimation = gsap.timeline({
        scrollTrigger: {
            trigger: '.access',
            start: 'top 60%'
        }
    });

    accessAnimation.from('.access .container', {
        duration: 2.0,
        y: 100,
        opacity: 0,
        stagger: 1.0
    });

    //////////////////////////////////
    ///////// aboutアニメーション ///////
    //////////////////////////////////

    const aboutTitleAnimation = gsap.timeline({
        scrollTrigger: {
            trigger: '.about-main',
            start: 'top 60%'
        }
    });

    aboutTitleAnimation
        .from('.about-main .title', {
            duration: 2.0,
            y: 100,
            opacity: 0,
            stagger: 1.0
        })
        .from(
            '.about-main .subtitle',
            {
                duration: 2.0,
                y: 100,
                opacity: 0,
                stagger: 1.0
            },
            '<0.5'
        );

    const aboutCaseAnimation = gsap.timeline({
        scrollTrigger: {
            trigger: '.case',
            start: 'top 60%'
        }
    });

    aboutCaseAnimation.from('.case .container', {
        duration: 2.0,
        y: 100,
        opacity: 0,
        stagger: 1.0
    });

    const aboutPriceButtonAnimation = gsap.timeline({
        scrollTrigger: {
            trigger: '.price-button',
            start: 'top 60%'
        }
    });

    aboutPriceButtonAnimation.from('.price-button', {
        duration: 2.0,
        y: 100,
        opacity: 0
    });
});
