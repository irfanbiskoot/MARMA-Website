<header class="topbar">
  <a class="brand" href="index.php" aria-label="MaRMA home">
    <img class="brand__mark" src="<?= $cfg['images']['logo'] ?>" alt="">
    <span class="brand__text"><span class="brand__org"><?= strtoupper($cfg['org_name']) ?></span><span class="brand__name">MaRMA</span></span>
  </a>
  <nav class="topbar__actions" aria-label="Account">
    <a class="btn btn--outline" href="<?= $cfg['links']['login'] ?>">LOGIN</a>
    <a class="btn btn--soft" href="<?= $cfg['links']['donate'] ?>">DONATE</a>
  </nav>
</header>
