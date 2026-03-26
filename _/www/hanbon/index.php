<?php
include_once('./_common.php');

define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/index.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/index.php');
    return;
}

include_once(G5_PATH.'/head.php');
?>

<div class="wrap main">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="container" id="fullpage">
        <!-- <div class="section1 section" id="fullscreen">
            <div class="tit_box">
                <h1>최적의 생활 환경을<br/>만들어 갑니다.</h1>
                <h3>CREATING GREAT PLACES TO LIVE & WORK</h3>
            </div>
            
        </div> -->
        <div class="section1 section swiper slider2">
            <!-- <div class="tit_box">
                <h1>완벽한 방수</h1>
                <h3>YOUR ULTIMATE WATERPROOFING SOLUTION</h3>
                <h3>한본인더스트리(주)<br>HANBON</h3>
            </div> -->
            <div class="swiper-wrapper">
                <div class="swiper-slide" id="slide1">
                    <div class="main-text">
                        <h2>최적의 생활 환경을 만들어 갑니다</h2>
                        <h2>Creating Great Places to Live & work</h2>
                    </div>
                </div>
                <div class="swiper-slide" id="slide2">
                    <div class="main-text">
                        <h2>완벽한 방수</h2>
                        <h2>Your Ultimate Waterproofing Solution</h2>
                    </div>
                </div>
                <div class="swiper-slide" id="slide3">
                    <div class="main-text">
                        <h2>한본인더스트리(주)</h2>
                        <h2>Hanbon Industries co.,ltd.</h2>
                    </div>
                </div>
            </div>
            <div class="v_t_box">
                <p>SCROLL<br>DOWN</p>
                <img src="images/down.png" alt="">
            </div>
        </div>
        <div class="section2 section">
            <div class="tit_box">
                <p>SOLUTIONS</p>
                <h1>공법소개</h1>
            </div>
            <div class="content">
                <div class="left">
                    <div class="menu">
                        <p>건축</p>
                        <ul class="category-slider" id="category-slider">
                            <li data-n="1" class="on">MAS & MAS-U 복합방수</li>
                            <li data-n="2">MAS 노출형 복합방수(보수용)</li>
                            <li data-n="3">MAS 우레탄 복합방수</li>
                            <li data-n="4">3PS 방수</li>
                            <li data-n="5">3PS 방수 · 방근</li>
                            <li data-n="6">TAM2L 자착식 시트방수</li>
                            <li data-n="7">PAPS 방근시스템</li>
                            <li data-n="8">하이텍 복합방수</li>
                        </ul>
                    </div>
                    <div class="menu">
                        <p>토목</p>
                        <ul class="category-slider" id="category-slider">
                            <li data-n="9">TAM2L 복합방수</li>
                            <li data-n="10">RAM 도막방수</li>
                            <li data-n="11">RAM 복합방수</li>
                        </ul>
                    </div>
                </div>
                <div class="change-content-wrap">
                    <div class="right content01 active">
                        <div class="img-box">
                            <img src="images/img1.png">
                        </div>
                        <div class="txt_box">
                            <h1>MAS & MAS-U<br/>복합방수</h1>
                            <p>아스팔트 컴파운드를 주원료로하여 합성고분자 수지접착체〮 고무 및 내구성이 뛰어난 무기질 필러류 등을 첨가 혼합한 역청질계 고무 아스팔트 매스틱 도막 방수재와 아스팔트 방수시트를 조합 사용하는 ‘아스팔트 매스틱(ASPHALT MASTIC) 도막 및 시트 이중방수공법’</p>
                            <div class="buttons">
                                <a href="sub0301-01.php"><button type="button">공법 기술</button></a>
                                <a href="#"><button type="button">주요실적</button></a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="right content02">
                        <div class="img-box">
                            <img src="images/2r.png">
                        </div>
                        <div class="txt_box">
                            <h1>MAS <br>노출형 복합방수(보수용)</h1>
                            <p>
                                합성 고무 및 수지, 내구성이 뛰어난 무기질 필러류 등을 첨가 혼합한 역청질계 고무 아스팔트 매스틱 도막 방수재와 아스팔트 노출 방수시트를 조합 사용하는 
                                '아스팔트 매스틱 도막 및 노출시트 이중방수공법'
                            </p>
                            <div class="buttons">
                                <a href="sub0302.php"><button type="button">공법 기술</button></a>
                                <a href="#"><button type="button">주요실적</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="right content03">
                        <div class="img-box">
                            <img src="images/3r.png">
                        </div>
                        <div class="txt_box">
                            <h1>MAS <br/>우레탄 복합방수</h1>
                            <p>
                                탄성·신율이 우수한 2액형 무용제형 탄성 우레탄과 아스팔트 방수시트를 조합 사용하는 '우레탄 도막 및 시트 이중방수공법'
                            </p>
                            <div class="buttons">
                                <a href="sub0303.php"><button type="button">공법 기술</button></a>
                                <a href="#"><button type="button">주요실적</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="right content04">
                        <div class="img-box">
                            <img src="images/4r.png">
                        </div>
                        <div class="txt_box">
                            <h1>3PS 방수</h1>
                            <p>
                                합성 고무 및 수지, 내구성이 뛰어난 무기질 필러류 등을 첨가 혼합한 역청질계 고무 아스팔트 도막 방수재와 아스팔트 펠트, 자착식 아스팔트 방수시트를 
                                조합 사용하는 '아스팔트 도막재 / 펠트 / 시트 3중방수공법'
                            </p>
                            <div class="buttons">
                                <a href="sub0304.php"><button type="button">공법 기술</button></a>
                                <a href="#"><button type="button">주요실적</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="right content05">
                        <div class="img-box">
                            <img src="images/5r.png">
                        </div>
                        <div class="txt_box">
                            <h1>3PS 방수 · 방근</h1>
                            <p>
                                합성 고무 및 수지, 내구성이 뛰어난 무기질 필러류 등을 첨가 혼합한 역청질계 고무 아스팔트 도막 방수재와 아스팔트 펠트, 자착식 아스팔트 방수시트를 
                                조합 사용하는 '아스팔트 도막재 / 펠트 / 시트 3중방수공법'
                            </p>
                            <div class="buttons">
                                <a href="sub0305.php"><button type="button">공법 기술</button></a>
                                <a href="#"><button type="button">주요실적</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="right content06">
                        <div class="img-box">
                            <img src="images/6r.png">
                        </div>
                        <div class="txt_box">
                            <h1>TAM2L 자착식 시트방수</h1>
                            <p>
                                내한성과 탄성이 우수한 자가치유능력(Self-Sealing)을 가진 자착식 아스팔트 컴파운드와 3겹 필름이 적용된 '자착식 아스팔트 시트공법'
                            </p>
                            <div class="buttons">
                                <a href="sub0306.php"><button type="button">공법 기술</button></a>
                                <a href="#"><button type="button">주요실적</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="right content07">
                        <div class="img-box">
                            <img src="images/7r.png">
                        </div>
                        <div class="txt_box">
                            <h1>PAPS 방근시스템</h1>
                            <p>
                                방근 성능이 인증된 PET+알루미늄(AL)+PET 3겹 일체형 방근 필름층과 아스팔트 컴파운드층이 결합된 방근시트공법
                            </p>
                            <div class="buttons">
                                <a href="sub0307.php"><button type="button">공법 기술</button></a>
                                <a href="#"><button type="button">주요실적</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="right content08">
                        <div class="img-box">
                            <img src="images/8.png">
                        </div>
                        <div class="txt_box">
                            <h1>하이텍 복합방수</h1>
                            <p>
                                합성 고무 및 수지, 내구성이 뛰어난 무기질 필러류 등을 첨가 혼합한 역청질계 고무 아스팔트 도막 방수재와 아스팔트 펠트, KS F 3211을 만족하는 
                                도막방수재 및 보호재를 조합 사용하는 '아스팔트 4중방수공법'
                            </p>
                            <div class="buttons">
                                <a href="sub0308.php"><button type="button">공법 기술</button></a>
                                <a href="#"><button type="button">주요실적</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="right content09">
                        <div class="img-box">
                            <img src="images/9r.png">
                        </div>
                        <div class="txt_box">
                            <h1>TAM2L 복합방수</h1>
                            <p>
                                KS 3211을 만족하는 신율이 좋은 아스팔트 도막방수재와 자가치유능력(Self-Sealing)을 가진 자착식 아스팔트 시트를 적용된 '도막방수재 및 자착식 아스팔트 시트 복합공법'
                            </p>
                            <div class="buttons">
                                <a href="sub0309.php"><button type="button">공법 기술</button></a>
                                <a href="#"><button type="button">주요실적</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="right content010">
                        <div class="img-box">
                            <img src="images/10r.png">
                        </div>
                        <div class="txt_box">
                            <h1>RAM 도막방수</h1>
                            <p>
                                이음매 없는 열가소성 고무아스팔트 도막방수재와 내구성이 강한 아스팔트펠트를 조합하여 방수효과를 극대화한 교면방수공법
                            </p>
                            <div class="buttons">
                                <a href="sub0310.php"><button type="button">공법 기술</button></a>
                                <a href="#"><button type="button">주요실적</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="right content011">
                        <div class="img-box">
                            <img src="images/11r.png">
                        </div>
                        <div class="txt_box">
                            <h1>RAM 복합방수</h1>
                            <p>
                                이음매 없는 열가소성 고무아스팔트 도막방수재와 내구성이 강한 교면용 아스팔트시트를 조합하여 방수효과를 극대화한 교면방수 복합공법
                            </p>
                            <div class="buttons">
                                <a href="sub0311.php"><button type="button">공법 기술</button></a>
                                <a href="#"><button type="button">주요실적</button></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="section3 section">
            <div class="top">
                <div class="tit_box">
                    <p>PRODUCTS</p>
                    <h1>제품소개</h1>
                </div>
                <div class="swiper-pagination-custom"></div>
                <div class="box">
                    <div class="buttons">
                        <button type="button">시트 방수재</button>
                        <button type="button">도막 방수재</button>
                        <button type="button">부자재</button>
                        <button type="button">기타</button>
                    </div>
                </div>
            </div>
            <div class="content">
                <!-- <button type="button"></button>
                <img src="images/item.png">
                <button type="button"></button> -->
                <div class="swiper-container slider1">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide"><img src="images/item.png"></div>
                        <div class="swiper-slide"><img src="images/item.png"></div>
                        <div class="swiper-slide"><img src="images/item.png"></div>
                        <div class="swiper-slide"><img src="images/item.png"></div>
                    </div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>
        </div>
        <div class="section4 section">
            <div class="left">
                <div class="tit_box">
                    <h3>RESOURCES</h3>
                    <h2>자료실</h2>
                    <h1>제품 & 공법 관련 정보</h1>
                </div>
                <div class="content">
                    <div class="box"><p>카탈로그</p><button>View more</button></div>
                    <div class="box"><p>MSDS</p><button>View more</button></div>
                    <div class="box"><p>기타</p><button>View more</button></div>
                </div>
            </div>
            <div class="right">
                <div class="tit_box">
                    <h3>CUSTOMER SUPPORT</h3>
                    <h2>고객지원</h2>
                    <h1>최고의 기술 서비스 지원</h1>
                </div>
                <div class="content">
                    <div class="box"><p>공지사항</p><a href="sub0601.html"><button>View more</button></a></div>
                    <div class="box"><p>온라인 문의</p><a href="sub0602.html"><button>View more</button></a></div>
                </div>
            </div>
        </div>
        <?php include_once(G5_PATH.'/tail.php'); ?>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullpage.js/dist/fullpage.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullpage.js/dist/fullpage.min.css">


