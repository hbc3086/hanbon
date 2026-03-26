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

<div class="wrap sub0601" id="sub06">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <h3>CUSTOMER SUPPORT</h3>
            <h1>고객지원</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a class="slct" href="sub0601.php">공지사항</a>
                <a href="sub0602.php">온라인 문의</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <h1>공지사항</h1>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>