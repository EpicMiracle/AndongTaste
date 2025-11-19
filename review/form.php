<?php
require_once '../common/header.php';
require_once '../common/db_connect.php';

// 로그인 확인
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='/AndongTaste/member/login_form.php';</script>";
    exit();
}

// 음식점 목록 가져오기
$restaurants = $pdo->query("SELECT restaurant_id, name FROM restaurants ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

?>
<link rel="stylesheet" href="/AndongTaste/css/review.css">

<div class="form-container">
    <h2>리뷰 작성</h2>
    <form action="insert.php" method="post">
        <div class="form-group">
            <label for="restaurant_id">음식점 선택</label>
            <select name="restaurant_id" id="restaurant_id" required>
                <option value="">-- 음식점을 선택하세요 --</option>
                <?php foreach ($restaurants as $restaurant): ?>
                    <option value="<?= $restaurant['restaurant_id'] ?>"><?= htmlspecialchars($restaurant['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>평점</label>
            <div class="rating">
                <input type="radio" id="star5" name="rating" value="5" /><label for="star5">★</label>
                <input type="radio" id="star4" name="rating" value="4" /><label for="star4">★</label>
                <input type="radio" id="star3" name="rating" value="3" /><label for="star3">★</label>
                <input type="radio" id="star2" name="rating" value="2" /><label for="star2">★</label>
                <input type="radio" id="star1" name="rating" value="1" /><label for="star1">★</label>
            </div>
        </div>

        <div class="form-group">
            <label for="visit_date">방문 날짜</label>
            <input type="date" name="visit_date" id="visit_date">
        </div>

        <div class="form-group">
            <label for="image_path">사진 URL (선택 사항)</label>
            <input type="text" name="image_path" id="image_path" placeholder="예: https://example.com/image.jpg">
        </div>

        <div class="form-group">
            <label for="title">제목</label>
            <input type="text" name="title" id="title" required>
        </div>

        <div class="form-group">
            <label for="content">내용</label>
            <textarea name="content" id="content" rows="10" required></textarea>
        </div>

        <div class="form-group">
            <button type="submit" class="button">리뷰 등록</button>
        </div>
    </form>
</div>

<?php require_once '../common/footer.php'; ?>
