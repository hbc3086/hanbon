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

<div class="wrap sub0201" id="sub02">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <h3>PRODUCT</h3>
            <h1>제품소개</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a class="slct" href="sub0201.php">시트방수재</a>
                <div>│</div>
                <a href="sub0202.php">도막방수재</a>
                <div>│</div>
                <a href="sub0203.php">부자재</a>
                <div>│</div>
                <a href="sub0204.php">기타</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <h1>시트방수재</h1>
        <div class="items">
            <div class="i_box"><a href="sub0201-1.php"><p>MAS 아스팔트방수시트</p></a></div>
            <div class="i_box"><a href="sub0201-2.php"><p>MAS 노출형 방수시트</p></a></div>
            <div class="i_box"><a href="sub0201-3.php"><p>PAPS 방수·방근시트</p></a></div>
            <div class="i_box"><a href="sub0201-4.php"><p>탐투엘 (TAM2L)<br/>자·점착식형 방수시트</p></a></div>
            <div class="i_box"><a href="sub0201-5.php"><p>아스팔트 펠트<br/>(ASPHALT FELT)</p></a></div>
            <div class="i_box"><a href="sub0201-6.php"><p>AL 방수시트</p></a></div>
            <div class="i_box"><a href="sub0201-7.php"><p>PROTEC 방수시트</p></a></div>
            <div class="i_box"><a href="sub0201-8.php"><p>교면용 방수시트</p></a></div>
            <div class="i_box"><a href="#"><p>자착식 아스팔트 방수시트</p></a></div>
        </div>
        <p>※ 용기, 포장의 규격은 사전  예고없이 바뀔수 있습니다.</p>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>