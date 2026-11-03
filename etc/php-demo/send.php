<?php
$from = trim($_POST['from'] ?? '');
$to = trim($_POST['to'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = $_POST['message'] ?? '';

$allowRaw = getenv('INBUCKET_SMTP_ALLOWDOMAINS') ?: 'cyblance.com';
$allowDomains = array_values(array_filter(array_map('trim', explode(',', $allowRaw))));
$allowLabel = $allowDomains ? implode(', ', $allowDomains) : '(none configured)';


$fp = @fsockopen('localhost', 2500, $errno, $errstr, 10);
if (!$fp) {
    $connectError = "$errstr ($errno)";
    $success = false;
    $error = "Failed to connect to Inbucket SMTP: $connectError";
    $log = [];
} else {
    function smtp($fp, $cmd) {
        fwrite($fp, $cmd . "\r\n");
        return fgets($fp, 512);
    }

    function smtp_ok($resp) {
        $code = (int) substr(trim((string) $resp), 0, 3);
        return $code >= 200 && $code < 400;
    }

    $log = [];
    $success = false;
    $error = null;

    $log[] = fgets($fp, 512);

    $steps = [
        "HELO localhost",
        "MAIL FROM:<$from>",
        "RCPT TO:<$to>",
        "DATA",
    ];

    foreach ($steps as $cmd) {
        $resp = smtp($fp, $cmd);
        $log[] = $resp;
        if (!smtp_ok($resp)) {
            $error = trim((string) $resp);
            break;
        }
    }

    if ($error === null) {
        fwrite($fp, "Subject: $subject\r\n");
        fwrite($fp, "From: $from\r\n");
        fwrite($fp, "To: $to\r\n");
        fwrite($fp, "Content-Type: text/plain; charset=UTF-8\r\n");
        fwrite($fp, "\r\n");
        fwrite($fp, str_replace(["\r\n.", "\n."], ["\r\n..", "\n.."], $message) . "\r\n");
        fwrite($fp, ".\r\n");

        $resp = fgets($fp, 512);
        $log[] = $resp;
        $success = smtp_ok($resp);
        if (!$success) {
            $error = trim((string) $resp);
        }
    }

    $log[] = smtp($fp, 'QUIT');
    fclose($fp);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $success ? 'Sent' : 'Failed'; ?> · Inbucket</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="shell">
  <p class="brand">Inbucket</p>
  <p class="lede"><?php echo $success ? 'Your message reached the local catcher.' : 'The SMTP handshake stopped before delivery.'; ?></p>

  <section class="panel">
    <h1 class="status <?php echo $success ? 'ok' : 'fail'; ?>">
      <?php echo $success ? 'Email sent successfully' : 'Email sending failed'; ?>
    </h1>

    <?php if ($error): ?>
    <p class="note"><strong>Error:</strong> <?php echo htmlspecialchars($error); ?></p>
    <p class="note">From address must use an allowed domain (currently <code><?php echo htmlspecialchars($allowLabel); ?></code>).</p>
    <?php endif; ?>

    <div class="actions">
      <a class="btn" href="index.php">Send Another</a>
      <a class="link" href="http://localhost:9000" target="_blank" rel="noopener">Open Inbucket UI</a>
    </div>

    <?php if ($log): ?>
    <p class="log-label">SMTP transcript</p>
    <pre class="log"><?php foreach ($log as $l) echo htmlspecialchars((string) $l); ?></pre>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
