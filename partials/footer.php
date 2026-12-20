<footer class="footer">
  <div class="footer__grid">
    <div class="footer__lead">
      <h2>Looking For Support,<br>Guidance, Or<br>Ways To Help?</h2>
      <a class="brand brand--sm" href="index.php"><img class="brand__mark" src="<?= $cfg['images']['logo'] ?>" alt="">
        <span class="brand__text"><span class="brand__org"><?= strtoupper($cfg['org_name']) ?></span><span class="brand__name">MaRMA</span></span></a>
    </div>
    <div class="footer__contact">
      <h3>Location:</h3><p><?= $cfg['contact']['location'] ?></p>
      <h3>Community Support:</h3><p><?= $cfg['contact']['community'] ?></p>
      <h3>Email:</h3><p><a href="mailto:<?= $cfg['contact']['email'] ?>"><?= $cfg['contact']['email'] ?></a></p>
    </div>
    <ul class="footer__links">
      <li><a href="<?= $cfg['links']['about'] ?>">About MaRMA</a></li>
      <li><a href="<?= $cfg['links']['individuals'] ?>">For Individuals</a></li>
      <li><a href="<?= $cfg['links']['caregivers'] ?>">For Caregivers</a></li>
      <li><a href="<?= $cfg['links']['programmes'] ?>">Programmes &amp; Events</a></li>
      <li><a href="<?= $cfg['links']['help'] ?>">Get Help Now</a></li>
      <li><a href="<?= $cfg['links']['donate'] ?>">Donate</a></li>
    </ul>
  </div>
  <hr>
  <p class="footer__legal">&copy; 2026 Pertubuhan Ketenangan Minda Malaysia (Malaysia Relief Mind Association).<br>All rights reserved. | If you are in immediate crisis,<br>please call Talian HEAL at 15555 or Befrienders KL at 03-7627 2929.</p>
</footer>
