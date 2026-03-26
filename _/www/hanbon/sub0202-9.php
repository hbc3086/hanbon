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
        <img src="images/PRIMER.png">
        <div class="txt">
            <h1>하이텍 프라이머 일체형 도막방수재</h1>
            <div class="content1">
                <h3>개요</h3>
                <p>하이텍 프라이머 일체형 도막방수재는 일액형으로 신장율이 뛰어난 고무 아스팔트계 제품으로 콘크리트, 시멘트 모르파트, 철재 등의 표면에 도포하여 아스팔트 시트 시공층과 접착력(Adhesion)을 강화시키는 동시에 방수 역할을 하는 복합방수 전용 제품
                </p>
            </div>
            <div class="content2">
                <div class="left">
                    <h3>특성</h3>
                    <p>방수공사의 프라이머 겸 1차 도막 방수재(Waterproofing Membrane Primer)<br><br>
                        규격 or 포장 : 14kg Can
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
                    <td>0.3 이상</td>
                    <td rowspan="15" style="border-right: none;">KS F 3211 : 2015<br>(고무 아스팔트계)</td>
                </tr>
                <tr>
                    <td colspan="2">파단시의 신장률</td>
                    <td>%</td>
                    <td>600 이상</td>
                </tr>
                <tr>
                    <td colspan="2">항장적</td>
                    <td>N/mm</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td style="border-left: none;">인열 성능</td>
                    <td colspan="2">인열 강도</td>
                    <td>N/mm</td>
                    <td>2/9 이상</td>
                </tr>
                <tr>
                    <td rowspan="5" style="border-left: none;">온도 의존성</td>
                    <td rowspan="2">인장강도 비</td>
                    <td>(-20°C)</td>
                    <td>%</td>
                    <td>700 이상</td>
                </tr>
                <tr>
                    <td>(60°C)</td>
                    <td>%</td>
                    <td>5 이상</td>
                </tr>
                <tr>
                    <td rowspan="3">파단시<br>물림부<br>신장률</td>
                    <td>(-20°C)</td>
                    <td>%</td>
                    <td>70 이상</td>
                </tr>
                <tr>
                    <td>(20°C)</td>
                    <td>%</td>
                    <td>600 이상</td>
                </tr>
                <tr>
                    <td>(60°C)</td>
                    <td>%</td>
                    <td>600 이상</td>
                </tr>
                <tr>
                    <td colspan="3" style="border-left: none;">가열 신축 성상</td>
                    <td>%</td>
                    <td>-1 이상 1 이하</td>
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
                    <td rowspan="2">파단시의 신장률</td>
                    <td>가열처리</td>
                    <td>%</td>
                    <td>600 이상</td>
                </tr>
                <tr>
                    <td>알칼리 처리</td>
                    <td>%</td>
                    <td>600 이상</td>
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