<?php
session_start();
require_once '../common/db_connect.php';

// 1. 로그인 상태 및 POST 요청 확인
if (!isset($_SESSION['user_id'])) {
    die("로그인이 필요합니다.");
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /AndongTaste/index.php');
    exit();
}

// 2. 폼 데이터 및 리뷰 ID 가져오기
$review_id = $_POST['review_id'] ?? null;
$restaurant_id = $_POST['restaurant_id'] ?? null;
$rating = $_POST['rating'] ?? null;
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$visit_date = !empty($_POST['visit_date']) ? $_POST['visit_date'] : null;
$image_path = !empty(trim($_POST['image_path'])) ? trim($_POST['image_path']) : null;

// 유효성 검사
if (!$review_id || !$restaurant_id || !$rating || empty($title) || empty($content)) {
    die("모든 필수 항목을 올바르게 입력해주세요. <a href='modify_form.php?review_id={$review_id}'>돌아가기</a>");
}

try {
    // 3. 수정 권한 확인 (DB에서 원본 리뷰 작성자 정보 확인)
    $stmt = $pdo->prepare("SELECT user_id FROM reviews WHERE review_id = ?");
    $stmt->execute([$review_id]);
    $review = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$review) {
        die("수정할 리뷰를 찾을 수 없습니다.");
    }

    $is_author = ($_SESSION['user_id'] == $review['user_id']);
    $is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];

    if (!$is_author && !$is_admin) {
        die("수정 권한이 없습니다.");
    }

    // 4. 데이터베이스 업데이트
    $stmt = $pdo->prepare("
        UPDATE reviews 
        SET restaurant_id = ?, title = ?, content = ?, rating = ?, visit_date = ?, image_path = ?, updated_at = CURRENT_TIMESTAMP
        WHERE review_id = ?
    ");
    $stmt->execute([$restaurant_id, $title, $content, $rating, $visit_date, $image_path, $review_id]);

    // 5. 성공 시, 해당 리뷰 상세 페이지로 리디렉션
    header("Location: view.php?review_id=" . $review_id);
    exit();

} catch (PDOException $e) {
    // 데이터베이스 오류 처리
    // error_log("Review modification error: " . $e->getMessage());
    die("리뷰 수정 중 오류가 발생했습니다. 잠시 후 다시 시도해주세요.");
}
?>
