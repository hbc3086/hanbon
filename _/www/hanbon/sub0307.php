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

<div class="wrap sub0307" id="sub03">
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
            <h1>PAPS 방근시스템</h1>
        </div>
        <div class="container c1">
            <div class="contents-box">
                <h3>개요 & 특성</h3>
                <div class="img-box">
                    <img src="images/sub03_07_img.png" alt="">
                </div>
                <div class="text-box">
                    <ul>
                        <li>방근 성능이 인증된 PET+알루미늄(AL)+PET 3겹 일체형 방근 필름층이 적용된 자착식형 시트공법</li>
                        <li>시트 겹침 부위 상부에 보강용 테이프 및 도막재 도포로 완전한 수밀성 확보</li>
                        <li>가열 도구나 접착제등을 사용하지 않고 직접 부착시키는 간편 시공</li>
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
                            <div><span class="horizontal">수평부 (바닥)</span><span class="vertical">수직부 (벽체)</span></div>
                            프라이머 or 기존 방수층 + 방근시트
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container c3">
            <div class="contents-box">
                <h3>적용제품</h3>
                <img src="images/sub03_07_img02.png" alt="">
            </div>
        </div>
        <div class="container c5 bg-gray">
            <div class="contents-box">
                <h3>시공순서</h3>
                <div class="text-box">
                    <p>바탕면 정리 및 청소<br><br>콘크리트 바탕면은 평활하여야 하며 <br>이물질 제거 및 청소</p>
                    <p>프라이머 도포<br><br>로울러 사용하여 프라이머를 <br>균일하게 도포하여 건조</p>
                    <p>방수층 시공<br><br>도막,시트,복합 방수층 시공</p>
                    <p>PAPS 방근시트 깔기<br><br>기존 방수층 상부에 시공(시트접합:100mm)</p>
                    <p>PAPS 방근시트 이음부위 보강<br><br>방근시트 겹침 연결 이음 부위 상부에 방수·<br>방근테이프(Perma Tape:폭50mm) <br>부착 후 보강 방근씰(Perma Seal Green)도포</p>
                    <p>무근 콘크리트 타설<br><br>방근층과 무근 콘크리트층의 절연기능을 나타내는 <br>폴리에틸렌 필름깔기 후 무큰 콘크리트 타설</p>
                    <p></p>
                    <p></p>
                </div>
            </div>
            <a href="../../hanbon/bbs/board.php?bo_table=A_07&wr_id=13">주요적용실적 다운로드</a>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>