<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/tail.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/tail.php');
    return;
}
?>

<footer class="section fp-auto-height">
    <div class="info">
        <div class="logo"></div>
        <div class="txt">
            <p><strong>본 사(아산공장)</strong> : 충남 아산시 둔포면 아산밸리북로 111-22 <span>(우) 31409</span></p>
            <p><strong>TEL</strong> : 041-532-1707</p>
            <p><strong>FAX</strong> : 041-532-1755</p>
            <p><strong>영업사무소</strong> : 서울시 서초구 방배로 20길 17 3층 <span>(우) 06664</span></p>
            <p><strong>TEL</strong> : 02-593-4390</p>
            <p><strong>FAX</strong> : 02-593-5477</p>
        </div>
    </div>
    <div class="category">
        <div class="txt">
            <strong>회사소개</strong>
            <a href="../../hanbon/sub0101.php"><p>회사개요</p></a>
            <a href="../../hanbon/sub0102.php"><p>연혁</p></a>
            <a href="../../hanbon/sub0103.php"><p>인증서</p></a>
            <a href="../../hanbon/sub0104.php"><p>찾아오시는 길</p></a>
        </div>
        <div class="txt">
            <strong>제품소개</strong>
            <a href="../../hanbon/sub0201.php"><p>시트방수재</p></a>
            <a href="../../hanbon/sub0202.php"><p>도막방수재</p></a>
            <a href="../../hanbon/sub0203.php"><p>부자재</p></a>
            <a href="../../hanbon/sub0204.php"><p>기타</p></a>
        </div>
        <div class="txt">
            <strong>공법소개</strong>
            <a href="../../hanbon/sub0301-01.php"><p>MAS & MAS-U 복합방수</p></a>
            <a href="../../hanbon/sub0302.php"><p>MAS 노출형 복합방수(보수용)</p></a>
            <a href="../../hanbon/sub0303.php"><p>MAS 우레탄 복합방수</p></a>
            <a href="../../hanbon/sub0304.php"><p>3PS 방수</p></a>
            <a href="../../hanbon/sub0305.php"><p>3PS 방수 · 방근</p></a>
            <a href="../../hanbon/sub0306.php"><p>TAM2L 자착식 시트방수</p></a>
            <a href="../../hanbon/sub0307.php"><p>PAPS 방근시스템</p></a>
            <a href="../../hanbon/sub0308.php"><p>하이텍 복합방수</p></a>
            <a href="../../hanbon/sub0309.php"><p>TAM2L 복합방수</p></a>
            <a href="../../hanbon/sub0310.php"><p>RAM 도막방수</p></a>
            <a href="../../hanbon/sub0311.php"><p>RAM 복합방수</p></a>
        </div>
        <!-- <div class="txt">
        <a href="../../hanbon/sub0401.php"><strong>주요실적</strong></a>
        </div> -->
        <div class="txt">
            <strong>자료실</strong>
            <a href="../../hanbon/bbs/board.php?bo_table=A_01"><p>시국세</p></a>
            <a href="../../hanbon/bbs/board.php?bo_table=A_02"><p>일위대가표</p></a>
            <a href="../../hanbon/bbs/board.php?bo_table=A_03"><p>인증서</p></a>
            <a href="../../hanbon/bbs/board.php?bo_table=A_04"><p>MSDS</p></a>
            <a href="../../hanbon/bbs/board.php?bo_table=A_05"><p>기술자료</p></a>
            <a href="../../hanbon/bbs/board.php?bo_table=A_07"><p>주요공사 적용실적</p></a>
            <a href="../../hanbon/bbs/board.php?bo_table=A_06"><p>기타</p></a>
        </div>
        <div class="txt">
            <strong>고객센터</strong>
            <a href="../../hanbon/bbs/board.php?bo_table=notice"><p>공지사항</p></a>
            <a href="../../hanbon/bbs/board.php?bo_table=qa"><p>온라인 문의</p></a>
        </div>
    </div>
    <div class="bottom">
        <p>Copyright ⓒ 한본인더스트리㈜ Co. Ltd. Rights reserved.</p>
        <!-- <div class="fs">
            <p>Family site</p>
        </div> -->
    </div>
</footer>

<?php
if(G5_DEVICE_BUTTON_DISPLAY && !G5_IS_MOBILE) { ?>
<?php
}

if ($config['cf_analytics']) {
    echo $config['cf_analytics'];
}
?>

<!-- } 하단 끝 -->

<script>
$(function() {
    // 폰트 리사이즈 쿠키있으면 실행
    font_resize("container", get_cookie("ck_font_resize_rmv_class"), get_cookie("ck_font_resize_add_class"));
});
</script>

<?php
include_once(G5_PATH."/tail.sub.php");