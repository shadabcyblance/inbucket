<?php
$allowRaw = getenv('INBUCKET_SMTP_ALLOWDOMAINS') ?: 'cyblance.com';
$allowDomains = array_values(array_filter(array_map('trim', explode(',', $allowRaw))));
$allowLabel = $allowDomains ? implode(', ', $allowDomains) : '(none configured)';
$primaryDomain = $allowDomains[0] ?? 'cyblance.com';
$defaultFrom = 'sender@' . $primaryDomain;
$defaultTo = 'worldclockmap@' . $primaryDomain;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Inbucket · PHP Demo</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="shell">
  <p class="brand">Inbucket</p>
  <p class="lede">Compose a test message and drop it straight into the local SMTP catcher.</p>

  <section class="panel">
    <p class="meta">Allowed origin · <code><?php echo htmlspecialchars($allowLabel); ?></code></p>
    <form action="send.php" method="post">
      <div class="field">
        <label for="from">From</label>
        <input id="from" type="email" name="from" value="<?php echo htmlspecialchars($defaultFrom); ?>" required>
      </div>

      <div class="field">
        <label for="to">To</label>
        <input id="to" type="email" name="to" value="<?php echo htmlspecialchars($defaultTo); ?>" required>
      </div>

      <div class="field">
        <label for="subject">Subject</label>
        <input id="subject" type="text" name="subject" value="Allowed Test" required>
      </div>

      <div class="field">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="8">Hello!</textarea>
      </div>

      <div class="actions">
        <button class="btn" type="submit">Send Email</button>
        <a class="link" href="http://localhost:9000" target="_blank" rel="noopener">Open Inbucket UI</a>
      </div>
    </form>
  </section>
</main>
</body>
</html>
