<!-- 로그인 모달 -->
<div id="loginModal" class="modal" style="display:none;">
  <div class="modal-inner">
    <h3>로그인</h3>
    <form id="loginForm">
      <input type="email" name="email" placeholder="이메일" required><br>
      <input type="password" name="password" placeholder="비밀번호" required><br>
      <button type="submit">로그인</button>
      <p style="margin-top:10px;">아직 회원이 아니신가요?
        <a href="#" onclick="openSignupModal()">회원가입</a>
      </p>
    </form>
  </div>
</div>

<!-- 회원가입 모달 -->
<div id="signupModal" class="modal" style="display:none;">
  <div class="modal-inner">
    <h3>회원가입</h3>
    <form id="signupForm">
      <input type="text" name="name" placeholder="이름 (필수)" required><br>
      <input type="email" name="email" placeholder="이메일 (필수)" required><br>
      <input type="password" name="password" placeholder="비밀번호" required><br>
      <input type="password" name="password_confirm" placeholder="비밀번호 확인" required><br>
      <label><input type="checkbox" name="agree" required> 약관에 동의합니다.</label><br>
      <button type="submit">회원가입</button>
      <p style="margin-top:10px;">
        이미 회원이신가요? <a href="#" onclick="openLoginModal()">로그인</a>
      </p>
    </form>
  </div>
</div>

<style>
.modal {position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);display:flex;justify-content:center;align-items:center;}
.modal-inner {background:#fff;padding:30px;border-radius:10px;width:300px;text-align:center;}
</style>
<script>
function openLoginModal() {
  document.getElementById('signupModal').style.display = 'none';
  document.getElementById('loginModal').style.display = 'flex';
}
function openSignupModal() {
  document.getElementById('loginModal').style.display = 'none';
  document.getElementById('signupModal').style.display = 'flex';
}
function closeModals() {
  document.getElementById('loginModal').style.display = 'none';
  document.getElementById('signupModal').style.display = 'none';
}

// 회원가입
document.getElementById('signupForm')?.addEventListener('submit', async e => {
  e.preventDefault();
  const formData = new FormData(e.target);
  const res = await fetch('/api/signup.php', { method:'POST', body:formData });
  const json = await res.json();
  alert(json.message);
  if (json.success) {
    location.reload(); // 자동 로그인 후 새로고침
  }
});

// 로그인
document.getElementById('loginForm')?.addEventListener('submit', async e => {
  e.preventDefault();
  const formData = new FormData(e.target);
  const res = await fetch('/api/login.php', { method:'POST', body:formData });
  const json = await res.json();
  alert(json.message);
  if (json.success) {
    location.reload();
  }
});
</script>