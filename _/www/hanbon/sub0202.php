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

<div class="wrap sub0202" id="sub02">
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
        <h1>도막방수재</h1>
        <div class="s_nav">
            <p class="slct" id="button1">수평부(바닥용)</p>
            <p id="button2">수직부(벽체용)</p>
            <p id="button3">보수 · 보강용</p>
        </div>
        <!-- <div class="menu-list">
            <ul>
                <li class="slct" id="button1"><p>수평부(바닥용)</p></li>
                <li id="button2"><p>수직부(벽체용)</p></li>
                <li id="button3"><p>보수 · 보강용</p></li>
            </ul>
        </div> -->
        <div class="items i1">
            <div class="i_box"><a href="sub0202-1.php"><p>아스팔트 매스틱<br/>#2000(BAG)</p></a></div>
            <div class="i_box"><a href="sub0202-2.php"><p>퍼마씰<br/>#2000(BAG)</p></a></div>
            <div class="i_box"><a href="sub0202-3.php"><p>아스팔트 매스틱<br/>#2000(PAIL)</p></a></div>
            <div class="i_box"><a href="sub0202-4.php"><p>하이텍 프라이머 일체형<br/>도막방수재(CAN)</p></a></div>
            <div class="i_box"><a href="sub0202-5.php"><p>우레탄 PU-2000 주제(CAN)</p></a></div>
            <div class="i_box"><a href="sub0202-6.php"><p>우레탄 PU-2000 경화제(CAN)</p></a></div>
        </div>
        <div class="items i2" style="display:none;">
            <div class="i_box"><a href="sub0202-7.php"><p>아스팔트 매스틱<br/>#3000(BAG)</p></a></div>
            <div class="i_box"><a href="sub0202-8.php"><p>퍼마씰<br/>#3000(BAG)</p></a></div>
            <div class="i_box"><a href="sub0202-9.php"><p>하이텍 프라이머 일체형<br/>도막방수재(CAN)</p></a></div>
            <div class="i_box"><a href="sub0202-10.php"><p>우레탄 PU-3000 주제(PAIL)</p></a></div>
            <div class="i_box"><a href="sub0202-11.php"><p>우레탄 PU-3000 경화제(CAN)</p></a></div>
        </div>
        <div class="items i3" style="display:none;">
            <div class="i_box"><a href="sub0202-12.php"><p>아스팔트 매스틱<br/>#5000(PAIL)</p></a></div>
            <div class="i_box"><a href="sub0202-13.php"><p>퍼마씰 그린(PAIL)</p></a></div>
            <div class="i_box"><a href="sub0202-14.php"><p>우레탄 PU-3000 주제(PAIL)</p></a></div>
            <div class="i_box"><a href="sub0202-15.php"><p>우레탄 PU-3000 경화제(CAN)</p></a></div>
            <div class="i_box"><a href="sub0202-16.php"><p>메가씰(BOX)</p></a></div>
        </div>
        <p>※ 용기, 포장의 규격은 사전  예고없이 바뀔수 있습니다.</p>
    </div>
    <?php include_once(G5_PATH.'/tail.php'); ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const button1 = document.getElementById('button1');
        const button2 = document.getElementById('button2');
        const button3 = document.getElementById('button3');
        const i1 = document.querySelector('.i1');
        const i2 = document.querySelector('.i2');
        const i3 = document.querySelector('.i3');

        button1.addEventListener('click', function () {
            i1.style.display = 'flex';
            i2.style.display = 'none';
            i3.style.display = 'none';
            button1.classList.add('slct');
            button2.classList.remove('slct');
            button3.classList.remove('slct');
        });

        button2.addEventListener('click', function () {
            i1.style.display = 'none';
            i2.style.display = 'flex';
            i3.style.display = 'none';
            button1.classList.remove('slct');
            button2.classList.add('slct');
            button3.classList.remove('slct');
        });

        button3.addEventListener('click', function () {
            i1.style.display = 'none';
            i2.style.display = 'none';
            i3.style.display = 'flex';
            button1.classList.remove('slct');
            button2.classList.remove('slct');
            button3.classList.add('slct');
        });
    });
</script>