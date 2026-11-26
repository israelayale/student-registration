<?php
require_once __DIR__ . '/config.php';
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function csrf_token() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check() { if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) { http_response_code(403); exit('Invalid form request. Please go back and try again.'); } }
function current_user() { return $_SESSION['user'] ?? null; }
function require_login() { if (!current_user()) { header('Location: ../login.php'); exit; } }
function require_role($role) { require_login(); if (current_user()['role'] !== $role) { http_response_code(403); exit('Access denied.'); } }
function page_header($title) { $user = current_user(); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($title)?> | Student Registration</title><link rel="stylesheet" href="<?= (strpos($_SERVER['PHP_SELF'], '/student/') !== false || strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../assets/style.css' : 'assets/style.css' ?>"></head><body>
<header class="site-header"><a class="brand" href="<?= (strpos($_SERVER['PHP_SELF'], '/student/') !== false || strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../index.php' : 'index.php' ?>">Campus<span>Register</span></a><nav>
<?php $base = (strpos($_SERVER['PHP_SELF'], '/student/') !== false || strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : ''; ?>
<a href="<?=$base?>index.php">Home</a><a href="<?=$base?>register.php">Register</a><a href="<?=$base?>login.php">Sign In</a><a href="<?=$base?>about.php">About</a><a href="<?=$base?>contact.php">Contact Us</a>
<?php if($user): ?><a class="nav-highlight" href="<?=$base?><?= $user['role']==='admin'?'admin/dashboard.php':'student/dashboard.php' ?>">Dashboard</a><a href="<?=$base?>logout.php">Logout</a><?php endif; ?>
</nav></header><main class="container">
<?php }
function page_footer() { ?> </main><footer><p>© <?=date('Y')?> CampusRegister · Student Registration Portal</p></footer></body></html><?php }
?>
