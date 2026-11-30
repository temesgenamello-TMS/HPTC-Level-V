<?php
// Run once from the project directory: php admin/create_admin.php
// Set a unique password below, run once, then DELETE this file.
require_once __DIR__.'/../includes/bootstrap.php';
$username='siteadmin';$password='REPLACE_WITH_A_UNIQUE_STRONG_PASSWORD';
if($password==='REPLACE_WITH_A_UNIQUE_STRONG_PASSWORD'){fwrite(STDERR,"Edit this file and set a strong password first.\n");exit(1);}
$hash=password_hash($password,PASSWORD_DEFAULT);$q=db()->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)');$q->execute([$username,$hash]);echo "Admin created. Delete admin/create_admin.php now.\n";
