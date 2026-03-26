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

<div class="wrap sub0103" id="sub01">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <div class="logo"></div>
            <h1>인증서</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a href="sub0101.php">회사개요</a>
                <div>│</div>
                <a href="sub0102.php">연혁</a>
                <div>│</div>
                <a class="slct" href="sub0103.php">인증서</a>
                <div>│</div>
                <a href="sub0104.php">찾아오시는 길</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <h3>인증서</h3>
        <div class="certifications">
            <div class="c_box"><p>KS인증서(자착식 방수시트)</p></div>
            <div class="c_box"><p>KS인증서(개량 아스팔트 방수시트)</p></div>
            <div class="c_box"><p>인증서(ISO 14001)</p></div>
            <div class="c_box"><p>인증서(ISO 9001)</p></div>
            <div class="c_box"><p>INOBIZ인증서</p></div>
            <div class="c_box"><p>환경표지인증서(시트류)</p></div>
            <div class="c_box"><p>환경표지인증서(교면용 방수재)</p></div>
            <div class="c_box"><p>환경표지인증서(우레탄PU3000)</p></div>
            <div class="c_box"><p>환경표지인증서(우레탄PU2000)</p></div>
            <div class="c_box"><p>연구전담부서 인정서</p></div>
            <div class="c_box"><p>재난안전신기술 지정서</p></div>
            <div class="c_box"><p>벤처기업확인서</p></div>
        </div>
    </div>
    <div class="section2">
        <h3>특허증</h3>
        <div class="patents">
            <div class="p_box"><p>특허증 10-0941747</p></div>
            <div class="p_box"><p>특허증 10-0607154</p></div>
            <div class="p_box"><p>특허증 10-1202763</p></div>
            <div class="p_box"><p>특허증 10-0744727</p></div>
            <div class="p_box"><p>특허증 10-0288327</p></div>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>