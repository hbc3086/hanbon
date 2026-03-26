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
        <img src="images/SBS.png">
        <div class="txt">
            <h1>교면용 방수시트</h1>
            <div class="content1">
                <h3>개요</h3>
                <p>폴리에스터 장섬유 부직포를 보강재로 SBS 개량 아스팔트를 완전 함침한후 보강재를 <br>상부로 하며 아스콘 포장시 열에 견디는 힘을 강화, 표면은 규사로 마감, 아스콘과의 <br>접착을 향상시켰으며 하부는 PE필름으로 마감한 교면용 방수시트</p>
                <b>규격</b>
                <p>두께 2mm X 폭 1M X 길이 10M / Roll (10㎡)</p>
            </div>
            <div class="content2">
                <div class="left">
                    <h3>특성</h3>
                    <p>아스콘 포장층 아래로 유입되는 수분 차단<br>기온 변화에 의한 상판과 아스콘간에 발생되는 스트레스를 흡수하여 포장의 파손 방지<br>강판과 아스콘에 완전 접착되어 차량의 급출발, 급제동 등의 충격에 의한 아스콘 슬라이딩 현상 방지<br>교면용 방수시트 시공 후 즉시 아스콘 포장 가능</p>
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
                    <th width="466px" colspan="3">항&nbsp;&nbsp;&nbsp;목</th>
                    <th width="600px">품질 기준</th>
                    <th width="168px">적용 시험 항목</th>
                </tr>
            </thead>
            <tbody height="600px">
                <tr>
                    <td rowspan="21" style="border-left: none;">교면용<br>방수시트</td>
                    <td rowspan="6">인장성능</td>
                    <td rowspan="3">인장강도(N/mm)</td>
                    <td>무처리</td>
                    <td>13.0 이상</td>
                    <td rowspan="6" style="border-right: none;">4.4</td>
                </tr>
                <tr>
                    <td>알칼리 처리</td>
                    <td>13.0 이상</td>
                </tr>
                <tr>
                    <td>가열 처리</td>
                    <td>13.0 이상</td>
                </tr>
                <tr>
                    <td rowspan="3">신장률(%)</td>
                    <td>무처리</td>
                    <td>33 이상</td>
                </tr>
                <tr>
                    <td>알칼리 처리</td>
                    <td>33 이상</td>
                </tr>
                <tr>
                    <td>가열 처리</td>
                    <td>33 이상</td>
                </tr>
                <tr>
                    <td rowspan="4">전단 접착 성능</td>
                    <td rowspan="2">전단 접착 강도<br>(MPa)</td>
                    <td>-20°C</td>
                    <td>0.80 이상</td>
                    <td rowspan="4" style="border-right: none;">4.5</td>
                </tr>
                <tr>
                    <td>20°C</td>
                    <td>0.15 이상</td>
                </tr>
                <tr>
                    <td rowspan="2">전단 접착 변형률<br>(%)</td>
                    <td>-20°C</td>
                    <td>0.5 이상</td>
                </tr>
                <tr>
                    <td>20°C</td>
                    <td>1.0 이상</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="2">인장 접착 강도(MPa)</td>
                    <td>-20°C</td>
                    <td>1.2 이상</td>
                    <td rowspan="2" style="border-right: none;">4.6</td>
                </tr>
                <tr>
                    <td>20°C</td>
                    <td>0.6 이상</td>
                </tr>
                <tr>
                    <td colspan="2">수침 7일 후의 인장 접착 강도(MPa)</td>
                    <td>20°C</td>
                    <td>수침 전의 70% 이상</td>
                    <td style="border-right: none;">4.7</td>
                </tr>
                <tr>
                    <td colspan="3">내투수성</td>
                    <td>투수되지 않을 것</td>
                    <td style="border-right: none;">4.8</td>
                </tr>
                <tr>
                    <td colspan="3">염화 이온 침투 저항성(coulombs)</td>
                    <td>100 이하</td>
                    <td style="border-right: none;">4.9</td>
                </tr>
                <tr>
                    <td colspan="3">내움푹 패임</td>
                    <td>구멍이 생기지 않을 것</td>
                    <td style="border-right: none;">4.10</td>
                </tr>
                <tr>
                    <td colspan="2">내열 치수 안정성(%)</td>
                    <td>150°C, 30분</td>
                    <td>±2.0 이내</td>
                    <td style="border-right: none;">4.11</td>
                </tr>
                <tr>
                    <td colspan="2">저온 굴곡성</td>
                    <td>-20°C</td>
                    <td>균열이 없을 것</td>
                    <td style="border-right: none;">4.12</td>
                </tr>
                <tr>
                    <td colspan="3">접합 강도(N/mm)</td>
                    <td>5.0 이상</td>
                    <td style="border-right: none;">4.13</td>
                </tr>
                <tr>
                    <td colspan="3">내피로성</td>
                    <td>잔금, 찢김, 파단이 생기지 않을 것</td>
                    <td style="border-right: none;">4.14</td>
                </tr>
                <tr>
                    <td colspan="2">내균열성</td>
                    <td>-20°C</td>
                    <td>잔금, 찢김, 파단이 생기지 않을 것</td>
                    <td style="border-right: none;">4.15</td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>