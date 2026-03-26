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

<div class="wrap sub0507" id="sub05">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
        <div class="title">
            <h3>RECORD</h3>
            <h1>자료실</h1>
        </div>
        <div class="menu">
            <div class="t_nav">
                <a href="sub0501.php">시국세</a>
                <div>│</div>
                <a href="sub0502.php">일위대가표</a>
                <div>│</div>
                <!-- <a href="sub0503.php">승인서류</a>
                <div>│</div> -->
                <a href="sub0504.php">인증서</a>
                <div>│</div>
                <a href="sub0505.php">MSDS</a>
                <div>│</div>
                <a href="sub0506.php">기술자료</a>
                <div>│</div>
                <a class="slct" href="sub0507.php">기타</a>
            </div>
        </div>
    </div>
    <div class="section1 msds">
        <h1>기타</h1>
        <div class="dls">
            <div class="dl_box">
                <h3>(주)한본인더스트리_사업자등록증, 통장사본</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
            <div class="dl_box">
                <h3>설계일위대가 스캔본_23.12</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
            <div class="dl_box">
                <h3>(주)한본인더스트리 시국세완납증명서_23. 12.31</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
            <div class="dl_box">
                <h3>(주)프라이머 명신케미칼 시국세완납증명서 _23.12.01</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
            <div class="dl_box">
                <h3>(주)프라이머 동남유화 시국세완납증명서_2 3.11.30</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
            <div class="dl_box">
                <h3>프라이머(동남유화, 명신케미칼) 자재공급 승인원</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>