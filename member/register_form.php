<?php require_once '../common/header.php'; ?>
<link rel="stylesheet" href="/AndongTaste/css/member.css">

<div class="form-container">
    <h2>회원가입</h2>
    <form action="register.php" method="post" name="register_form">
        <div class="form-group">
            <label for="username">아이디</label>
            <div class="input-with-button">
                <input type="text" name="username" id="username" required>
                <button type="button" id="check_id_button" class="button-secondary">중복 확인</button>
            </div>
            <div id="id_check_message" class="message"></div>
        </div>
        <div class="form-group">
            <label for="nickname">닉네임</label>
            <input type="text" name="nickname" id="nickname" required>
        </div>
        <div class="form-group">
            <label for="email">이메일</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">비밀번호</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirm">비밀번호 확인</label>
            <input type="password" name="password_confirm" id="password_confirm" required>
        </div>
        <div class="form-group">
            <button type="submit" class="button">가입하기</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const idInput = document.getElementById('username');
    const checkIdBtn = document.getElementById('check_id_button');
    const idCheckMsg = document.getElementById('id_check_message');
    let isIdChecked = false;

    idInput.addEventListener('input', function() {
        isIdChecked = false;
        idCheckMsg.textContent = '';
    });

    checkIdBtn.addEventListener('click', function() {
        const username = idInput.value.trim();
        if (username === '') {
            idCheckMsg.textContent = '아이디를 입력해주세요.';
            idCheckMsg.style.color = 'red';
            return;
        }

        fetch('check_id.php?username=' + encodeURIComponent(username))
            .then(response => response.json())
            .then(data => {
                if (data.available) {
                    idCheckMsg.textContent = '사용 가능한 아이디입니다.';
                    idCheckMsg.style.color = 'green';
                    isIdChecked = true;
                } else {
                    idCheckMsg.textContent = '이미 사용 중인 아이디입니다.';
                    idCheckMsg.style.color = 'red';
                    isIdChecked = false;
                }
            });
    });

    document.register_form.addEventListener('submit', function(e) {
        if (!isIdChecked) {
            alert('아이디 중복 확인을 해주세요.');
            e.preventDefault();
        }
    });
});
</script>

<?php require_once '../common/footer.php'; ?>
