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

<div class="wrap sub0203" id="sub02">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <h3>PRODUCT</h3>
            <h1>제품소개</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a href="sub0201.php">시트방수재</a>
                <div>│</div>
                <a href="sub0202.php">도막방수재</a>
                <div>│</div>
                <a class="slct" href="sub0203.php">부자재</a>
                <div>│</div>
                <a href="sub0204.php">기타</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <h1>부자재</h1>
        <div class="items">
            <div class="i_box">
                <div class="img"></div>
                <div class="txt">
                    <ul>
                        <li>구분<span>아스팔트 프라이머</span></li>
                        <li>용도<span>도막재 도포 or 시트 부착 전 바탕면 정리</span></li>
                        <li>규격<span>18L (CAN)</span></li>
                    </ul>
                </div>
            </div>
            <div class="i_box">
                <div class="img"></div>
                <div class="txt">
                    <ul>
                        <li>구분<span>(톱니흙손)밀대</span></li>
                        <li>용도<span>수평부(바닥) 도막재 도포 작업시</span></li>
                        <li>규격<span>길이 : 1.6 M<br/>톱니흙손부 폭 : 42cm</span></li>
                    </ul>
                </div>
            </div>
            <div class="i_box">
                <div class="img"></div>
                <div class="txt">
                    <ul>
                        <li>구분<span>보강용 밀대</span></li>
                        <li>용도<span>시트 이음부 보강용 도막재 도포시</span></li>
                        <li>규격<span>길이 : 1.6 M<br/>보강부위 폭 : 13cm</span></li>
                    </ul>
                </div>
            </div>
            <div class="i_box">
                <div class="img"></div>
                <div class="txt">
                    <ul>
                        <li>구분<span>(톱니흙손)고대</span></li>
                        <li>용도<span>수직부(벽체) 도막재 도포 작업시</span></li>
                        <li>규격<span>가로 : 27cm<br/>세로 : 10cm</span></li>
                    </ul>
                </div>
            </div>
            <div class="i_box">
                <div class="img"></div>
                <div class="txt">
                    <ul>
                        <li>구분<span>방수·방근 테이프 (PERMA TAPE)</span></li>
                        <li>용도<span>PAPS 방근시트 겹침 이음부위 보강용</span></li>
                        <li>규격<span>폭 : 50mm~<br/>길이 : 20M</span></li>
                    </ul>
                </div>
            </div>
            <div class="i_box">
                <div class="img"></div>
                <div class="txt">
                    <ul>
                        <li>구분<span>AL 누름용 철물</span></li>
                        <li>용도<span>벽체면에 시공된 시트 처짐 및 흘러내림 방지</span></li>
                        <li>규격<span>길이 : 1.6M<br/>폭 : 3cm / 두께 : 2mm</span></li>
                    </ul>
                </div>
            </div>
            <div class="i_box">
                <div class="img"></div>
                <div class="txt">
                    <ul>
                        <li>구분<span>보강용 부직포</span></li>
                        <li>용도<span>코너 부위, 취약 부위 등에 보강용 도막재와 사용</span></li>
                        <li>규격<span>폭 : 100mm~<br/>길이 : 100M</span></li>
                    </ul>
                </div>
            </div>
            <div class="i_box">
                <div class="img"></div>
                <div class="txt">
                    <ul>
                        <li>구분<span>PE 절연필름</span></li>
                        <li>용도<span>누름 콘크리트 타설 전 방수층 보호</span></li>
                        <li>규격<span>두께 : 0.08mm / 0.1mm<br/>폭 : 1.5M(두겹) x 길이 : 91M</span></li>
                    </ul>
                </div>
            </div>
            <div class="i_box">
                <div class="img"></div>
                <div class="txt">
                    <ul>
                        <li>구분<span>우레탄 프라이머</span></li>
                        <li>용도<span>도막재 도포 전 바탕면 정리</span></li>
                        <li>규격<span>17L (CAN)</span></li>
                    </ul>
                </div>
            </div>
            <div class="i_box">
                <div class="img"></div>
                <div class="txt">
                    <ul>
                        <li>구분<span>하이텍 방수층 보호재</span></li>
                        <li>용도<span>누름 콘크리트 타설 전 방수층 보호</span></li>
                        <li>규격<span>두께 : 0.2mm<br/>폭 : 1.2M x 길이 : 100M</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>