<?php
require_once '../common/header.php';
require_once '../common/db_connect.php';

// 1. 레스토랑 ID 가져오기 및 유효성 검사
$restaurant_id = $_GET['restaurant_id'] ?? null;
if (!$restaurant_id || !filter_var($restaurant_id, FILTER_VALIDATE_INT)) {
    die("잘못된 접근입니다.");
}

try {
    // 2. 음식점 정보 및 평균 평점 가져오기
    $stmt = $pdo->prepare("
        SELECT 
            r.name, r.address, 
            AVG(rev.rating) AS avg_rating, 
            COUNT(rev.review_id) AS review_count
        FROM restaurants r
        LEFT JOIN reviews rev ON r.restaurant_id = rev.restaurant_id
        WHERE r.restaurant_id = ?
        GROUP BY r.restaurant_id
    ");
    $stmt->execute([$restaurant_id]);
    $restaurant = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$restaurant) {
        die("존재하지 않는 음식점입니다.");
    }

    // 3. 해당 음식점의 모든 리뷰 목록 가져오기
    $review_stmt = $pdo->prepare("
        SELECT 
            r.review_id, r.title, r.rating, r.created_at,
            u.nickname
        FROM reviews r
        JOIN users u ON r.user_id = u.user_id
        WHERE r.restaurant_id = ?
        ORDER BY r.created_at DESC
    ");
    $review_stmt->execute([$restaurant_id]);
    $reviews = $review_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("데이터를 불러오는 중 오류가 발생했습니다: " . $e->getMessage());
}
?>
<link rel="stylesheet" href="/AndongTaste/css/review.css">
<link rel="stylesheet" href="/AndongTaste/css/main.css"> <!-- 리스트 스타일 재사용 -->

<div class="restaurant-info-header" style="background-color: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
    <h2 style="margin-top:0;"><?= htmlspecialchars($restaurant['name']) ?></h2>
    <p><?= htmlspecialchars($restaurant['address']) ?></p>
    <div class="review-rating">
        <strong>평균 평점:</strong> 
        <?php if ($restaurant['review_count'] > 0): ?>
            <?php for ($i = 0; $i < 5; $i++): ?>
                <span class="star <?= $i < round($restaurant['avg_rating']) ? 'filled' : '' ?>">★</span>
            <?php endfor; ?>
            (<?= number_format($restaurant['avg_rating'], 1) ?> / 5.0) - 총 <?= $restaurant['review_count'] ?>개의 리뷰
        <?php else: ?>
            <span>평점 없음</span>
        <?php endif; ?>
    </div>
</div>

<div class="restaurant-list-container">
    <h3>리뷰 목록</h3>
    <?php if (count($reviews) > 0): ?>
        <ul class="restaurant-list">
            <?php foreach ($reviews as $review): ?>
                <li class="restaurant-item" style="display:flex; justify-content: space-between; align-items: center;">
                    <div>
                        <a href="view.php?review_id=<?= $review['review_id'] ?>" style="font-size: 18px; font-weight: 500;">
                            <?= htmlspecialchars($review['title']) ?>
                        </a>
                        <div style="font-size: 14px; color: #888; margin-top: 5px;">
                            <span>작성자: <?= htmlspecialchars($review['nickname']) ?></span> |
                            <span>작성일: <?= date('Y-m-d', strtotime($review['created_at'])) ?></span>
                        </div>
                    </div>
                    <div class="review-rating">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <span class="star <?= $i < $review['rating'] ? 'filled' : '' ?>" style="font-size: 1.2rem;">★</span>
                        <?php endfor; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="no-results">아직 작성된 리뷰가 없습니다. <a href="form.php">첫 리뷰를 작성해보세요!</a></p>
    <?php endif; ?>
</div>

<?php require_once '../common/footer.php'; ?>
