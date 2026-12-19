<?php
require_once __DIR__ . '/config/db.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: index.php'); exit; }
$get = $pdo->prepare('SELECT * FROM students WHERE id = :id'); $get->execute(['id' => $id]); $student = $get->fetch();
if (!$student) { http_response_code(404); exit('Student record not found.'); }
$errors = []; $fullName = $student['full_name']; $email = $student['email']; $course = $student['course'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? ''); $email = trim($_POST['email'] ?? ''); $course = trim($_POST['course'] ?? '');
    if ($fullName === '' || mb_strlen($fullName) > 100) $errors[] = 'Enter a name (up to 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) $errors[] = 'Enter a valid email address.';
    if ($course === '' || mb_strlen($course) > 100) $errors[] = 'Enter a course (up to 100 characters).';
    if (!$errors) {
        try { $update = $pdo->prepare('UPDATE students SET full_name=:name, email=:email, course=:course WHERE id=:id');
            $update->execute(['name'=>$fullName, 'email'=>$email, 'course'=>$course, 'id'=>$id]);
            header('Location: index.php?message=' . urlencode('Student updated successfully.')); exit;
        } catch (PDOException $error) { $errors[] = 'This email is already used by another student.'; }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Student</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container narrow"><a class="back" href="index.php">← Back to students</a><section class="panel form-panel"><p class="eyebrow">UPDATE RECORD</p><h1>Edit Student</h1>
<?php foreach ($errors as $error): ?><div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endforeach; ?>
<form method="post">
<label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="100" value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>" required>
<label for="email">Email</label><input id="email" name="email" type="email" maxlength="150" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
<label for="course">Course</label><input id="course" name="course" maxlength="100" value="<?= htmlspecialchars($course, ENT_QUOTES, 'UTF-8') ?>" required>
<button class="button full" type="submit">Update Student</button></form></section></main></body></html>
