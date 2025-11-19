<?php
require_once 'common/db_connect.php';

try {
    // 검색어 처리
    $search_query = trim($_GET['search'] ?? '');
    
    $sql = "SELECT restaurant_id, name, lat, lng FROM restaurants";
    $params = [];

    if (!empty($search_query)) {
        $sql .= " WHERE name LIKE ?";
        $params[] = '%' . $search_query . '%';
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $restaurants = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // PHP 배열을 JSON 문자열로 변환하여 출력합니다.
    // JSON_UNESCAPED_UNICODE 옵션은 한글이 유니코드 형태로 깨지지 않게 해줍니다.
    header('Content-Type: application/json');
    echo json_encode($restaurants, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    // 오류 발생 시 HTTP 500 상태 코드와 함께 오류 메시지를 JSON으로 반환합니다.
    header('Content-Type: application/json', true, 500);
    echo json_encode(['error' => '데이터베이스 오류: ' . $e->getMessage()]);
}
?>
