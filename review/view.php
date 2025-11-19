<?php
require_once '../common/header.php';
require_once '../common/db_connect.php';

// 1. 리뷰 ID 가져오기 및 유효성 검사
$review_id = $_GET['review_id'] ?? null;
if (!$review_id || !filter_var($review_id, FILTER_VALIDATE_INT)) {
    die("잘못된 접근입니다.");
}

try {
    // 2. 조회수 증가 (중복 방지는 세션을 활용할 수 있으나, 여기서는 단순 증가로 구현)
    $update_stmt = $pdo->prepare("UPDATE reviews SET view_count = view_count + 1 WHERE review_id = ?");
    $update_stmt->execute([$review_id]);

    // 3. 리뷰 정보 가져오기 (JOIN을 사용하여 사용자 닉네임, 음식점 이름, 카테고리 이름 포함)
    $stmt = $pdo->prepare("
        SELECT 
            r.review_id, r.title, r.content, r.rating, r.view_count, r.created_at, r.visit_date, r.image_path,
            u.user_id, u.nickname,
            res.restaurant_id, res.name AS restaurant_name,
            c.category_name
        FROM reviews r
        JOIN users u ON r.user_id = u.user_id
        JOIN restaurants res ON r.restaurant_id = res.restaurant_id
        JOIN categories c ON res.category_id = c.category_id
        WHERE r.review_id = ?
    ");
    $stmt->execute([$review_id]);
    $review = $stmt->fetch(PDO::FETCH_ASSOC);

    // 리뷰가 존재하지 않는 경우
    if (!$review) {
        die("존재하지 않는 리뷰입니다.");
    }
} catch (PDOException $e) {
    die("데이터를 불러오는 중 오류가 발생했습니다: " . $e->getMessage());
}

?>
<link rel="stylesheet" href="/AndongTaste/css/review.css">

<div class="review-view-container">
    <div class="review-header">
        <span class="category-badge"><?= htmlspecialchars($review['category_name']) ?></span>
        <h2 class="review-title"><?= htmlspecialchars($review['title']) ?></h2>
        <div class="restaurant-name">
            <a href="list.php?restaurant_id=<?= $review['restaurant_id'] ?>">
                <?= htmlspecialchars($review['restaurant_name']) ?>
            </a>
        </div>
        <div class="review-meta">
            <span class="author">작성자: <?= htmlspecialchars($review['nickname']) ?></span>
            <span class="date">작성일: <?= date('Y-m-d H:i', strtotime($review['created_at'])) ?></span>
            <?php if ($review['visit_date']): ?>
                <span class="date">방문일: <?= date('Y-m-d', strtotime($review['visit_date'])) ?></span>
            <?php endif; ?>
            <span class="views">조회수: <?= $review['view_count'] ?></span>
        </div>
        <div class="review-rating">
            <?php for ($i = 0; $i < 5; $i++): ?>
                <span class="star <?= $i < $review['rating'] ? 'filled' : '' ?>">★</span>
            <?php endfor; ?>
        </div>
    </div>

    <div class="review-content">
        <?php if (!empty($review['image_path'])): ?>
            <div class="review-image">
                <img src="<?= htmlspecialchars($review['image_path']) ?>" alt="리뷰 사진">
            </div>
        <?php endif; ?>
        <?= nl2br(htmlspecialchars($review['content'])) // nl2br: 개행문자를 <br>로 변경 ?>
    </div>

    <div class="review-actions">
        <a href="/AndongTaste/index.php" class="button-secondary">목록으로</a>
        <?php
        // 수정/삭제 버튼 (작성자 본인이거나 관리자일 경우)
        $is_author = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $review['user_id'];
        $is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
        if ($is_author || $is_admin):
        ?>
            <a href="modify_form.php?review_id=<?= $review['review_id'] ?>" class="button">수정</a>
            <a href="delete.php?review_id=<?= $review['review_id'] ?>" class="button-danger" onclick="return confirm('정말로 이 리뷰를 삭제하시겠습니까?');">삭제</a>
        <?php endif; ?>
    </div>
</div>

<style>
/* view.php에만 필요한 간단한 추가 스타일 */
.review-image {
    max-width: 600px;
    margin: 0 auto 30px;
}
.review-image img {
    width: 100%;
    height: auto;
    border-radius: 8px;
}
</style>

<?php require_once '../common/footer.php'; ?>
