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

<div class="wrap sub0602" id="sub06">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <h3>CUSTOMER SUPPORT</h3>
            <h1>고객문의</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a href="sub0601.php">공지사항</a>
                <a class="slct" href="sub0602.php">온라인 문의</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <h1>온라인 문의</h1>
        <div class="asdf">
            <div class="qwer">회사명 <input class="required" type="text" name="corp"></div>
            <div class="qwer">성명 <input class="required" type="text" name="name"></div>
            <div class="qwer">연락처 <input class="required" type="text" name="number"></div>
            <div class="qwer">이메일 <input class="required" type="email" name="email"></div>
            <div class="qwer">제목 <input class="required" type="text" name="title"></div>
            <div class="qwer content">내용 <input type="text" name="content"></div>
            <div class="qwer file">첨부파일 1 <input type="file" name="file"></div>
            <div class="qwer file">첨부파일 2 <input type="file" name="file"></div>
            <div class="qwer captcha">자동등록방지</div>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>