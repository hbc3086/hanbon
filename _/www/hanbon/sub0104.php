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

<div class="wrap sub0104" id="sub01">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <div class="logo"></div>
            <h1>찾아오시는 길</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a href="sub0101.php">회사개요</a>
                <div>│</div>
                <a href="sub0102.php">연혁</a>
                <div>│</div>
                <a href="sub0103.php">인증서</a>
                <div>│</div>
                <a class="slct" href="sub0104.php">찾아오시는 길</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <h3>본 사 (아산공장)</h3>
        <!-- * 카카오맵 - 지도퍼가기 -->
        <!-- 1. 지도 노드 -->
        <div id="daumRoughmapContainer1729240422718" class="root_daum_roughmap root_daum_roughmap_landing" style="width:100%;"></div>

        <!--
            2. 설치 스크립트
            * 지도 퍼가기 서비스를 2개 이상 넣을 경우, 설치 스크립트는 하나만 삽입합니다.
        -->
        <script charset="UTF-8" class="daum_roughmap_loader_script" src="https://ssl.daumcdn.net/dmaps/map_js_init/roughmapLoader.js"></script>

        <!-- 3. 실행 스크립트 -->
        <script charset="UTF-8">
            new daum.roughmap.Lander({
                "timestamp" : "1729240422718",
                "key" : "2kxrv",
                // "mapWidth" : "640",
                "mapHeight" : "360"
            }).render();
        </script>
        <div class="txt">
            <p><b>주소</b> &nbsp;충남 아산시 둔포면 아산밸리 북로 111-22</p>
            <p><b>TEL</b> &nbsp;041-532-1707</p>
            <p><b>FAX</b> &nbsp;041-532-1755</p>
        </div>
    </div>
    <div class="section2">
        <h3>영업사무소 (서울)</h3>
        <!-- * 카카오맵 - 지도퍼가기 -->
        <!-- 1. 지도 노드 -->
        <div id="daumRoughmapContainer1729240563769" class="root_daum_roughmap root_daum_roughmap_landing" style="width:100%;"></div>

        <!--
            2. 설치 스크립트
            * 지도 퍼가기 서비스를 2개 이상 넣을 경우, 설치 스크립트는 하나만 삽입합니다.
        -->
        <script charset="UTF-8" class="daum_roughmap_loader_script" src="https://ssl.daumcdn.net/dmaps/map_js_init/roughmapLoader.js"></script>

        <!-- 3. 실행 스크립트 -->
        <script charset="UTF-8">
            new daum.roughmap.Lander({
                "timestamp" : "1729240563769",
                "key" : "2kxsz",
                // "mapWidth" : "640",
                "mapHeight" : "360"
            }).render();
        </script>
        <div class="txt">
            <p><b>주소</b> &nbsp;서울시 서초구 방배로 20길 17 3층</p>
            <p><b>TEL</b> &nbsp;02-593-4390</p>
            <p><b>FAX</b> &nbsp;02-593-5477</p>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>