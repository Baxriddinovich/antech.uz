<?php
// CLI only: php create-superadmin.php <username> <full_name>
if (PHP_SAPI !== 'cli') {
    exit("Faqat CLI orqali ishlatiladi.\n");
}
if ($argc < 3) {
    exit("Foydalanish: php create-superadmin.php <username> <full_name>\n");
}
$username = $argv[1];
$fullName = $argv[2];

fwrite(STDOUT, "Parol: ");
system('stty -echo');
$password = trim(fgets(STDIN));
system('stty echo');
fwrite(STDOUT, "\n");

if (strlen($password) < 8) {
    exit("Parol kamida 8 belgidan iborat bo'lishi kerak.\n");
}

$cfg = require __DIR__ . '/../../../shop-config.php';
$dsn = "pgsql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']}";
$pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$stmt = $pdo->prepare('INSERT INTO admins (username, password_hash, full_name, role) VALUES (:u, :p, :f, \'superadmin\')');
$stmt->execute([
    ':u' => $username,
    ':p' => password_hash($password, PASSWORD_DEFAULT),
    ':f' => $fullName,
]);

echo "Superadmin '$username' yaratildi.\n";
