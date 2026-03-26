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

<div class="wrap sub0201-1" id="sub02">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <h3>PRODUCT</h3>
            <h1>제품소개</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a class="slct" href="sub0201.php">시트방수재</a>
                <div>│</div>
                <a href="sub0202.php">도막방수재</a>
                <div>│</div>
                <a href="sub0203.php">부자재</a>
                <div>│</div>
                <a href="sub0204.php">기타</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <img src="images/PAPS.png">
        <div class="txt">
            <h1>PAPS 방수·방근시트</h1>
            <div class="content1">
                <h3>개요</h3>
                <p>AL필름 양면에 폴리에스터 필름을 접합한 방근필름 하부면에 개질아스팔트 <br>콤파운드를 일정 두께로 피복시킨 자착식 타입의 방수·방근시트</p>
                <b>규격</b>
                <p>두께 1mm X 폭 1M X 길이 20M / Roll (20㎡)</p>
            </div>
            <div class="content2">
                <div class="left">
                    <h3>특성</h3>
                    <p>방수·방근의 기본성능인 수밀성, 방근성, 내약품성, 내박테리아성 우수<br>인장·인열강도 우수<br>비료나 농약 및 토양속의 발테리아등의 대응성 우수<br>반복적인 신축에 대한 내피로성능과 치수안정성 우수</p>
                </div>
                <!-- <div class="right">
                    <h3>시트 구성도</h3>
                    <div class="img"></div>
                </div> -->
            </div>
        </div>
    </div>
    <div class="section2">
        <h3>품질성능기준</h3>
        <table class="table">
            <thead height="63px">
                <tr>
                    <th width="160px">구&nbsp;&nbsp;&nbsp;분</th>
                    <th width="348px" colspan="2">시험항목</th>
                    <th width="118px">단&nbsp;&nbsp;&nbsp;위</th>
                    <th width="600px">품질기준</th>
                    <th width="168px">비&nbsp;&nbsp;&nbsp;고</th>
                </tr>
            </thead>
            <tbody height="600px">
                <tr>
                    <td rowspan="6" style="border-left: none;">PAPS<br>방수·방근 시트</td>
                    <td rowspan="2">인장성능</td>
                    <td>인장강도</td>
                    <td>N/mm</td>
                    <td>5 이상</td>
                    <td rowspan="2" style="border-right: none;">KS F 4917<br/>: 2016</td>
                </tr>
                <tr>
                    <td>신장율</td>
                    <td>%</td>
                    <td>15 이상</td>
                </tr>
                <tr>
                    <td rowspan="2">내화학성능</td>
                    <td>내산성(23°C)</td>
                    <td>72시간<br>5%, 황산</td>
                    <td>이상 없을 것</td>
                    <td rowspan="2" style="border-right: none;">KS M ISO 175<br>: 2010 시험기준</td>
                </tr>
                <tr>
                    <td>내알칼리성(23°C)</td>
                    <td>72시간<br>5%, NaOH</td>
                    <td>이상 없을 것</td>
                </tr>
                <tr>
                    <td colspan="2">내피로성능</td>
                    <td>-</td>
                    <td>잔금, 찢김, 파단이 생기지 않을 것</td>
                    <td style="border-right: none;">KS F 4917<br>: 2016</td>
                </tr>
                <tr>
                    <td colspan="2">인공지반녹화용 방수 및 방근재료의<br>방근 성능</td>
                    <td>24개월</td>
                    <td>6개 시험체 뿌리 침입 및 관통 없음</td>
                    <td style="border-right: none;">KF F 4938<br>: 2010</td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>