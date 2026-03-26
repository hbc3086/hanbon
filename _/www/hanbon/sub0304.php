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

<div class="wrap sub0304" id="sub03">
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
            <h1>3PS 방수</h1>
        </div>
        <div class="container c1">
            <div class="contents-box">
                <h3>개요 & 특성</h3>
                <div class="img-box">
                    <img src="images/sub03_04_img.png" alt="">
                    <img src="images/sub03_04_img02.png" alt="">
                </div>
                <div class="text-box">
                    <ul>
                        <li>도막방수층이 바탕면과의 완전한 접착을 이루며 신축성이 뛰어나 콘크리트 구조물의 초기 미세한 균열과 거동 대응력 우수</li>
                        <li>KS F 2622 '멤브레인 방수층 성능 시험'(아스팔트 도막방수 + 아스팔트 펠트) 통과로 우수한 방수성능 입증</li>
                        <li>아스팔트 도막 및 펠트 2중 방수층 위에 PROTEC 자착식 방수시트 연속 작업</li>
                        <li>듀폰(Dupont)사의 Tyvek 특수 방수 필름층 (4겹) 사용 (기존 아스팔트 방수시트 대비 인장성능 40%이상 향상)</li>
                        <li>적층 구조로 하자 위험이 적고 방수 시트 이음매 보강으로 방수의 내구성 및 안정성 확보</li>
                        <li>방수층 보호재 성능 겸비 -> 시공 기간 단축</li>
                    </ul>
                    <img src="images/sub03_04_img03.png" alt="">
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
                            아스팔트 도막재 + 아스팔트 펠트 + PROTEC 자착식 방수시트
                        </li>
                        <li>
                            <span class="vertical">수직부 (벽체)</span>
                            내수성 물리적 성질이 뛰어나며 시공성이 우수한 무용제형 우레탄 도막방수재
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container c3">
            <div class="contents-box">
                <h3>적용제품</h3>
                <img src="images/sub03_04_img04.png" alt="">
            </div>
        </div>
        <div class="container c4">
            <div class="contents-box">
                <h3>품질 기준</h3>
                <p>KS F 4917 개량 아스팔트 방수시트 / KS F 3211 건설용 도막방수재 / KS F 4910 건축용 실링재</p>
            </div>
        </div>
        <div class="container c5 bg-gray">
            <div class="contents-box">
                <h3>시공순서</h3>
                <div class="text-box">
                    <p>바탕면 정리 및 청소</p>
                    <p>방수하자 발생 취약부위 방수층 보강</p>
                    <p>수직부: 무용제형 우레탄 시공</p>
                    <p>수평부: 아스팔트 프라이머 도포<br><span>※ 취약부위 보강작업한 폴리에스터 부직포 위에<br>프라이머 시공을 금한다.</span></p>
                    <p>고무 아스팔트 도막방수재(Perma Seal)도포</p>
                    <p>아스팔트 펠트 깔기<br>(이음부위 겹침 50mm이상)</p>
                    <p>PROTEC 자착식 방수시트 깔기<br>(이음부위 겹침 100mm이상)</p>
                    <p>시트 이음부위 보강용 도막재 보강</p>
                    <p>방수층 절연 보호재 / 보호필름 깔기 후 <br>무근 콘크리트 타설</p>
                    <p></p>
                    <p></p>
                    <p></p>
                </div>
            </div>
            <a href="../../hanbon/bbs/board.php?bo_table=A_07&wr_id=16">주요적용실적 다운로드</a>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>