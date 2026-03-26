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

// include_once(G5_PATH.'/head.php');
?>

<div class="wrap sub0101" id="sub01">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <div class="logo"></div>
            <h1>회사개요</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a class="slct" href="sub0101.php">회사개요</a>
                <div>│</div>
                <a href="sub0102.php">연혁</a>
                <div>│</div>
                <a href="sub0103.php">인증서</a>
                <div>│</div>
                <a href="sub0104.php">찾아오시는 길</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <p>We are committed to offering the Ultimate<br>Waterproofing Solution for a better future.</p>
    </div>
    <div class="section2">
        <h1>글로벌 복합방수 전문기업</h1>
        <p>1998년 설립되어 국내 최초 ‘Asphalt Mastic 도막 및 시트 이중 방수공법 (건설신기술 204호)’을<br/>개발하여 아스팔트 복합방수의 선도역할을 하고 있는 회사입니다.</p>
    </div>
    <div class="section3">
        <div class="content1">
            <div class="swiper-container slider1">
                <div class="swiper-wrapper">
                    <div class="swiper-slide"><img src="images/sub0101_section3_img.png"></div>
                    <div class="swiper-slide"><img src="images/sub0101_section3_img02.png"></div>
                    <div class="swiper-slide"><img src="images/sub0101_section3_img03.png"></div>
                </div>
                <!-- <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div> -->
            </div>
            <div class="txt">
                <h1>WELCOME TO VISIT</h1>
                <p>방수자재를 전문적으로 개발, 생산 및 판매하는 업체로 1999년 콘크리트 구조물에 적용되는 아스팔트 매스틱 도막 및 시트 이중 방수공법을 국내 최초로 개발하여 건설교통부로부터 건설 신기술 204호를 획득하였습니다.<br/>
                현재까지 건축 및 토목관련 16건의 국내외 특허와 실용신안을 보유하고 있으며 우량기술기업 선정, INNOBIZ, 수출 유망중소기업 선정 등 대한민국을 대표하는 방수자재 전문회사로 지속적인 성장을 하고 있습니다.<br/><br/>당사의 MAS복합방수, 3PS, 탐투엘(TAM2L), RAM공법은 국내외 10,000여 개소 이상 건설 및 토목 현장에 적용되고 있으며 우수한 품질과 차별화된 제품 연구에 노력하고 있습니다.</p>
            </div>
        </div>
        <div class="content2">
            <h1>회사 개요</h1>
            <div class="boxes">
                <div class="box">
                    <p>회사명</p>
                    <h2>한본인더스트리(주)</h2>
                </div>
                <div class="box">
                    <p>설립일</p>
                    <h2>1998년</h2>
                </div>
                <div class="box">
                    <p>대표이사</p>
                    <h2>강전숙</h2>
                </div>
                <div class="box">
                    <p>사업분야</p>
                    <h2>방수자재</h2>
                    <p>건축 및 토목 방수자재</p>
                </div>
                <div class="box">
                    <p>주소</p>
                    <p>본 사(아산공장) :<br/>충남 아산시 둔포면 아산밸리 북로 111-22</p>
                    <p>영업사무소 :<br/>서울시 서초구 방배로 20길 17</p>
                </div>
                <div class="box">
                    <p>대표전화</p>
                    <h2>02-593-4390</h2>
                </div>
            </div>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    var swiper = new Swiper('.slider1', {
    slidesPerView: 'auto',
    spaceBetween: 50,
    loop: true,
    autoplay: true,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    mousewheel: false,
});
</script>