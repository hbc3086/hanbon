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

<div class="wrap sub0202-1" id="sub02">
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
                <a class="slct" href="sub0202.php">도막방수재</a>
                <div>│</div>
                <a href="sub0203.php">부자재</a>
                <div>│</div>
                <a href="sub0204.php">기타</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <img src="images/sub0202-1_img.png">
        <div class="txt">
            <h1>ASPHALT MASTIC #2000(바닥용)</h1>
            <div class="content1">
                <h3>개요</h3>
                <p>접착성이 뛰어난 고무화 아스팔트 도막방수재<br/>상온에서 완전히 경화되지 않고 Gel 형상을 유지하는 고형분 80% 이상의 도막재<br><br>
                    포장 : 20kg Bag
                </p>
                <!-- <b>포장</b>
                <p>20kg Bag</p> -->
            </div>
            <div class="content2">
                <div class="left">
                    <h3>특성</h3>
                    <p>뛰어난 접착력으로 어떠한 피도체에도 강한 접착력을 나타내며, 탄력성과 신축성이 우수하여 구조물의 진동에 의한 미세한 균열 발생에 대응력이 뛰어남<br><br>
                        냉공법으로 시공이 간편하고 까다로운 부위에도 무이음매의 방수막을 형성하여 일반 수용성 고무 아스팔트 제품과는 달리 동절기에도 시공가능<br><br>
                        시공부주의에 의한 방수하자 발생시 결함부위 발견 및 부분 보수시공이 간편
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="section2">
        <h3>품질성능기준</h3>
        <table class="table">
            <thead height="63px">
                <tr>
                    <th width="163px">구분</th>
                    <th width="348px">시험항목</th>
                    <th width="118px">단위</th>
                    <th width="600px">품질기준</th>
                    <th width="168px">비고</th>
                </tr>
            </thead>
            <tbody height="600px">
                <tr>
                    <td rowspan="6" style="border-left: none;">ASPHALT<br/>MASTIC<br/>도막 방수재</td>
                    <td>고형분</td>
                    <td>%</td>
                    <td>80 이상</td>
                    <td style="border-right: none;">KS M 3705</td>
                </tr>
                <tr>
                    <td>회분</td>
                    <td>%</td>
                    <td>30 이하</td>
                    <td style="border-right: none;">KS M 0009</td>
                </tr>
                <tr>
                    <td>내열성(60°C)</td>
                    <td>-</td>
                    <td>이상 없을 것</td>
                    <td style="border-right: none;">KS F 4917</td>
                </tr>
                <tr>
                    <td>흘러내림저항성</td>
                    <td>mm</td>
                    <td>3매 모두 흐름길이가 3.0이하이고<br>주름발생 등이 없을 것</td>
                    <td style="border-right: none;">KS F 3211</td>
                </tr>
                <tr>
                    <td>내알칼리성</td>
                    <td>-</td>
                    <td>이상 없을 것</td>
                    <td style="border-right: none;">KS M ISO 2812</td>
                </tr>
                <tr>
                    <td>저온굴곡성(-15°C)</td>
                    <td>-</td>
                    <td>이상 없을 것</td>
                    <td style="border-right: none;">KS M 5000</td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>