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

<div class="wrap sub0204" id="sub02">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <h3>PRODUCT</h3>
            <h1>제품소개</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a href="sub0201.php">시트방수재</a>
                <div>│</div>
                <a href="sub0202.php">도막방수재</a>
                <div>│</div>
                <a href="sub0203.php">부자재</a>
                <div>│</div>
                <a class="slct" href="sub0204.php">기타</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <h1>기타</h1>
        <div class="items">
            <div class="i_box">
                <div class="img"></div>
                <div class="txt">
                    <ul>
                        <li>구분<span>쉴드코트</span></li>
                        <li>용도<span>에폭시 / 시트 시공 전 프라이머 일체형 도막방수</span></li>
                        <li>규격<span>17kg CAN</span></li>
                    </ul>
                </div>
            </div>
        </div>
        <p>※ 용기, 포장의 규격은 사전  예고없이 바뀔수 있습니다.</p>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>