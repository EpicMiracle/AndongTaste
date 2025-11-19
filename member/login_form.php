<?php require_once '../common/header.php'; ?>
<link rel="stylesheet" href="/AndongTaste/css/member.css">

<div class="form-container">
    <h2>로그인</h2>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <div class="message success">회원가입이 완료되었습니다. 로그인해주세요.</div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid'): ?>
        <div class="message error">아이디 또는 비밀번호가 올바르지 않습니다.</div>
    <?php endif; ?>

    <form action="login.php" method="post">
        <div class="form-group">
            <label for="username">아이디</label>
            <input type="text" name="username" id="username" required>
        </div>
        <div class="form-group">
            <label for="password">비밀번호</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="form-group">
            <button type="submit" class="button">로그인</button>
        </div>
    </form>
</div>

<style>
/* login_form.php에만 필요한 간단한 추가 스타일 */
.message {
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 5px;
    text-align: center;
}
.message.success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
.message.error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
</style>


<?php require_once '../common/footer.php'; ?>
