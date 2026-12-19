<?php
require_once __DIR__ . '/config/db.php';
$errors = [];
$fullName = $email = $course = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    if ($fullName === '' || mb_strlen($fullName) > 100) $errors[] = 'Enter a name (up to 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) $errors[] = 'Enter a valid email address.';
    if ($course === '' || mb_strlen($course) > 100) $errors[] = 'Enter a course (up to 100 characters).';
    if (!$errors) {
        try {
            $statement = $pdo->prepare('INSERT INTO students (full_name, email, course) VALUES (:name, :email, :course)');
            $statement->execute(['name' => $fullName, 'email' => $email, 'course' => $course]);
            header('Location: index.php?message=' . urlencode('Student added successfully.')); exit;
        } catch (PDOException $error) { $errors[] = 'This email may already be registered. Please use another email.'; }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Add Student</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container narrow"><a class="back" href="index.php">← Back to students</a><section class="panel form-panel"><p class="eyebrow">NEW RECORD</p><h1>Add Student</h1>
<?php foreach ($errors as $error): ?><div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endforeach; ?>
<form method="post">
<label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="100" value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>" required>
<label for="email">Email</label><input id="email" name="email" type="email" maxlength="150" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
<label for="course">Course</label><input id="course" name="course" maxlength="100" value="<?= htmlspecialchars($course, ENT_QUOTES, 'UTF-8') ?>" placeholder="e.g. MCA" required>
<button class="button full" type="submit">Save Student</button></form></section></main></body></html>
