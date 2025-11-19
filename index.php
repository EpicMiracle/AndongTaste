<?php
require_once 'common/header.php'; // 헤더 파일 포함
require_once 'common/db_connect.php'; // 데이터베이스 연결

// 검색어 처리
$search_query = trim($_GET['search'] ?? '');
$sql = "
    SELECT r.restaurant_id, r.name, r.address, c.category_name
    FROM restaurants r
    JOIN categories c ON r.category_id = c.category_id
";
$params = [];

if (!empty($search_query)) {
    $sql .= " WHERE r.name LIKE ?";
    $params[] = '%' . $search_query . '%';
}

$sql .= " ORDER BY r.created_at DESC LIMIT 20";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$restaurants = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="page-title">
    <h2>안동의 맛집을 찾아보세요</h2>
</div>

<!-- 검색 폼 -->
<div class="search-container">
    <form action="index.php" method="GET">
        <input type="text" name="search" placeholder="음식점 이름으로 검색..." value="<?= htmlspecialchars($search_query) ?>">
        <button type="submit">검색</button>
    </form>
</div>


<!-- 
    카카오맵 API 사용을 위해서는 Kakao Developers에서 발급받은 JavaScript 키가 필요합니다.
    /common/footer.php 파일의 'YOUR_KAKAO_APP_KEY' 부분을 실제 키로 교체해주세요.
-->
<div id="map" style="width:100%;height:400px; margin-bottom: 20px;"></div>

<div class="restaurant-list-container">
    <h3>
        <?php if (!empty($search_query)): ?>
            '<?= htmlspecialchars($search_query) ?>'에 대한 검색 결과
        <?php else: ?>
            최신 등록 음식점
        <?php endif; ?>
    </h3>
    <ul class="restaurant-list">
        <?php if (count($restaurants) > 0): ?>
            <?php foreach ($restaurants as $restaurant): ?>
                <li class="restaurant-item">
                    <div class="category-badge"><?= htmlspecialchars($restaurant['category_name']) ?></div>
                    <div class="restaurant-name">
                        <a href="/AndongTaste/review/list.php?restaurant_id=<?= $restaurant['restaurant_id'] ?>">
                            <?= htmlspecialchars($restaurant['name']) ?>
                        </a>
                    </div>
                    <div class="restaurant-address"><?= htmlspecialchars($restaurant['address']) ?></div>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li class="no-results">
                <?php if (!empty($search_query)): ?>
                    검색 결과가 없습니다.
                <?php else: ?>
                    아직 등록된 음식점이 없습니다.
                <?php endif; ?>
            </li>
        <?php endif; ?>
    </ul>
</div>

<!-- 이 페이지에서만 사용할 지도 관련 스크립트 -->
<script src="/AndongTaste/js/map.js"></script>

<?php
require_once 'common/footer.php'; // 푸터 파일 포함
?>
