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

<div class="wrap sub0302" id="sub03">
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
            <h1>MAS 노출 복합방수</h1>
        </div>
        <div class="container c1">
            <div class="contents-box">
                <h3>개요 & 특성</h3>
                <div class="img-box">
                    <!-- <img src="images/sub03_02_img.png" alt=""> -->
                    <img src="images/sub03_02_img_new.png" alt="">
                </div>
                <div class="text-box">
                    <ul>
                        <li>노출형 아스팔트 방수시트가 아스팔트 매스틱(ASPHALT MASTIC) 도막 방수재의 접착력에 의해 콘크리트 바탕면과 완전 접착되어 들뜸 · 박리 현상 없는 도막 방수층 형성</li>
                        <li>도막 방수층과 시트 방수층의 접착 일체화로 이중 방수 효과</li>
                        <li>시공 부주의에 의한 하자 발생 시에도 결함 부위 발견 용이, 부분 보수 시공 간편</li>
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
                            아스팔트 매스틱 도막재 + 노출형 아스팔트 시트
                        </li>
                        <li>
                            <span class="vertical">수직부 (벽체)</span>
                            우레탄 도막방수재
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container c3">
            <div class="contents-box">
                <h3>적용제품</h3>
                <img src="images/sub03_02_img02.png" alt="">
                <div class="img-box">
                    <img src="images/sub03_02_img03.png" alt="">
                </div>
            </div>
        </div>
        <div class="container c5 bg-gray">
            <div class="contents-box">
                <h3>시공순서</h3>
                <div class="text-box">
                    <p>바탕면 정리 및 청소</p>
                    <p>아스팔트 프라이머 도포</p>
                    <p>방수하자 발생<br>취약부위 방수층 보강</p>
                    <p>아스팔트 매스틱 도막방수재 도포</p>
                    <p>노출형 아스팔트<br>방수시트 깔기</p>
                    <p>끝단부위 후레싱(Flashing) 마감</p>
                    <p></p>
                    <p></p>
                </div>
            </div>
            <a href="../../hanbon/bbs/board.php?bo_table=A_07&wr_id=18">주요적용실적 다운로드</a>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>