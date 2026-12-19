<?php
require_once __DIR__ . '/config/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) { $delete = $pdo->prepare('DELETE FROM students WHERE id = :id'); $delete->execute(['id' => $id]); }
header('Location: index.php?message=' . urlencode('Student record deleted.')); exit;
