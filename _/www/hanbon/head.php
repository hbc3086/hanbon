<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

run_event('pre_head');

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/head.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/head.php');
    return;
}

include_once(G5_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');
include_once(G5_PATH.'/menu.json.php');
?>

<header id="m-hd" class="sub-hd">
    <div class="hd-container">
        <h1 id="m-logo"><a href="<?php echo G5_URL; ?>/index.php"><img src="../../hanbon/images/logo3.png" alt="" class="m-logo"></a></h1>

        <div id="m-nav">
            <ul id="m-gnb">
            <!-- <?php
                foreach ($mainMenu as $k => $v) { 
                echo "<li>";
                    // target 새 창
                    echo "<a href=\"{$v->href}\" target=\"{$v->target}\">{$v->title}</a>";
                        echo "<ul class=\"lnb\">";
                        foreach ($subMenu[$k] as $k2 => $v2) {
                        echo "<li><a href=\"{$v2->href}\" target=\"{$v2->target}\">";

                        echo "<p>".$v2->title."</p>";
                        echo "</a>";

                        echo "</li>";
                        }
                        echo "</ul>";
                echo "</li>";
                }
                ?> -->
                <li>
                    <a href="../../hanbon/sub0101.php">회사소개</a>
                    <ul class="lnb">
                        <li><a href="../../hanbon/sub0101.php">회사개요</a></li>
                        <li><a href="../../hanbon/sub0102.php">연혁</a></li>
                        <li><a href="../../hanbon/sub0103.php">인증서</a></li>
                        <li><a href="../../hanbon/sub0104.php">찾아오시는 길</a></li>
                    </ul>
                </li>
                <li>
                    <a href="../../hanbon/sub0201.php">제품소개</a>
                    <ul class="lnb">
                        <li><a href="../../hanbon/sub0201.php">시트 방수재</a></li>
                        <li><a href="../../hanbon/sub0202.php">도막 방수재</a></li>
                        <li><a href="../../hanbon/sub0203.php">부자재</a></li>
                        <li><a href="../../hanbon/sub0204.php">기타</a></li>
                    </ul>
                </li>
                <li>
                    <a href="../../hanbon/sub0301-01.php">공법소개</a>
                    <div class="pm">
                        <ul class="lnb left">
                            <li><a href="../../hanbon/sub0301-01.php">건축</a>
                            <ul class="sub left">
                                <li><a href="../../hanbon/sub0301-01.php">MAS & MAS-U 복합방수</a></li>
                                <li><a href="../../hanbon/sub0302.php">MAS 노출형 복합방수(보수용)</a></li>
                                <li><a href="../../hanbon/sub0303.php">MAS 우레탄 복합방수</a></li>
                                <li><a href="../../hanbon/sub0304.php">3PS 방수</a></li>
                                <li><a href="../../hanbon/sub0305.php">3PS 방수 · 방근</a></li>
                                <li><a href="../../hanbon/sub0306.php">TAM2L 자착식 시트방수</a></li>
                                <li><a href="../../hanbon/sub0307.php">PAPS 방근시스템</a></li>
                                <li><a href="../../hanbon/sub0308.php">하이텍 복합방수</a></li>
                            </ul>
                            </li>
                        </ul>
                        <ul class="lnb right">
                            <li><a href="../../hanbon/sub0309.php">토목</a>
                            <ul class="sub right">
                                <li><a href="../../hanbon/sub0309.php">TAM2L 복합방수</a></li>
                                <li><a href="../../hanbon/sub0310.php">RAM 도막방수</a></li>
                                <li><a href="../../hanbon/sub0311.php">RAM 복합방수</a></li>
                                <li><a href="">&nbsp;</a></li>
                                <li><a href="">&nbsp;</a></li>
                                <li><a href="">&nbsp;</a></li>
                                <li><a href="">&nbsp;</a></li>
                                <li><a href="">&nbsp;</a></li>
                            </ul>
                            </li>
                        </ul>
                    </div>
                </li>
                <!-- <li>
                    <a href="../../hanbon/sub0401.php">주요실적</a>
                </li> -->
                <li>
                    <a href="../../hanbon/bbs/board.php?bo_table=A_01">자료실</a>
                    <ul class="lnb">
                        <li><a href="../../hanbon/bbs/board.php?bo_table=A_01">시국세</a></li>
                        <li><a href="../../hanbon/bbs/board.php?bo_table=A_02">일위대가표</a></li>
                        <li><a href="../../hanbon/bbs/board.php?bo_table=A_03">인증서</a></li>
                        <li><a href="../../hanbon/bbs/board.php?bo_table=A_04">MSDS</a></li>
                        <li><a href="../../hanbon/bbs/board.php?bo_table=A_05">기술자료</a></li>
                        <li><a href="../../hanbon/bbs/board.php?bo_table=A_07">주요공사 적용실적</a></li>
                        <li><a href="../../hanbon/bbs/board.php?bo_table=A_06">기타</a></li>
                    </ul>
                </li>
                <li>
                    <a href="../../hanbon/bbs/board.php?bo_table=notice">고객지원</a>
                    <ul class="lnb">
                        <li><a href="../../hanbon/bbs/board.php?bo_table=notice">공지사항</a></li>
                        <li><a href="../../hanbon/bbs/board.php?bo_table=qa">온라인 문의</a></li>
                    </ul>
                </li>
            </ul>

            <div class="etc-nav">
                <li><a href="" class="active">KR</a></li>
                <li><a href="">EN</a></li>
            </div>
        </div>

        <div id="mobile-btn" onclick="toggleMenu()">
            <div id="mobile-btn-open" class="mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>

    <div id="all-menu" class="all-menu">
        <div id="mobile-btn" onclick="toggleMenu()">
            <div id="mobile-menu-close" class="mobile-menu-close">
                <span></span>
                <span></span>
            </div>
        </div>

        <div id="menu-box">

            <div id="all-nav">
                <ul id="mobile-lang-nav">
                    <li><a href="">KOREA</a></li>
                    <li><a href="">ENGLISH</a></li>
                </ul>

                <ul id="all-gnb">
                <!-- <?php
                foreach ($mainMenu as $k => $v) {
                echo "<li>";
                    // 링크 접근, 타이틀 접근
                    echo "<a href=\"#\" target=\"{$v->target}\">{$v->title}</a>";
                        echo "<ul class=\"lnb\">";
                        foreach ($subMenu[$k] as $k2 => $v2) {
                        echo "<li><a href=\"{$v2->href}\" target=\"{$v2->target}\">";
                        if($v2->img) {
                            echo "<img src='{$v2->img}'>";
                        }
                        echo "<p>".$v2->title."</p>";
                        echo "</a>";
                            echo "<ul class=\"lnb-depth\">";
                                foreach ($subDepthMenu[$k][$k2] as $k3 => $v3) {
                                echo "<li><a href=\"{$v3->href}\" target=\"{$v3->target}\">{$v3->title}</a></li>";
                                }
                            echo "</ul>";
                        echo "</li>";
                        }
                        echo "</ul>";
                echo "</li>";
                }
                ?> -->
                    <li>
                        <a href="../../hanbon/sub0101.php">회사소개</a>
                        <ul class="lnb">
                            <li><a href="../../hanbon/sub0101.php">회사개요</a></li>
                            <li><a href="../../hanbon/sub0102.php">연혁</a></li>
                            <li><a href="../../hanbon/sub0103.php">인증서</a></li>
                            <li><a href="../../hanbon/sub0104.php">찾아오시는 길</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="../../hanbon/sub0201.php">제품소개</a>
                        <ul class="lnb">
                            <li><a href="../../hanbon/sub0201.php">시트 방수재</a></li>
                            <li><a href="../../hanbon/sub0202.php">도막 방수재</a></li>
                            <li><a href="../../hanbon/sub0203.php">부자재</a></li>
                            <li><a href="../../hanbon/sub0204.php">기타</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="../../hanbon/sub0301-01.php">공법소개</a>
                        <ul class="lnb">
                            <li><a href="../../hanbon/sub0301-01.php">MAS & MAS-U 복합방수</a></li>
                            <li><a href="../../hanbon/sub0302.php">MAS 노출형 복합방수(보수용)</a></li>
                            <li><a href="../../hanbon/sub0303.php">MAS 우레탄 복합방수</a></li>
                            <li><a href="../../hanbon/sub0304.php">3PS 방수</a></li>
                            <li><a href="../../hanbon/sub0305.php">3PS 방수 · 방근</a></li>
                            <li><a href="../../hanbon/sub0306.php">TAM2L 자착식 시트방수</a></li>
                            <li><a href="../../hanbon/sub0307.php">PAPS 방근시스템</a></li>
                            <li><a href="../../hanbon/sub0308.php">하이텍 복합방수</a></li>
                            <li><a href="../../hanbon/sub0309.php">TAM2L 복합방수</a></li>
                            <li><a href="../../hanbon/sub0310.php">RAM 도막방수</a></li>
                            <li><a href="../../hanbon/sub0311.php">RAM 복합방수</a></li>
                        </ul>
                    </li>
                    <!-- <li>
                        <a href="../../hanbon/sub0401.php">주요실적</a>
                    </li> -->
                    <li>
                        <a href="../../hanbon/bbs/board.php?bo_table=A_01">자료실</a>
                        <ul class="lnb">
                            <li><a href="../../hanbon/bbs/board.php?bo_table=A_01">시국세</a></li>
                            <li><a href="../../hanbon/bbs/board.php?bo_table=A_02">일위대가표</a></li>
                            <li><a href="../../hanbon/bbs/board.php?bo_table=A_03">인증서</a></li>
                            <li><a href="../../hanbon/bbs/board.php?bo_table=A_04">MSDS</a></li>
                            <li><a href="../../hanbon/bbs/board.php?bo_table=A_05">기술자료</a></li>
                            <li><a href="../../hanbon/bbs/board.php?bo_table=A_07">주요공사 적용실적</a></li>
                            <li><a href="../../hanbon/bbs/board.php?bo_table=A_06">기타</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="../../hanbon/sub0601.php">고객지원</a>
                        <ul class="lnb">
                            <li><a href="../../hanbon/sub0601.php">공지사항</a></li>
                            <li><a href="../../hanbon/sub0602.php">온라인 문의</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>





<script>
    // $(function() {
    //     var $header = $('header');
    //     var $page = $('.page-start');
    //     var $window = $(window);
    //     var pageOffsetTop = $page.offset().top;

    //     $window.resize(function() {
    //         pageOffsetTop = $page.offset().top;
    //     });
    //     $window.on('scroll', function() {
    //         var scrolled = $window.scrollTop() >= pageOffsetTop;
    //         $header.toggleClass('down', scrolled);

    //         var pageOffsetTop2 = $('.page-start2').offset().top;
    //         if ($window.scrollTop() >= pageOffsetTop2) {
    //             $header.removeClass('down');
    //         }
    //         var pageOffsetTop3 = $('.page-start3').offset().top;
    //         if ($window.scrollTop() >= pageOffsetTop3) {
    //             $header.addClass('down');
    //         }
    //     });
    // });
    const langNav = document.getElementById('lang-nav');

// 클릭 이벤트 리스너 추가
langNav.addEventListener('click', function () {
    // #lang-nav의 클래스 토글
    langNav.classList.toggle('clicked');
});
function toggleMenu() {
    var menu = document.querySelector('.all-menu');
    menu.classList.toggle('open');
  }


</script>
