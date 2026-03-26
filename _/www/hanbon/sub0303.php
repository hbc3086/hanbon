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

<div class="wrap sub0303" id="sub03">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <h3>SOLUTIONS</h3>
            <h1>공 법</h1>
        </div>
        <ul class="t_nav">
            <li>
                <a href="sub0301-01.php">건 축</a>
                <ul class="lnb">
                    <li><a href="sub0301-01.php">MAS & MAS-U 복합방수</a></li>
                    <li><a href="sub0302.php">MAS 노출형 복합방수(보수용)</a></li>
                    <li><a href="sub0303.php">MAS 우레탄 복합방수</a></li>
                    <li><a href="sub0304.php">3PS 방수</a></li>
                    <li><a href="sub0305.php">3PS 방수 · 방근</a></li>
                    <li><a href="sub0306.php">TAM2L 자착식 시트방수</a></li>
                    <li><a href="sub0307.php">PAPS 방근시스템</a></li>
                    <li><a href="sub0308.php">하이텍 복합방수</a></li>
                </ul>
            </li>
            <div>│</div>
            <li>
                <a href="sub0309.php">토 목</a>
                <ul class="lnb">
                    <li><a href="sub0309.php">TAM2L 복합방수</a></li>
                    <li><a href="sub0310.php">RAM 도막방수</a></li>
                    <li><a href="sub0311.php">RAM 복합방수</a></li>
                </ul>
            </li>
        </ul>
    </div>
    <div class="section1 page-start">
        <div class="section-title">
            <h1>MAS 우레탄 복합방수</h1>
        </div>
        <div class="container c1">
            <div class="contents-box">
                <h3>개요 & 특성</h3>
                <div class="img-box">
                    <img src="images/sub03_01_img01.png" alt="">
                    <img src="images/sub03_03_img.png" alt="">
                </div>
                <div class="text-box">
                    <ul>
                        <li>탄성 · 신율이 우수한 2액형 무용제형 우레탄이 콘크리트 바탕면과 완전 접착되어 들뜸 · 박리 현상없는 도막 방수층 형성</li>
                        <li>Roll & Pour 시공: 우레탄 시공과 동시에 아스팔트 시트 시공을 진행하는 냉공법으로 경제성 및 시공성 확보</li>
                        <li>친환경 무용제형 도막 방수층과 시트 방수층의 접착 일체화로 이중방수효과</li>
                        <li>시트와 도막의 복합화를 통하여 시트와 도막의 단점을 보완하고 장점을 극대화</li>
                        <li>콘크리트 구조체의 신축 · 팽창이나 균열에 유연성있게 대응 가능</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container c2">
            <div class="contents-box">
                <h3>시공형태</h3>
                <div class="text-box">
                    <ul>
                        <li>
                            <span class="vertical">수직부 (벽체)</span>
                            신장율이 우수한 무용제형 도막재를 적용
                        </li>
                        <li>
                            <span class="horizontal">수평부 (바닥)</span>
                            아스팔트 방수시트 + 매스틱 우레탄 2중 방수
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container c3">
            <div class="contents-box">
                <h3>적용제품</h3>
                <img src="images/sub03_03_img02.png" alt="">
                <div class="img-box">
                    <img src="images/sub03_03_img03.png" alt="">
                    <img src="images/sub03_03_img04.png" alt="">
                </div>
            </div>
        </div>
        <div class="container c5 bg-gray">
            <div class="contents-box">
                <h3>시공순서</h3>
                <div class="text-box">
                    <p>바탕면 정리 및 청소</p>
                    <p>우레탄 프라미어 도포</p>
                    <p>방수하자발생<br>취약부위 방수층 보강</p>
                    <p>매스틱 우레탄 혼합<br>(주제 4: 경화제 1)</p>
                    <p>매스틱 우레탄 도막재 도포<br>(수직부 선 시공후 수평부 시공)</p>
                    <p>아스팔트 방수시트 깔기</p>
                    <p>시트 이음부위 도막재보강</p>
                    <p>지하벽체면 방수층 보호재<br>부착 후 토사 되메우기</p>
                </div>
            </div>
            <a href="../../hanbon/bbs/board.php?bo_table=A_07&wr_id=17">주요적용실적 다운로드</a>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>