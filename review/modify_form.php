<?php
require_once '../common/header.php';
require_once '../common/db_connect.php';

// 1. 로그인 및 리뷰 ID 확인
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='/AndongTaste/member/login_form.php';</script>";
    exit();
}
$review_id = $_GET['review_id'] ?? null;
if (!$review_id || !filter_var($review_id, FILTER_VALIDATE_INT)) {
    die("잘못된 접근입니다.");
}

try {
    // 2. 리뷰 정보 가져오기
    $stmt = $pdo->prepare("SELECT * FROM reviews WHERE review_id = ?");
    $stmt->execute([$review_id]);
    $review = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$review) {
        die("존재하지 않는 리뷰입니다.");
    }

    // 3. 권한 확인 (작성자 또는 관리자)
    $is_author = ($_SESSION['user_id'] == $review['user_id']);
    $is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
    if (!$is_author && !$is_admin) {
        echo "<script>alert('수정 권한이 없습니다.'); history.back();</script>";
        exit();
    }

    // 음식점 목록 가져오기 (수정 폼에서도 필요)
    $restaurants = $pdo->query("SELECT restaurant_id, name FROM restaurants ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("데이터를 불러오는 중 오류가 발생했습니다: " . $e->getMessage());
}
?>
<link rel="stylesheet" href="/AndongTaste/css/review.css">

<div class="form-container">
    <h2>리뷰 수정</h2>
    <form action="modify.php" method="post">
        <!-- 수정할 리뷰 ID를 숨은 필드로 전송 -->
        <input type="hidden" name="review_id" value="<?= $review['review_id'] ?>">

        <div class="form-group">
            <label for="restaurant_id">음식점</label>
            <select name="restaurant_id" id="restaurant_id" required>
                <?php foreach ($restaurants as $restaurant): ?>
                    <option value="<?= $restaurant['restaurant_id'] ?>" <?= ($restaurant['restaurant_id'] == $review['restaurant_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($restaurant['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>평점</label>
            <div class="rating">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" <?= ($i == $review['rating']) ? 'checked' : '' ?> /><label for="star<?= $i ?>">★</label>
                <?php endfor; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="visit_date">방문 날짜</label>
            <input type="date" name="visit_date" id="visit_date" value="<?= htmlspecialchars($review['visit_date']) ?>">
        </div>

        <div class="form-group">
            <label for="image_path">사진 URL (선택 사항)</label>
            <input type="text" name="image_path" id="image_path" placeholder="예: https://example.com/image.jpg" value="<?= htmlspecialchars($review['image_path']) ?>">
        </div>

        <div class="form-group">
            <label for="title">제목</label>
            <input type="text" name="title" id="title" value="<?= htmlspecialchars($review['title']) ?>" required>
        </div>

        <div class="form-group">
            <label for="content">내용</label>
            <textarea name="content" id="content" rows="10" required><?= htmlspecialchars($review['content']) ?></textarea>
        </div>

        <div class="form-group">
            <button type="submit" class="button">수정 완료</button>
        </div>
    </form>
</div>

<?php require_once '../common/footer.php'; ?>
