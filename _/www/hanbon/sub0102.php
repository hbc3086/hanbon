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

<div class="wrap sub0102" id="sub01">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <div class="logo"></div>
            <h1>연혁</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a href="sub0101.php">회사개요</a>
                <div>│</div>
                <a class="slct" href="sub0102.php">연혁</a>
                <div>│</div>
                <a href="sub0103.php">인증서</a>
                <div>│</div>
                <a href="sub0104.php">찾아오시는 길</a>
            </div>
        </div>
    </div>
    <div class="section1">
    </div>
    <div class="section2">
        <div class="img">
        </div>
        <div class="txt">
            <div class="area1">
                <h1>2020~</h1>
                <ul>
                    <li>시트/ 매스틱공정 스마트공장구축(MES)</li>
                    <li>자착식 방수시트 ‘재난안전신기술 NET’획득</li>
                    <li>녹색기술 인증 획득</li>
                    <li>다국적기업 DUPONT사 공동개발한 PROTEC시트 출시</li>
                </ul>
            </div>
            <div class="area2">
                <h1>2018~</h1>
                <ul>
                    <li>INNO-BIZ('A'등급/기술혁신형 중소기업)으로 선정(중소벤처기업부)</li>
                    <li>3PS 방수·방근 출시</li>
                    <li>인도네시아 건설업체와 마케팅 MOU 체결</li>
                    <li>자착식형 방수시트 KS F 4934 인증</li>
                </ul>
            </div>
            <div class="area3">
                <h1>2016~</h1>
                <ul>
                    <li>아산시 지역경제활성화 표창</li>
                    <li>자착식형 아스팔트 방수시트 인도네시아 수출개시</li>
                    <li>모범납세자 선정</li>
                    <li>연간판매량:3,000,000m 돌파</li>
                </ul>
            </div>
            <div class="area4">
                <h1>2014~</h1>
                <ul>
                    <li>아산공장 Asphalt Sheet 신규라인 가동</li>
                    <li>충청남도 수출탑 수상</li>
                    <li>유망 중소기업 지정</li>
                    <li>개량 아스팔트 방수시트 KS F 4917 인증획득</li>
                </ul>
            </div>
            <div class="area5">
                <h1>2009~</h1>
                <ul>
                    <li>아스팔트 도막방수재(ASPHALT MASTIC)  중국 수출 개시</li>
                    <li>수출유망 중소기업지정(중소기업청)</li>
                    <li>ISO 9001 품질경영시스템 인증서 획득</li>
                    <li>ISO 14001:2004(환경경영시스템)인증서 획득</li>
                    <li>OHSAS 18001:2007(안전보건경영시스템)인증서 획득</li>
                    <li>베트남 시공법인 설립</li>
                </ul>
            </div>
            <div class="area6">
                <h1>2004~</h1>
                <ul>
                    <li>우량기술기업 선정(기술신용보증기금)</li>
                    <li>INNO-BIZ(“A”등급/기술혁신형 중소기업)로 선정</li>
                    <li>MAS 복합방수  ‘TAIWAN, VIETNAM, MONGOLIA’ 수출 개시</li>
                    <li>TAIWAN에서 건설우량 기술로 인증</li>
                </ul>
            </div>
            <div class="area7">
                <h1>2000</h1>
                <ul>
                    <li>벤처기업으로 지정(중소기업청) / 품질인증(Q-MARK)지정서 획득</li>
                    <li>건설교통부  ‘Asphalt Mastic 도막 및 시트 이중방수공법‘(MAS복합방수)</li>
                </ul>
            </div>
            <div class="area8">
                <h1>1998</h1>
                <ul>
                    <li>한본인더스트리 주식회사 설립</li>
                </ul>
            </div>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>