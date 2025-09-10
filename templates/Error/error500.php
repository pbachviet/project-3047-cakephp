<?php
/**
 * Minimal 500 error template
 * Variables that may be available: $message, $url, $error
 */
?>
<!doctype html>
<html>
  <head><meta charset="utf-8"><title>Internal Server Error</title></head>
  <body>
    <h1>Internal Server Error</h1>
    <p><?= h($message ?? 'Something went wrong.') ?></p>
  </body>
</html>
