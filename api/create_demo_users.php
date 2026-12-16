<?php
// Run locally after config.php and schema.sql are in place. Creates demo users only if absent.
$config = file_exists(__DIR__.'/config.php') ? require __DIR__.'/config.php' : require __DIR__.'/config.example.php';
$pdo = new PDO("mysql:host={$config['host']};dbname={$config['database']};charset=utf8mb4",$config['username'],$config['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$users = [
    ['Aarav Student','student@campuscare.test','Student123!','student'],
    ['Campus Staff','staff@campuscare.test','Staff123!','staff'],
];
foreach ($users as [$name,$email,$password,$role]) {
    $check=$pdo->prepare('SELECT id FROM users WHERE email=?'); $check->execute([$email]);
    if (!$check->fetch()) { $insert=$pdo->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)'); $insert->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]); }
}
echo "Demo accounts are ready.\nStudent: student@campuscare.test / Student123!\nStaff: staff@campuscare.test / Staff123!\n";
