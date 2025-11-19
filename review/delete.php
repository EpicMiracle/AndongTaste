<?php
session_start();
require_once '../common/db_connect.php';

// 1. 로그인 및 리뷰 ID 확인
if (!isset($_SESSION['user_id'])) {
    die("로그인이 필요합니다.");
}
$review_id = $_GET['review_id'] ?? null;
if (!$review_id || !filter_var($review_id, FILTER_VALIDATE_INT)) {
    die("잘못된 접근입니다.");
}

try {
    // 2. 삭제 권한 확인 (DB에서 원본 리뷰 작성자 정보 확인)
    $stmt = $pdo->prepare("SELECT user_id FROM reviews WHERE review_id = ?");
    $stmt->execute([$review_id]);
    $review = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$review) {
        die("삭제할 리뷰를 찾을 수 없습니다.");
    }

    $is_author = ($_SESSION['user_id'] == $review['user_id']);
    $is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];

    if (!$is_author && !$is_admin) {
        die("삭제 권한이 없습니다.");
    }

    // 3. 데이터베이스에서 리뷰 삭제
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE review_id = ?");
    $stmt->execute([$review_id]);

    // 4. 성공 시, 메시지와 함께 메인 페이지로 리디렉션
    echo "<script>
            alert('리뷰가 성공적으로 삭제되었습니다.');
            location.href = '/AndongTaste/index.php';
          </script>";
    exit();

} catch (PDOException $e) {
    // 데이터베이스 오류 처리
    // error_log("Review deletion error: " . $e->getMessage());
    die("리뷰 삭제 중 오류가 발생했습니다. 잠시 후 다시 시도해주세요.");
}
?>
