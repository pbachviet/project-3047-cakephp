<?php
/**
 * Minimal 400 error template
 * Variables that may be available: $message, $url, $error
 */
?>
<!doctype html>
<html>
  <head><meta charset="utf-8"><title>Bad Request</title></head>
  <body>
    <h1>Bad Request</h1>
    <p><?= h($message ?? 'The request could not be understood by the server.') ?></p>
  </body>
</html>
