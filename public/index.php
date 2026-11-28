<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

$name = '';
$email = '';
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $message = is_string($_POST['message'] ?? null) ? trim($_POST['message']) : '';

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length(trim($name), 2, 60)) {
        $errors['name'] = 'ERROR: Name must be between 2 and 60 characters.';
    }

    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email(trim($email))) {
        $errors['email'] = 'ERROR: Please enter a valid email address.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length(trim($message), 10, 1000)) {
        $errors['message'] = 'ERROR: Message must be between 10 and 1000 characters.';
    }

    if (empty($errors)) {
      header('Location: index.php?success=1', true, 303);
      exit;
    }

    http_response_code(200);
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <?php if (isset($_GET['success'])): ?>
    <p>Form submitted successfully!</p>
  <?php endif; ?>
  <form method="post" action="index.php">
    <label>Name <input type="text" name="name" value="<?= escape($name) ?>"></label>
    <?php if (isset($errors['name'])): ?>
      <span><?= escape($errors['name']) ?></span>
    <?php endif; ?>
    <br>
    <label>Email <input type="email" name="email" value="<?= escape($email) ?>"></label>
    <?php if (isset($errors['email'])): ?>
      <span><?= escape($errors['email']) ?></span>
    <?php endif; ?>
    <br>
    <label>Message <textarea name="message"><?= escape($message) ?></textarea></label>
    <?php if (isset($errors['message'])): ?>
      <span><?= escape($errors['message']) ?></span>
    <?php endif; ?>
    <br>
    <button type="submit">Send</button>
  </form>
</body>
</html>
