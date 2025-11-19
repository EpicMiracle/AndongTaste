<?php
require_once '../common/header.php';
require_once '../common/db_connect.php';

// 1. 로그인 확인
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='/AndongTaste/member/login_form.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // 2. 현재 로그인한 사용자가 작성한 리뷰 목록을 가져오기
    $stmt = $pdo->prepare("
        SELECT 
            r.review_id, r.title, r.created_at,
            res.name AS restaurant_name
        FROM reviews r
        JOIN restaurants res ON r.restaurant_id = res.restaurant_id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $my_reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("데이터를 불러오는 중 오류가 발생했습니다: " . $e->getMessage());
}

?>
<link rel="stylesheet" href="/AndongTaste/css/main.css"> <!-- restaurant-list 스타일 재사용 -->

<div class="page-title">
    <h2>마이페이지: 내가 쓴 리뷰</h2>
</div>

<div class="restaurant-list-container">
    <?php if (count($my_reviews) > 0): ?>
        <ul class="restaurant-list">
            <?php foreach ($my_reviews as $review): ?>
                <li class="restaurant-item" style="justify-content: space-between;">
                    <div class="restaurant-name">
                        <a href="/AndongTaste/review/view.php?review_id=<?= $review['review_id'] ?>">
                            <?= htmlspecialchars($review['title']) ?>
                            <span style="font-size: 14px; color: #555;">(<?= htmlspecialchars($review['restaurant_name']) ?>)</span>
                        </a>
                    </div>
                    <div class="restaurant-address">
                        <?= date('Y-m-d', strtotime($review['created_at'])) ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="no-results">아직 작성한 리뷰가 없습니다. 첫 리뷰를 작성해보세요!</p>
    <?php endif; ?>
</div>

<?php require_once '../common/footer.php'; ?>
