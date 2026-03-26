<?php
    $mainMenu = json_decode('
        [
            {"title": "회사소개", "href": "'.G5_URL.'/sub0101.php"},
            {"title": "제품소개", "href": "'.G5_URL.'/sub0201.php"},
            {"title": "공법소개", "href": "'.G5_URL.'/sub0301-01.php"},
            {"title": "주요실적", "href": "'.G5_URL.'/sub0401.php"},
            {"title": "자료실", "href": "'.G5_URL.'/sub0501.php"},
            {"title": "고객지원", "href": "'.G5_URL.'/sub0601.php"}
        ]
    ');
    $subMenu = json_decode('
        [
            [
                {"title": "회사개요", "href": "'.G5_URL.'/sub0101.php"},
                {"title": "연혁", "href": "'.G5_URL.'/sub0102.php"},
                {"title": "인증서", "href": "'.G5_URL.'/sub0103.php"},
                {"title": "찾아오시는 길", "href": "'.G5_URL.'/sub0104.php"}
            ],
            [
                {"title": "시트방수재", "href": "'.G5_URL.'/sub0201.php"},
                {"title": "도막방수재", "href": "'.G5_URL.'/sub0202.php"},
                {"title": "부자재", "href": "'.G5_URL.'/sub0203.php"},
                {"title": "기타", "href": "'.G5_URL.'/sub0204.php"}
            ],
            [
                {"title": "MAS & MAS-U 복합방수", "href": "'.G5_URL.'/sub0301-01.php"},
                {"title": "MAS 노출형 복합방수(보수용)", "href": "'.G5_URL.'/sub0302.php"},
                {"title": "MAS 우레탄 복합방수", "href": "'.G5_URL.'/sub0303.php},
                {"title": "3PS 방수", "href": "'.G5_URL.'/sub0304.php"},
                {"title": "3PS 방수 · 방근", "href": "'.G5_URL.'/sub0305.php"},
                {"title": "TAM2L 자착식 시트방수", "href": "'.G5_URL.'/sub0306.php"},
                {"title": "PAPS 방근시스템", "href": "'.G5_URL.'/sub0307.php"},
                {"title": "하이텍 복합방수", "href": "'.G5_URL.'/sub0308.php"},
                {"title": "TAM2L 복합방수", "href": "'.G5_URL.'/sub0309.php"},
                {"title": "RAM 도막방수", "href": "'.G5_URL.'/sub0310.php"},
                {"title": "RAM 복합방수", "href": "'.G5_URL.'/sub0311.php"},
            ],
            [
                {"title": "주요실적", "href": "'.G5_URL.'/sub0401.php"}
            ],
            [
                {"title": "시국세", "href": "'.G5_URL.'/sub0501.php"},
                {"title": "일위대가표", "href": "'.G5_URL.'/sub0502.php"},
                {"title": "승인서류", "href": "'.G5_URL.'/sub0503.php"},
                {"title": "인증서", "href": "'.G5_URL.'/sub0504.php"},
                {"title": "MSDS", "href": "'.G5_URL.'/sub0505.php"},
                {"title": "기술자료", "href": "'.G5_URL.'/sub0506.php"},
                {"title": "기타", "href": "'.G5_URL.'/sub0507.php"},
            ],
            [
                {"title": "공지사항", "href": "'.G5_URL.'/sub0601.php"},
                {"title": "온라인 문의", "href": "'.G5_URL.'/sub0602.php"}
            ]
        ]
    ');
?>