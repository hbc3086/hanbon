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
        <img src="images/PU2000_01.png">
        <div class="txt">
            <h1></h1>
            <div class="content1">
                <h3>개요</h3>
                <p>무용제형 우레탄 도막방수재로서 KS F 3211 우레탄고무계 2류 품질기준을 만족하며 2액형(주제/강화제)으로 구분 되어 있는 제품<br><br>
                    규격 : [주제] 20kg can + [경화제] 5kg can
                </p>
            </div>
            <div class="content2">
                <div class="left">
                    <h3>특성</h3>
                    <p>탄성·신율이 우수한 2액형 무용제형 탄성 우레탄이 콘크리트 바탕면과 완전 접착되어 들뜸·박리 현상없는 도막 방수층 형성<br><br>
                        콘크리트 구조체의 신축·팽창이나 균열에 유연성있게 대응 가능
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
                    <th width="348px" colspan="2">시험항목</th>
                    <th width="118px">단위</th>
                    <th width="600px">품질기준</th>
                    <th width="168px">비고</th>
                </tr>
            </thead>
            <tbody height="600px">
                <tr>
                    <td rowspan="3" style="border-left: none;">인장성능</td>
                    <td colspan="2">인장 강도</td>
                    <td>N/m㎡</td>
                    <td>2.0 이상</td>
                    <td rowspan="22" style="border-right: none;">KS M 3705</td>
                </tr>
                <tr>
                    <td colspan="2">파단시의 신장률</td>
                    <td>%</td>
                    <td>550 이상</td>
                </tr>
                <tr>
                    <td colspan="2">항장적</td>
                    <td>N/mm</td>
                    <td>294.2 이상</td>
                </tr>
                <tr>
                    <td style="border-left: none;">인열 성능</td>
                    <td colspan="2">인열 강도</td>
                    <td>N/mm</td>
                    <td>12.8 이상</td>
                </tr>
                <tr>
                    <td rowspan="5" style="border-left: none;">온도 의존성</td>
                    <td rowspan="2">인장강도 비</td>
                    <td>(-20°C)</td>
                    <td>%</td>
                    <td>100 이상</td>
                </tr>
                <tr>
                    <td>(60°C)</td>
                    <td>%</td>
                    <td>35 이상</td>
                </tr>
                <tr>
                    <td rowspan="3">파단시<br>물림부<br>신장률</td>
                    <td>(-20°C)</td>
                    <td>%</td>
                    <td>300 이상</td>
                </tr>
                <tr>
                    <td>(20°C)</td>
                    <td>%</td>
                    <td>350 이상</td>
                </tr>
                <tr>
                    <td>(60°C)</td>
                    <td>%</td>
                    <td>200 이상</td>
                </tr>
                <tr>
                    <td colspan="3" style="border-left: none;">가열 신축 성상</td>
                    <td>%</td>
                    <td>-4 이상 1 이하</td>
                </tr>
                <tr>
                    <td rowspan="4" style="border-left: none;">열화 처리 후의<br>인장 성능</td>
                    <td rowspan="2">인장강도 비</td>
                    <td>가열처리</td>
                    <td>%</td>
                    <td>80 이상 150 이하</td>
                </tr>
                <tr>
                    <td>알칼리 처리</td>
                    <td>%</td>
                    <td>80 이상 150 이하</td>
                </tr>
                <tr>
                    <td rowspan="2">파단시의<br>신장률</td>
                    <td>가열처리</td>
                    <td>%</td>
                    <td>500 이상</td>
                </tr>
                <tr>
                    <td>알칼리 처리</td>
                    <td>%</td>
                    <td>500 이상</td>
                </tr>
                <tr>
                    <td colspan="2" style="border-left: none;">신장 시의 열화 성능</td>
                    <td>가열처리</td>
                    <td>-</td>
                    <td>어느 시험편에도 갈라진 잔금 및 뚜렷한 변형이 없을 것</td>
                </tr>
                <tr>
                    <td rowspan="3" style="border-left: none;">부착 성능</td>
                    <td>무처리</td>
                    <td>부착강도</td>
                    <td>N/m㎡</td>
                    <td>0.7 이상</td>
                </tr>
                <tr>
                    <td rowspan="2">냉온 반복<br>처리 후</td>
                    <td>부착강도</td>
                    <td>N/m㎡</td>
                    <td>0.5 이상</td>
                </tr>
                <tr>
                    <td>도막상태</td>
                    <td>-</td>
                    <td>어느 시험체에도 도막의 들뜸, 박리 부분이 없을 것</td>
                </tr>
                <tr>
                    <td colspan="3" style="border-left: none;">내피로 성능</td>
                    <td>-</td>
                    <td>어느 시험체에도 도막의 구멍 뚫림, 박리 부분이 없을 것</td>
                </tr>
                <tr>
                    <td rowspan="2" style="border-left: none;">흘러내림 저항 성능</td>
                    <td>흘러내림<br>길이</td>
                    <td></td>
                    <td>mm</td>
                    <td>어느 시험체라도 3 이하</td>
                </tr>
                <tr>
                    <td>주름 발생</td>
                    <td></td>
                    <td>-</td>
                    <td>어느 시험체에도 없을 것</td>
                </tr>
                <tr>
                    <td colspan="3" style="border-left: none;">고형분</td>
                    <td>%</td>
                    <td>표기값. ± 3</td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>