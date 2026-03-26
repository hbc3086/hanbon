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

<div class="wrap sub0310" id="sub03">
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
            <h1>RAM 도막방수</h1>
        </div>
        <div class="container c1">
            <div class="contents-box">
                <h3>개요 & 특성</h3>
                <div class="img-box">
                    <img src="images/sub03_10_img.png" alt="">
                    <img src="images/sub03_10_img02.png" alt="">
                </div>
                <div class="text-box">
                    <ul>
                        <li>바탕면 거동에 대한 내균열 · 내열성 및 신축성 우수하여 온도, 기후 변화에 영향이 없는 도막 방수층 형성</li>
                        <li>폴리에스터 부직포를 아스팔트에 함침시키어 인장성능과 내균열성을 보강한 스트레치 아스팔트의 도막방수층 보호기능</li>
                        <li>아스콘 포설시 스트레치 아스팔트 펠트층에 아스팔트가 용융되어 방수층과 아스콘 포장층의 완전 접착 일체화</li>
                        <li>이음매 없는 열가소성 무아스팔트 도막방수재와 내구성이 강한 스트레치 아스팔트펠트를 조합하여 방수효과를 극대화한 방수공법</li>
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
                            <span class="horizontal">수평부 (바닥)</span>
                            프라이머 + 열가소성 도막방수재 + 아스팔트 펠트
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container c3">
            <div class="contents-box">
                <h3>적용제품</h3>
                <img src="images/sub03_10_img03.png" alt="">
            </div>
        </div>
        <div class="container c4">
            <div class="contents-box">
                <h3>품질 기준</h3>
                <p>교면용 도막방수재(KS F4932)</p>
            </div>
        </div>
        <div class="container c5 bg-gray">
            <div class="contents-box">
                <h3>시공순서</h3>
                <div class="text-box">
                    <p>바탕면 정리 및 청소</p>
                    <p>방수하자발생 취약부위 보강</p>
                    <p>프라이머 시공</p>
                    <p>열가소성 도막방수재 도포</p>
                    <p>스트레치 아스팔트 펠트 시공</p>
                    <p>아스콘 포설</p>
                    <p></p>
                    <p></p>
                </div>
            </div>
            <a href="../../hanbon/bbs/board.php?bo_table=A_07&wr_id=10">주요적용실적 다운로드</a>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>