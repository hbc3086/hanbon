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

<div class="wrap sub0308" id="sub03">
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
            <h1>하이텍 복합방수</h1>
        </div>
        <div class="container c1">
            <div class="contents-box">
                <h3>개요 & 특성</h3>
                <div class="img-box">
                    <img src="images/sub03_08_img.png" alt="">
                </div>
                <div class="text-box">
                    <ul>
                        <li>도막방수층이 바탕면과의 완전한 접착을 이루며 신축성이 뛰어나 콘크리트 구조물의 초기 미세한 균열과 거동 대응력 우수</li>
                        <li>KS F 2622 '멤브레인 방수층 성능시험'(아스팔트 도막방수 + 아스팔트 펠트) 통과로 우수한 방수성능 입증</li>
                        <li>아스팔트 도막 및 펠트 2중 방수층 위에 하이텍 아스팔트 도막방수재 도포</li>
                        <li>방수층 보호재와 동시 시공가능</li>
                        <li>적층 구조로 하자 위험이 적고 방수 시트 이음매 보강으로 방수의 내구성 및 안정성 확보</li>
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
                            아스팔트 도막재 + 아스팔트 펠트 + 하이텍 아스팔트 도막방수재 + 보호재
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container c3">
            <div class="contents-box">
                <h3>적용제품</h3>
                <img src="images/sub03_08_img02.png" alt="">
            </div>
        </div>
        <div class="container c5 bg-gray">
            <div class="contents-box">
                <h3>시공순서</h3>
                <div class="text-box">
                    <p>바탕면 정리 및 청소<br><br>콘크리트 바탕면은 평활하여야 하며 들뜸, 레이턴스, <br>돌기부등을 파취하고 흙, 먼지, 모래등 <br>이물질 제거 및 청소</p>
                    <p>아스팔트 프라이머 도포<br><br>로울러를 사용하여 아스팔트 프라이머를 <br>균일하게 도포, 건조</p>
                    <p>방수하자 발생 취약부위 방수층 보강<br><br>고무 아스팔트 도막 방수재(Perma Seal#3000) <br>도포와 동시에 보강용 폴리에스터 부직포 <br>부착으로 방수층 보강<br><span>*과도한 V커팅을 금지하며 보강용 도막재가 <br>과도포되지 않도록 주의한다.</span></p>
                    <p>고무 아스팔트 도막방수재(Perma Seal)도포<br><br>톱니 고무 흙손을 사용하여 고무 아스팔트 <br>도막방수재를 도포 <br>(바닥면 Perma Seal#2000 / <br>벽체면 Perma Seal #3000)</p>
                    <p>아스팔트 펠트 깔기(THK:0.5mm)<br><br>고무 아스팔트 도막 방수재 도포와 동시에 도막 <br>방수층 위에 스트레치 아스팔트 펠트 깔기, <br>겹침 연결 이음 폭 50mm 부위에 도막 방수재 <br>도포 후 펠트 겹침 연결 이음 부위를 보강</p>
                    <p>하이텍 도막방수재 도포 (0.5kg)<br><br>로울러를 이용하여 골고루 도포</p>
                    <p>방수층 보호재 부착 및 이음매 테이프 보강<br><br>보호재 겹침 연결 이음 부위 상부에 테이프 보강</p>
                    <p>무근 콘크리트 타설<br><br>무근 콘크리트를 타설</p>
                </div>
            </div>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>