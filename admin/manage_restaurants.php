<?php
require_once '../common/header.php';
require_once '../common/db_connect.php';

// 관리자 권한 확인
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    echo "<script>alert('관리자만 접근할 수 있습니다.'); location.href='/AndongTaste/index.php';</script>";
    exit();
}

// 메시지 변수 초기화
$message = '';

// POST 요청 처리 (음식점 추가)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_restaurant'])) {
    $name = trim($_POST['name']);
    $category_id = trim($_POST['category_id']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $lat = trim($_POST['lat']);
    $lng = trim($_POST['lng']);

    if (empty($name) || empty($category_id) || empty($address) || empty($lat) || empty($lng)) {
        $message = '<div class="message error">이름, 카테고리, 주소, 위도, 경도는 필수 항목입니다.</div>';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO restaurants (name, category_id, address, phone, lat, lng) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $category_id, $address, $phone, $lat, $lng]);
            $message = '<div class="message success">새로운 음식점이 성공적으로 등록되었습니다.</div>';
        } catch (PDOException $e) {
            $message = '<div class="message error">음식점 등록 중 오류가 발생했습니다: ' . $e->getMessage() . '</div>';
        }
    }
}

// 카테고리 목록 가져오기
$categories = $pdo->query("SELECT * FROM categories ORDER BY category_id")->fetchAll(PDO::FETCH_ASSOC);

// 음식점 목록 가져오기
$restaurants = $pdo->query("
    SELECT r.*, c.category_name 
    FROM restaurants r
    JOIN categories c ON r.category_id = c.category_id
    ORDER BY r.restaurant_id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<link rel="stylesheet" href="/AndongTaste/css/admin.css">

<div class="page-title">
    <h2>음식점 관리</h2>
</div>

<?= $message ?>

<!-- 음식점 추가 폼 -->
<div class="form-container">
    <h3>새 음식점 등록</h3>
    <form action="manage_restaurants.php" method="post">
        <div class="form-group">
            <label for="name">음식점 이름</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="category_id">카테고리</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- 카테고리 선택 --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['category_id'] ?>"><?= htmlspecialchars($category['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="address">주소</label>
            <input type="text" id="address" name="address" required>
        </div>
        <div class="form-group">
            <label for="phone">전화번호</label>
            <input type="text" id="phone" name="phone">
        </div>
        <div class="form-group-inline">
            <div class="form-group">
                <label for="lat">위도(Lat)</label>
                <input type="text" id="lat" name="lat" required placeholder="예: 36.5682">
            </div>
            <div class="form-group">
                <label for="lng">경도(Lng)</label>
                <input type="text" id="lng" name="lng" required placeholder="예: 128.7297">
            </div>
        </div>
        <div class="form-group">
            <button type="submit" name="add_restaurant" class="button">음식점 추가</button>
        </div>
    </form>
</div>

<!-- 음식점 목록 -->
<div class="list-container">
    <h3>등록된 음식점 목록</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>카테고리</th>
                <th>이름</th>
                <th>주소</th>
                <th>전화번호</th>
                <th>등록일</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($restaurants) > 0): ?>
                <?php foreach ($restaurants as $restaurant): ?>
                    <tr>
                        <td><?= $restaurant['restaurant_id'] ?></td>
                        <td><?= htmlspecialchars($restaurant['category_name']) ?></td>
                        <td><?= htmlspecialchars($restaurant['name']) ?></td>
                        <td><?= htmlspecialchars($restaurant['address']) ?></td>
                        <td><?= htmlspecialchars($restaurant['phone']) ?></td>
                        <td><?= date('Y-m-d', strtotime($restaurant['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">등록된 음식점이 없습니다.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<?php require_once '../common/footer.php'; ?>