<script>
    var swiper1 = new Swiper('.slider2', {
    autoplay: true,
    
    pagination: {
            el: '.swiper-pagination',
            clickable: true
        },

    loop: true,
    speed: 2500,
    effect: 'fade',
    
});
    $('.category-slider > li').click(function() {
    t = parseInt($(this).attr('data-n'));
    $('.category-slider > li').removeClass('on');
    $(this).addClass('on');
    $('.change-content-wrap > div').hide();
    $('.content0' + t).show().css('display', 'flex');
    });

var text = ['시트 방수재', '도막 방수재', '부자재', '기타']

var swiper = new Swiper('.slider1', {
    slidesPerView: 'auto',
    spaceBetween: 0,
    loop: true,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    mousewheel: false,
});




var myFullpage = new fullpage('#fullpage', {
    anchors: ['firstPage', 'secondPage', 'thirdPage', 'fourthPage'],
    menu: '#menu',
    scrollingSpeed: 1000,
    navigation: true,
    navigationPosition: 'right',
    scrollOverflow: false,
    // autoScrolling: true,
    responsiveWidth: 1025,
});

function checkResponsive() {
    var isMobile = window.innerWidth <= 1025 || window.devicePixelRatio > 1;
    if (isMobile) {
        fullpage_api.setAutoScrolling(false); // 모바일이나 화면 너비가 1025px 이하일 때 자동 스크롤 비활성화
    } else {
        fullpage_api.setAutoScrolling(true);  // 그 외의 경우 활성화
    }
}

window.addEventListener('resize', checkResponsive); // 창 크기 변경 시 처리
document.addEventListener('DOMContentLoaded', checkResponsive); // 페이지 로드 시 처리





</script>
