<?php $p = htmlspecialchars($_GET['page'] ?? 'page', ENT_QUOTES); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $p ?> - MaRMA</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="placeholder-page"><main><h1><?= $p ?></h1><p>Placeholder page. Replace this link in includes/config.php.</p><a class="btn btn--outline" href="../index.php">Back to home</a></main></body></html>
