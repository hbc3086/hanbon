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

<div class="wrap sub0301-02" id="sub03">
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
            <h1>MAS & MAS-U 복합방수</h1>
            <div class="menu-list">
                <ul>
                    <li><a href="sub0301-01.php">MAS 복합방수</a></li>
                    <li class="slct"><a href="sub0301-02.php">MAS-U 복합방수</a></li>
                </ul>
            </div>
        </div>
        <div class="container c1">
            <div class="contents-box">
                <h3>개요 & 특성</h3>
                <div class="img-box">
                    <img src="images/sub03_01_asphalt.png" alt="">
                    <img src="images/sub03_01_img02.png" alt="">
                </div>
                <div class="text-box">
                    <ul>
                        <li>신장율이 뛰어난 수직부용 우레탄 도막재 적용으로 수직부와 수평부 사이와 코너 등 취약 부위를 보강한 공법</li>
                        <li>아스팔트 매스틱 도막 방수재의 접착력에 의해 콘크리트 바탕면과 완전 접착되어 들뜸 · 박리 현상 없는 도막 방수층 형성</li>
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
                            <span class="vertical">수직부 (벽체)</span>
                            내수성 물리적 성질이 뛰어나며 시공성이 우수한 무용제형 우레탄 도막방수
                        </li>
                        <li>
                            <span class="horizontal">수평부 (바닥)</span>
                            도막재와 시트가 결합한 MAS 이중복합방수
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container c3">
            <div class="contents-box">
                <h3>적용제품</h3>
                <img src="images/sub03_01_img03.png" alt="">
                <div class="img-box">
                    <img src="images/sub03_01_img04.png" alt="">
                    <img src="images/sub03_01_img05.png" alt="">
                </div>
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
                    <p>방수하자발생 취약부위 방수층 보강<br>(우레탄 PU-3000과 보강포 사용)</p>
                    <p>(수직부) 매스틱 우레탄 #3000 도포</p>
                    <p>아스팔트 프라이머 도포</p>
                    <p>아스팔트 도막재 도포 및<br>방수시트 깔기 (수평부)</p>
                    <p>시트 이음부위 보강용<br>도막재 보강</p>
                    <p>방수층 절연 보호재 / 보호필름 깔기 후<br>무근 콘크리트 타설</p>
                    <p>지하벽체면 방수층 보호재<br>부착 후 토사 되메우기</p>
                </div>
            </div>
            <a href="../../hanbon/bbs/board.php?bo_table=A_07&wr_id=19">주요적용실적 다운로드</a>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>