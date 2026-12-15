<?php
// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

// Clean a text value for safe display
function clean($v) {
    return htmlspecialchars(trim((string)$v), ENT_QUOTES, 'UTF-8');
}

$name    = trim($_POST['name'] ?? '');
$dob     = trim($_POST['dob'] ?? '');
$gender  = trim($_POST['gender'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$course  = trim($_POST['course'] ?? '');
$qual    = trim($_POST['qual'] ?? '');
$notes   = trim($_POST['notes'] ?? '');
$agree   = ($_POST['agree'] ?? '') === 'yes';
$interests = isset($_POST['interests']) && is_array($_POST['interests']) ? $_POST['interests'] : [];

// Server-side validation (never rely only on the browser)
$errors = [];
if (!preg_match("/^[A-Za-z .'-]{2,}$/", $name)) $errors[] = 'Enter a valid full name.';
$d = DateTime::createFromFormat('Y-m-d', $dob);
if (!$d || $d->format('Y-m-d') !== $dob || $d > new DateTime()) $errors[] = 'Enter a valid date of birth.';
if (!in_array($gender, ['Female', 'Male', 'Other'], true)) $errors[] = 'Select your gender.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) $errors[] = 'Enter a valid 10-digit mobile number.';
if (strlen($address) < 5) $errors[] = 'Enter your address.';
if ($course === '') $errors[] = 'Choose a course.';
if ($qual === '') $errors[] = 'Enter your last qualification.';
if (!$agree) $errors[] = 'Please confirm the declaration.';

$ok = count($errors) === 0;
$ref = 'REG' . date('Ymd') . '-' . strtoupper(substr(md5($email . microtime()), 0, 5));
$dobShown = $ok ? $d->format('d M Y') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $ok ? 'Registration Successful' : 'Please Correct the Form' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="top">
  <h1><?= $ok ? 'Registration successful' : 'We could not submit your form' ?></h1>
  <p><?= $ok ? 'Thank you, ' . clean($name) . '. Here is your summary.' : 'Please fix the issues below and try again.' ?></p>
</header>

<div class="wrap"><div class="card">
<?php if ($ok): ?>
  <span class="badge">Submitted</span>
  <h2>Registration summary</h2>
  <p class="ref">Reference no: <strong><?= clean($ref) ?></strong> &middot; <?= date('d M Y, h:i A') ?></p>
  <table>
    <tr><th scope="row">Full name</th><td><?= clean($name) ?></td></tr>
    <tr><th scope="row">Date of birth</th><td><?= clean($dobShown) ?></td></tr>
    <tr><th scope="row">Gender</th><td><?= clean($gender) ?></td></tr>
    <tr><th scope="row">Email</th><td><?= clean($email) ?></td></tr>
    <tr><th scope="row">Phone</th><td><?= clean($phone) ?></td></tr>
    <tr><th scope="row">Address</th><td><?= nl2br(clean($address)) ?></td></tr>
    <tr><th scope="row">Course applied</th><td><?= clean($course) ?></td></tr>
    <tr><th scope="row">Last qualification</th><td><?= clean($qual) ?></td></tr>
    <tr><th scope="row">Interests</th><td>
      <?php if ($interests): ?>
        <ul class="chips"><?php foreach ($interests as $i): ?><li><?= clean($i) ?></li><?php endforeach; ?></ul>
      <?php else: ?>None selected<?php endif; ?>
    </td></tr>
    <?php if ($notes !== ''): ?><tr><th scope="row">Notes</th><td><?= nl2br(clean($notes)) ?></td></tr><?php endif; ?>
  </table>
  <div class="actions">
    <button class="btn" type="button" onclick="window.print()">Print summary</button>
    <a class="btn alt" href="index.html">New registration</a>
  </div>
<?php else: ?>
  <ul class="errors"><?php foreach ($errors as $e): ?><li><?= clean($e) ?></li><?php endforeach; ?></ul>
  <div class="actions"><a class="btn" href="javascript:history.back()">Go back and fix</a></div>
<?php endif; ?>
</div></div>
</body>
</html>
