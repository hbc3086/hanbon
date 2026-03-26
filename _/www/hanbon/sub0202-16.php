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
        <img src="images/MEGA.png">
        <div class="txt">
            <h1>MEGA SEAL(교면방수용)</h1>
            <div class="content1">
                <h3>개요</h3>
                <p>고가도로, 교량상판에 적용 (KS F 4932 규격 제품)<br><br>
                    아스팔트에 내열성이 좋은 PIB(Poly-isobutylene)고무, 가소제 및 무기질 필러류 등을 첨가 혼합한 열가소성 고무아스팔트 도막재<br><br>
                    포장 : 20Kg Box
                </p>
            </div>
            <div class="content2">
                <div class="left">
                    <h3>특성</h3>
                    <p>급경화성 도막재로 시공이 빠르고 간편하며, 콘크리트 바탕면과의 접착성이 매우 우수함<br><br>
                        PIB 합성 고무의 첨가로 내열성·신축성이 우수하며 저온 유연성 및 내산성·내알칼리성이 뛰어남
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
                    <th width="348px" colspan="3">시험항목</th>
                    <th width="118px">단위</th>
                    <th width="600px">품질기준</th>
                    <th width="168px">비고</th>
                </tr>
            </thead>
            <tbody height="600px">
                <tr>
                    <td rowspan="21" style="border-left: none;">MEGA SEAL<br>도막 방수재</td>
                    <td colspan="3">작업성</td>
                    <td>-</td>
                    <td>작업에 지장이 없을 것</td>
                    <td rowspan="21" style="border-right: none;">KS F 4932 : 2017</td>
                </tr>
                <tr>
                    <td colspan="3">불휘발분</td>
                    <td>%</td>
                    <td>표시값 ±3이내</td>
                </tr>
                <tr>
                    <td colspan="3">지촉건조시간</td>
                    <td>h</td>
                    <td>3 이내</td>
                </tr>
                <tr>
                    <td rowspan="6">인장<br>성능</td>
                    <td rowspan="3">인장강도</td>
                    <td>무처리</td>
                    <td>N/m㎡</td>
                    <td>1.5 이상</td>
                </tr>
                <tr>
                    <td>알카리처리</td>
                    <td>N/m㎡</td>
                    <td>무처리 80% 이상</td>
                </tr>
                <tr>
                    <td>가열처리</td>
                    <td>N/m㎡</td>
                    <td>무처리 80% 이상</td>
                </tr>
                <tr>
                    <td rowspan="3">신장률</td>
                    <td>무처리</td>
                    <td>%</td>
                    <td>100 이상</td>
                </tr>
                <tr>
                    <td>알카리처리</td>
                    <td>%</td>
                    <td>무처리 80% 이상</td>
                </tr>
                <tr>
                    <td>가열처리</td>
                    <td>%</td>
                    <td>무처리 80% 이상</td>
                </tr>
                <tr>
                    <td rowspan="4">전단<br>접착<br>성능</td>
                    <td rowspan="2">전단접착 강도</td>
                    <td>-20°C</td>
                    <td>N/m㎡</td>
                    <td>0.80 이상</td>
                </tr>
                <tr>
                    <td>20°C</td>
                    <td>N/m㎡</td>
                    <td>0.15 이상</td>
                </tr>
                <tr>
                    <td rowspan="2">전단접착 변혈률</td>
                    <td>-20°C</td>
                    <td>%</td>
                    <td>0.5 이상</td>
                </tr>
                <tr>
                    <td>20°C</td>
                    <td>%</td>
                    <td>1.0 이상</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="2">인장 접착 강도</td>
                    <td>-20°C</td>
                    <td>N/m㎡</td>
                    <td>1.2 이상</td>
                </tr>
                <tr>
                    <td>20°C</td>
                    <td>N/m㎡</td>
                    <td>0.6 이상</td>
                </tr>
                <tr>
                    <td colspan="3">내투수성</td>
                    <td>-</td>
                    <td>이상없을것</td>
                </tr>
                <tr>
                    <td colspan="3">염화이온침투저항성</td>
                    <td>coulombs</td>
                    <td>100 이하</td>
                </tr>
                <tr>
                    <td colspan="3">내움푹패임</td>
                    <td>-</td>
                    <td>구멍이 생기지 않을것</td>
                </tr>
                <tr>
                    <td colspan="2">내열치수안정성</td>
                    <td>150°C, 30분</td>
                    <td>%</td>
                    <td>±2.0 이내</td>
                </tr>
                <tr>
                    <td colspan="3">내피로성</td>
                    <td>-</td>
                    <td>잔금, 찢김, 파단이 생기지 않을것</td>
                </tr>
                <tr>
                    <td colspan="2">내균열성</td>
                    <td>-20°C</td>
                    <td>-</td>
                    <td>잔금, 찢김, 파단이 생기지 않을것</td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>