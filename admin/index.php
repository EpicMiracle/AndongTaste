<?php
require_once '../common/header.php'; // 헤더 파일 포함

// 관리자 권한 확인
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    echo "<script>alert('관리자만 접근할 수 있습니다.'); location.href='/AndongTaste/index.php';</script>";
    exit();
}
?>

<div class="page-title">
    <h2>관리자 대시보드</h2>
</div>

<div class="admin-menu">
    <ul>
        <li><a href="manage_restaurants.php">음식점 관리</a></li>
        <li><a href="manage_users.php">회원 관리</a></li>
        <li><a href="manage_reviews.php">리뷰 관리</a></li>
    </ul>
</div>

<style>
/* 간단한 관리자 메뉴 스타일 */
.admin-menu ul {
    list-style: none;
    padding: 0;
    display: flex;
    gap: 20px;
}
.admin-menu li a {
    display: block;
    padding: 20px 30px;
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 18px;
    font-weight: 500;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    transition: all 0.3s;
}
.admin-menu li a:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    color: #ff6b6b;
}
</style>


<?php require_once '../common/footer.php'; ?>
