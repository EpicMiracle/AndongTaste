<?php
require_once '../common/header.php';
require_once '../common/db_connect.php';

// 관리자 권한 확인
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    echo "<script>alert('관리자만 접근할 수 있습니다.'); location.href='/AndongTaste/index.php';</script>";
    exit();
}

try {
    // 모든 사용자 목록 가져오기
    $stmt = $pdo->query("
        SELECT user_id, username, nickname, email, created_at, is_admin
        FROM users
        ORDER BY user_id DESC
    ");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("데이터를 불러오는 중 오류가 발생했습니다: " . $e->getMessage());
}
?>
<link rel="stylesheet" href="/AndongTaste/css/admin.css">

<div class="page-title">
    <h2>회원 관리</h2>
</div>

<div class="list-container">
    <h3>전체 회원 목록 (<?= count($users) ?>명)</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>아이디</th>
                <th>닉네임</th>
                <th>이메일</th>
                <th>가입일</th>
                <th>권한</th>
                <!-- <th>관리</th> -->
            </tr>
        </thead>
        <tbody>
            <?php if (count($users) > 0): ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['user_id'] ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['nickname']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= date('Y-m-d', strtotime($user['created_at'])) ?></td>
                        <td><?= $user['is_admin'] ? '<span class="admin-badge">관리자</span>' : '일반' ?></td>
                        <!-- <td><a href="#">삭제</a></td> -->
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">등록된 회원이 없습니다.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
.admin-badge {
    background-color: #ff6b6b;
    color: #fff;
    padding: 3px 8px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: bold;
}
</style>

<?php require_once '../common/footer.php'; ?>
