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
        <img src="images/TAM2L.png">
        <div class="txt">
            <h1>탐투엘 (TAM2L) 자·점착식형 방수시트</h1>
            <div class="content1">
                <h3>개요</h3>
                <p>인장·인열강도가 뛰어난 합성고분자계 시트방수층을 상부 표면으로 하고, 그 하부면에 <br>점착력이 뛰어난 연성의 개질아스팔트 콤파운드 방수층을 일정한 두께로 피복시킨<br>겹층구조의 자·점착식 방수시트</p>
                <b>규격</b>
                <p>두께 1.5mm X 폭 1M X 길이 15M / Roll (15㎡)</p>
                <p>두께 2.0mm X 폭 1M X 길이 10M / Roll (10㎡)</p>
                <p>두께 3.0mm X 폭 1M X 길이 10M / Roll (10㎡)</p>
            </div>
            <div class="content2">
                <div class="left">
                    <h3>특성</h3>
                    <p>도막 및 시트 복합방수 공정을 일체화시킨 겹층구조의 복합시트 방수<br>바탕면에 직접 부착시키는 간편한 시공으로 도막 및 시트 복합방수 기능<br>개질아스팔트 콤파운드의 뛰어난 점착력으로 콘크리트, 석재, 철재, 목재의 바탕면에도 <br>완전하게 부착<br>
                    보강용 MASTIC으로 자·점착식 방수시트 연결이음부와 방수하자 취약부위를 보강함으로써 <br>완전한 수밀성 확보
                    </p>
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
                    <th width="348px" colspan="4">시험항목</th>
                    <th width="118px">단&nbsp;&nbsp;&nbsp;위</th>
                    <th width="600px">품질기준</th>
                    <th width="168px">비&nbsp;&nbsp;&nbsp;고</th>
                </tr>
            </thead>
            <tbody height="600px">
                <tr>
                    <td rowspan="20" style="border-left: none;">TAM2L<br>자착식<br>방수시트</td>
                    <td rowspan="4">인장<br/>성능</td>
                    <td colspan="2" rowspan="2">인장강도</td>
                    <td>길이방향</td>
                    <td rowspan="2">N/mm</td>
                    <td rowspan="2">3.0 이상</td>
                    <td rowspan="20" style="border-right: none;">KS F 4934 : 2008<br/>(자착식형 고무화<br>아스팔트 방수시트</td>
                </tr>
                <tr>
                    <td>나비방향</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="2">신장율</td>
                    <td>길이방향</td>
                    <td rowspan="2">%</td>
                    <td rowspan="2">200 이상<br>(400 이상)</td>
                </tr>
                <tr>
                    <td>나비방향</td>
                </tr>
                <tr>
                    <td colspan="3" rowspan="2">인열성능</td>
                    <td>길이방향</td>
                    <td rowspan="2">N</td>
                    <td rowspan="2">25 이상</td>
                </tr>
                <tr>
                    <td>나비방향</td>
                </tr>
                <tr>
                    <td rowspan="8">온도<br>의존<br>성능</td>
                    <td rowspan="4">시험온도<br>60°C</td>
                    <td rowspan="2">인장강도</td>
                    <td>길이방향</td>
                    <td rowspan="2">N/mm</td>
                    <td rowspan="2">2.0 이상</td>
                </tr>
                <tr>
                    <td>나비방향</td>
                </tr>
                <tr>
                    <td rowspan="2">파단시 물림부<br>사이의 신장율</td>
                    <td>길이방향</td>
                    <td rowspan="2">%</td>
                    <td rowspan="2">150 이상</td>
                </tr>
                <tr>
                    <td>나비방향</td>
                </tr>
                <tr>
                    <td rowspan="4">시험온도<br>-20°C</td>
                    <td rowspan="2">인장강도</td>
                    <td>길이방향</td>
                    <td rowspan="2">N/mm</td>
                    <td rowspan="2">5.0 이상</td>
                </tr>
                <tr>
                    <td>나비방향</td>
                </tr>
                <tr>
                    <td rowspan="2">파단시 물림부<br>사이의 신장율</td>
                    <td>길이방향</td>
                    <td rowspan="2">%</td>
                    <td rowspan="2">50 이상</td>
                </tr>
                <tr>
                    <td>나비방향</td>
                </tr>
                <tr>
                    <td colspan="4">골곡저항 성능</td>
                    <td>-</td>
                    <td>-20°C에서 보호필름 또는 시트에<br>잔금, 박리현상이 생기지 않을 것</td>
                </tr>
                <tr>
                    <td colspan="3" rowspan="2">접합안정 성능</td>
                    <td>내정수압 성능</td>
                    <td>-</td>
                    <td>투수되지 않을 것</td>
                </tr>
                <tr>
                    <td>벗김저항 성능</td>
                    <td>N/mm</td>
                    <td>1.5 이상</td>
                </tr>
                <tr>
                    <td colspan="4">부착성능(Peel-Out)</td>
                    <td>N/mm</td>
                    <td>1.5 이상<br>(1.8 이상)</td>
                </tr>
                <tr>
                    <td colspan="4">내움푹패인 성능</td>
                    <td>-</td>
                    <td>48시간 정지 후 투수되지 않을 것</td>
                </tr>
                <tr>
                    <td colspan="4">내피로 성능</td>
                    <td>-</td>
                    <td>20°C, -20°C에서 잔금 및 파단이 없으며<br>바탕면과 분리되지 않을 것</td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>