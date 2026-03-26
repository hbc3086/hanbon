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
        <img src="images/ASPHALT.png">
        <div class="txt">
            <h1>아스팔트 펠트 (ASPHALT FELT)</h1>
            <div class="content1">
                <h3>개요</h3>
                <p>신축성이 있는 폴리에스터 부직포에 아스팔트 콤파운드를 함침시킨 FELT<br>(KS F 4901 규격 제품)</p>
                <b>규격</b>
                <p>두께 0.5mm X 폭 1M X 길이 30M / Roll (30㎡)</p>
                <p>두께 0.3mm X 폭 1M X 길이 50M / Roll (50㎡)</p>
            </div>
            <div class="content2">
                <div class="left">
                    <h3>특성</h3>
                    <p>탄성이 우수한 고무아스팔트 도막방수재와 일체화가 되면서 균열 및 진동이 심한 <br>콘크리트 구조물의 대응력 우수</p>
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
                    <td rowspan="5" style="border-left: none;">Stretchy<br>Asphalt Felt</td>
                    <td rowspan="2">인장성능<br>(나비 10mm당)</td>
                    <td>길이방향</td>
                    <td>N/cm</td>
                    <td>70 이상</td>
                    <td rowspan="5" style="border-right: none;">KS F 4901 : 2007</td>
                </tr>
                <tr>
                    <td>나비방향</td>
                    <td>N/cm</td>
                    <td>50 이상</td>
                </tr>
                <tr>
                    <td colspan="2">굴곡성능</td>
                    <td>-</td>
                    <td>잔금이 생기지 않을 것</td>
                </tr>
                <tr>
                    <td colspan="2">아스팔트 침투상황</td>
                    <td>-</td>
                    <td>아스팔트의 불침투 부분이 없을 것</td>
                </tr>
                <tr>
                    <td colspan="2">가열감량</td>
                    <td>-</td>
                    <td>5 이하</td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>