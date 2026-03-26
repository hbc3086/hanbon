<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/head.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    define('G5_IS_COMMUNITY_PAGE', true);
    include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
    return;
}
include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');


if($bo_table=="notice") {
    $dtitle = "공지사항";
}else($bo_table=="qa") {
    $dtitle = "문의사항";
}

?>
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

<?php if($bo_table=="notice"||$bo_table=="qa"){?>  
<div class="wrap sub0601" id="sub06">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top"> 
		<div class="title">
            <h3>CUSTOMER SUPPORT</h3>
            <h1>고객지원</h1>
        </div>
		<div class="menu">
            <div class="t_nav">
                <a <? if($bo_table=="notice"){?>class="slct"<?}?> href="sub0601.php">공지사항</a>
                <a <? if($bo_table=="qa"){?>class="slct"<?}?> href="sub0602.php">온라인 문의</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <h1>공지사항</h1>

<?php} else {?>
<div class="wrap sub0501" id="sub05">
    <?php include_once(G5_PATH.'/head.php'); ?>
    <div class="top">
	    <div class="title">
            <h3>RECORD</h3>
            <h1>자료실</h1>
        </div>			
		<div class="menu">
            <div class="t_nav">
                <a class="slct" href="sub0501.php">시국세</a>
                <div>│</div>
                <a href="sub0502.php">일위대가표</a>
                <div>│</div>
                <a href="sub0504.php">인증서</a>
                <div>│</div>
                <a href="sub0505.php">MSDS</a>
                <div>│</div>
                <a href="sub0506.php">기술자료</a>
                <div>│</div>
                <a href="sub0507.php">기타</a>
            </div>
        </div>
    </div>
    <div class="section1">
        <h1>시국세</h1>
		    <?php } ?>