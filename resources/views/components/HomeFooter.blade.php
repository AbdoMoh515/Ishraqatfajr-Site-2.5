<footer class="footer-wrapper footer-layout1 footer-layout4" data-bg-src="home/assets/img/bg/footer_bg_4.jpg">
    <div class="shape-mockup" data-top="2%" data-right="3%">
        <div class="dna-ani">
            <span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span>
        </div>
    </div>

    <div class="copyright-wrap">
        <div class="container">
            <div class="row gy-2 align-items-center">
                <div class="col-md-7">
                    <p class="copyright-text">Copyright <i class="fal fa-copyright"></i> 2025 <a href="https://ha-ventures-54ep.vercel.app/" target="_blank">HA Ventures</a>. All Rights Reserved.</p>
                </div>
                <div class="text-center col-md-5 text-md-end">
                    <div class="th-social">
                        <a href="https://t.me/ishraqatfajr_official"><i class="fa-brands fa-telegram"></i></a>
                        <a href="https://www.facebook.com/profile.php?id=61565537205082"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://www.youtube.com/@IshraqatFajr"><i class="fa-brands fa-youtube"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- CSS -->
<style>
    .small-text {
        font-size: 1.2rem; /* تصغير حجم النص */
    }

    .highlight {
        font-size: 1.4rem; /* حجم نص الكلمة المميزة */
        font-weight: bold; /* جعل الكلمة بالخط العريض */
        color: #C5FF41; /* اللون الأساسي */
    }

    .floating-icons {
        position: absolute;
        top: 50%;
        left: 0;
        display: flex;
        flex-direction: column;
        transform: translateY(-50%);
        animation: float-left 5s infinite alternate;
    }

    .floating-icons.right {
        left: auto;
        right: 0;
        animation: float-right 5s infinite alternate;
    }

    .floating-icons i {
        margin: 10px 0;
        color: #C5FF41;
    }

    @keyframes float-left {
        from {
            transform: translate(-10px, -50%);
        }
        to {
            transform: translate(10px, -50%);
        }
    }

    @keyframes float-right {
        from {
            transform: translate(10px, -50%);
        }
        to {
            transform: translate(-10px, -50%);
        }
    }
</style>
