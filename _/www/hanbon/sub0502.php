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

<div class="wrap sub0502" id="sub05">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <h3>RECORD</h3>
            <h1>자료실</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a href="sub0501.php">시국세</a>
                <div>│</div>
                <a class="slct" href="sub0502.php">일위대가표</a>
                <div>│</div>
                <!-- <a href="sub0503.php">승인서류</a>
                <div>│</div> -->
                <a href="sub0504.php">인증서</a>
                <div>│</div>
                <a href="sub0505.php">MSDS</a>
                <div>│</div>
                <a href="sub0506.php">기술자료</a>
                <div>│</div>
                <a href="sub0507.php">기타</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <h1>일위대가표</h1>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>