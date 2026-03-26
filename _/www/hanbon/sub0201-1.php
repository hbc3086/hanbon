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
        <img src="images/sub0201-1_img.png">
        <div class="txt">
            <h1>MAS 아스팔트 방수시트</h1>
            <div class="content1">
                <h3>개요</h3>
                <p>SBS고무 아스팔트 콤파운드를 중심으로 상부표면에 PE필름을 접착하고 하부면에는 <br>폴리에스터 부직포를 함침시킨 롤형의 방수시트</p>
                <b>규격</b>
                <p>MAS 1 : 두께 1mm X 폭 1M X 길이 20M / Roll (20㎡)</p>
                <p>MAS 2 : 두께 2mm X 폭 1M X 길이 10M / Roll (10㎡)</p>
            </div>
            <div class="content2">
                <div class="left">
                    <h3>특성</h3>
                    <p>반복적인 신축에 대한 내피로성능과 치수안정성 우수<br/>KS F 4917 개량아스팔트 시트 성능 만족</p>
                </div>
                <div class="right">
                    <h3>시트 구성도</h3>
                    <div class="img"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="section2">
        <h3>품질성능기준</h3>
        <table class="table">
            <thead height="63px">
                <tr>
                    <th width="160px">구&nbsp;&nbsp;&nbsp;분</th>
                    <th width="348px" colspan="3">시험항목</th>
                    <th width="118px">단&nbsp;&nbsp;&nbsp;위</th>
                    <th width="600px">품질기준</th>
                    <th width="168px">비&nbsp;&nbsp;&nbsp;고</th>
                </tr>
            </thead>
            <tbody height="600px">
                <tr>
                    <td rowspan="17" style="border-left: none;">MAS1,2</td>
                    <td rowspan="7">인장<br/>성능</td>
                    <td rowspan="3">인장<br/>강도</td>
                    <td>무처리</td>
                    <td rowspan="3">N/mm</td>
                    <td>5.0 이상</td>
                    <td rowspan="17" style="border-right: none;">KS F 4917<br/>비노출 복층<br/>A종 2류</td>
                </tr>
                <tr>
                    <td>가열 후</td>
                    <td rowspan="2">무처리 시험치의 80% 이상</td>
                </tr>
                <tr>
                    <td>알칼리 침지 후</td>
                </tr>
                <tr>
                    <td rowspan="3">신장률</td>
                    <td>무처리</td>
                    <td rowspan="3">%</td>
                    <td>15 이상</td>
                </tr>
                <tr>
                    <td>가열 후</td>
                    <td rowspan="2">무처리 시험치의 80% 이상</td>
                </tr>
                <tr>
                    <td>알칼리 침지 후</td>
                </tr>
                <tr>
                    <td>항장적</td>
                    <td>무처리</td>
                    <td>N·%/mm</td>
                    <td>200 이상</td>
                </tr>
                <tr>
                    <td colspan="3">인열 성능</td>
                    <td>N</td>
                    <td>20 이상</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="2">내열 성능</td>
                    <td>흘러내림길이</td>
                    <td>mm</td>
                    <td>5 이하</td>
                </tr>
                <tr>
                    <td>겉모양</td>
                    <td>-</td>
                    <td>흘러내리거나 발포되지 않을 것</td>
                </tr>
                <tr>
                    <td colspan="3">내피로 성능</td>
                    <td>-</td>
                    <td>잔금, 찢김, 파단이 생기지 않을 것</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="2">치수 안정성</td>
                    <td>치수 변화율</td>
                    <td>%</td>
                    <td>0.0±1.0</td>
                </tr>
                <tr>
                    <td>겉모양</td>
                    <td>-</td>
                    <td>이상한 주름, 휨, 층간의 박리가 생기지 않을 것</td>
                </tr>
                <tr>
                    <td colspan="3">접합 성능</td>
                    <td>N/mm</td>
                    <td>5.0 이상 또는 나비방향 무처리 인장강도의 70% 이상</td>
                </tr>
                <tr>
                    <td colspan="3">내움푹패임 성능</td>
                    <td>-</td>
                    <td>구멍이 생기지 않을 것</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="2">굴곡 성능</td>
                    <td>무처리</td>
                    <td>-</td>
                    <td>-15˚C에서 잔금이 생기지 않을 것</td>
                </tr>
                <tr>
                    <td>가열 후</td>
                    <td>-</td>
                    <td>-5˚C에서 잔금이 생기지 않을 것</td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>