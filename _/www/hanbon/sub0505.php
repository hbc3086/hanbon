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

<div class="wrap sub0505" id="sub05">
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
                <a class="slct" href="sub0505.php">MSDS</a>
                <div>│</div>
                <a href="sub0506.php">기술자료</a>
                <div>│</div>
                <a href="sub0507.php">기타</a>
            </div>
        </div>
    </div>
    <div class="section1 msds">
        <h1>MSDS</h1>
        <div class="dls">
            <div class="dl_box">
                <h3>PROTEX 자착식 방수시트</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
            <div class="dl_box">
                <h3>에코플렉스 신너(우레탄 희석제)</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
            <div class="dl_box">
                <h3>에코플렉스 우레탄 중도 A 주체/벽체용</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
            <div class="dl_box">
                <h3>에코플렉스 우레탄 중도 B 경화제/벽체용</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
            <div class="dl_box">
                <h3>에코플렉스 하도(우레탄 프라이머)</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
            <div class="dl_box">
                <h3>아스팔트 프라이머(동남유화)</h3>
                <div class="dl_info">
                    <p>2022-10-05&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;<span>465</span></p>
                    <button>다운로드</button>
                </div>
            </div>
        </div>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>