<?php
require_once __DIR__ . '/config/db.php';
$students = $pdo->query('SELECT id, full_name, email, course, created_at FROM students ORDER BY id DESC')->fetchAll();
$message = isset($_GET['message']) ? trim($_GET['message']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Management System</title><link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="container">
    <header class="topbar">
      <div><p class="eyebrow">ADMIN DASHBOARD</p><h1>Student Management</h1><p class="muted">Add, view, update and remove student records.</p></div>
      <a class="button" href="add.php">+ Add Student</a>
    </header>
    <?php if ($message !== ''): ?><div class="notice"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <section class="panel">
      <div class="panel-heading"><h2>Student Records</h2><span class="count"><?= count($students) ?> records</span></div>
      <?php if (!$students): ?>
        <p class="empty">No students added yet. Select “Add Student” to create the first record.</p>
      <?php else: ?>
      <div class="table-wrap"><table>
        <thead><tr><th>Name</th><th>Email</th><th>Course</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($students as $student): ?>
          <tr>
            <td><?= htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($student['course'], ENT_QUOTES, 'UTF-8') ?></td>
            <td class="actions"><a href="edit.php?id=<?= (int)$student['id'] ?>">Edit</a>
              <form method="post" action="delete.php" onsubmit="return confirm('Delete this student record?');">
                <input type="hidden" name="id" value="<?= (int)$student['id'] ?>"><button class="link-danger" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
      <?php endif; ?>
    </section>
    <footer>Student Management System · PHP · MySQL</footer>
  </main>
</body>
</html>
