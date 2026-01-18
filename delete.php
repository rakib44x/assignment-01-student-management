<?php
require_once 'StudentManager.php';

$manager = new StudentManager();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
  $manager->delete($id);
}

header('Location: index.php');
exit;