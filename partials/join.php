<section class="join" id="join">
  <figure class="join__photo">
    <img src="<?= $cfg['images']['join'] ?>" alt="Two women sharing a drink on a bench">
    <ol class="steps">
      <li class="step is-active" data-step="1"><span class="step__num">1</span><span>Register Your Account</span></li>
      <li class="step" data-step="2"><span class="step__num">2</span><span>Set up your profle Information</span></li>
    </ol>
  </figure>
  <form class="join__form" id="joinForm" action="api/register.php" method="post" novalidate>
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <h2>Join us</h2>
    <label class="field field--full">Phone Number
      <input type="tel" name="phone" value="+60" autocomplete="tel" inputmode="tel" required></label>
    <div class="join__row">
      <label class="field">Full Name<input type="text" name="full_name" autocomplete="name" required></label>
      <label class="field">Username<input type="text" name="username" autocomplete="username" required></label>
    </div>
    <label class="field field--full">Password
      <input type="password" name="password" autocomplete="new-password" maxlength="20" required></label>
    <p class="hint">At least 12 characters, no more than 20 characters<br>Uppercase letters, <strong>lowercase letters</strong>, numbers and symbols</p>
    <label class="field field--full">IC Number
      <input type="text" name="ic" inputmode="numeric" maxlength="14" required></label>
    <button class="btn btn--primary" type="submit">Continue</button>
    <p class="join__login">Already have an account? <a href="<?= $cfg['links']['login'] ?>">Log In</a></p>
  </form>
</section>
