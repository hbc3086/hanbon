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
        <img src="images/PROTEC.png">
        <div class="txt">
            <h1>PROTEC 방수시트</h1>
            <div class="content1">
                <h3>개요</h3>
                <p>다국적 기업 듀퐁사의 타이벡(TYVEK) 특수필름을 상부에 적용하고 하부면에 <br>SBS개량 아스팔트 콤파운드를 일정두께로 도포한후 이면에 이형필름을 부착한 <br>자착성능을 가진 방수시트</p>
                <b>규격</b>
                <p>두께 1.0mm X 폭 1M X 길이 15M / Roll (15㎡)</p>
                <p>두께 2.0mm X 폭 1M X 길이 10M / Roll (10㎡)</p>
            </div>
            <div class="content2">
                <div class="left">
                    <h3>특성</h3>
                    <p>듀퐁(Dupont)사의 Tyvek 특수 방수 필름층(4겹) 사용 (기존 아스팔트 방수시트 <br>대비 인장성능 40% 이상 향상)<br>방수층 보호재 성능 겸비 -> 시공 기간 단축</p>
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
                    <td rowspan="8" style="border-left: none;">PROTEC<br>방수시트</td>
                    <td rowspan="2">인장성능<br>(무처리)</td>
                    <td>인장강도(길이, 너비)</td>
                    <td>N/mm</td>
                    <td>5 이상</td>
                    <td rowspan="8" style="border-right: none;">KS F 4917 : 2022<br>'개량 아스팔트 시트'</td>
                </tr>
                <tr>
                    <td>신장율(길이, 너비)</td>
                    <td>%</td>
                    <td>15 이상</td>
                </tr>
                <tr>
                    <td colspan="2">인열성능(길이, 너비)</td>
                    <td>N</td>
                    <td>20 이상</td>
                </tr>
                <tr>
                    <td rowspan="2">내열성능</td>
                    <td>흘러내림길이</td>
                    <td>mm</td>
                    <td>5 이하</td>
                </tr>
                <tr>
                    <td>겉모양</td>
                    <td></td>
                    <td>이상 없을 것</td>
                </tr>
                <tr>
                    <td colspan="2">내피로성능</td>
                    <td></td>
                    <td>이상 없을 것</td>
                </tr>
                <tr>
                    <td colspan="2">내움푹패임성능</td>
                    <td></td>
                    <td>이상 없을 것</td>
                </tr>
                <tr>
                    <td colspan="2">굴곡성능(무처리, -15°C)</td>
                    <td></td>
                    <td>이상 없을 것</td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>