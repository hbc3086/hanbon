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

<div class="wrap sub0401">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <p>PROJECT REFERENCES</p>
            <h1>주요실적</h1>
        </div>
    </div>
    <div class="section1">
        <div class="buttons">
            <button>2023</button>
            <button>2022</button>
            <button>2021</button>
            <button>2020</button>
            <button class="slct">2019</button>
            <button>2018</button>
            <button>2017</button>
        </div>
        <img src="images/sub0401_img.png" alt="이미지">
        <button class="dl">Catalogue Download</button>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>