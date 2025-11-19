<?php
require_once '../common/header.php';
require_once '../common/db_connect.php';

// 관리자 권한 확인
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    echo "<script>alert('관리자만 접근할 수 있습니다.'); location.href='/AndongTaste/index.php';</script>";
    exit();
}

try {
    // 모든 리뷰 목록 가져오기
    $stmt = $pdo->query("
        SELECT 
            rev.review_id, rev.title, rev.rating, rev.created_at,
            res.name AS restaurant_name,
            u.nickname
        FROM reviews rev
        JOIN restaurants res ON rev.restaurant_id = res.restaurant_id
        JOIN users u ON rev.user_id = u.user_id
        ORDER BY rev.review_id DESC
    ");
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("데이터를 불러오는 중 오류가 발생했습니다: " . $e->getMessage());
}
?>
<link rel="stylesheet" href="/AndongTaste/css/admin.css">

<div class="page-title">
    <h2>리뷰 관리</h2>
</div>

<div class="list-container">
    <h3>전체 리뷰 목록 (<?= count($reviews) ?>개)</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>음식점</th>
                <th>제목</th>
                <th>작성자</th>
                <th>평점</th>
                <th>작성일</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($reviews) > 0): ?>
                <?php foreach ($reviews as $review): ?>
                    <tr>
                        <td><?= $review['review_id'] ?></td>
                        <td><?= htmlspecialchars($review['restaurant_name']) ?></td>
                        <td>
                            <a href="/AndongTaste/review/view.php?review_id=<?= $review['review_id'] ?>" title="리뷰 보기">
                                <?= htmlspecialchars($review['title']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($review['nickname']) ?></td>
                        <td>
                            <span style="color: #FFD700;"><?= str_repeat('★', $review['rating']) ?></span>
                            <span style="color: #ddd;"><?= str_repeat('★', 5 - $review['rating']) ?></span>
                        </td>
                        <td><?= date('Y-m-d', strtotime($review['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">작성된 리뷰가 없습니다.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../common/footer.php'; ?>
