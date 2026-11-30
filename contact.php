<?php
require_once __DIR__.'/includes/bootstrap.php';
$errors=[];$success=false;
$topics=['Programs and admission','Departments','Student services','General inquiry'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$n=trim($_POST['full_name']??'');$em=trim($_POST['email']??'');$topic=trim($_POST['topic']??'');$msg=trim($_POST['message']??'');
 if($n===''||mb_strlen($n)>120)$errors[]='Enter your name (up to 120 characters).';
 if(!filter_var($em,FILTER_VALIDATE_EMAIL)||mb_strlen($em)>190)$errors[]='Enter a valid email.';
 if(!in_array($topic,$topics,true))$errors[]='Choose a topic.';
 if($msg===''||mb_strlen($msg)>5000)$errors[]='Enter a message (up to 5,000 characters).';
 if(!$errors){$q=db()->prepare('INSERT INTO inquiries(full_name,email,topic,message) VALUES(?,?,?,?)');$q->execute([$n,$em,$topic,$msg]);$success=true;}
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Contact | HPTC</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="css/style.css" rel="stylesheet"></head><body><div class="topbar"><div class="container">Hawassa, Ethiopia · Learning today • Leading tomorrow</div></div><nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top" aria-label="Main navigation"><div class="container"><a class="navbar-brand fw-bold" href="index.html"><span class="brand-mark">H</span> HPTC</a><button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto"><li class="nav-item"><a class="nav-link" href="index.html">Home</a></li><li class="nav-item"><a class="nav-link" href="about.html">About</a></li><li class="nav-item"><a class="nav-link" href="departments.html">Departments</a></li><li class="nav-item"><a class="nav-link" href="programs.html">Programs</a></li><li class="nav-item"><a class="nav-link" href="news.html">News</a></li><li class="nav-item"><a class="nav-link" href="register.html">Register</a></li><li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li></ul></div></div></nav><main id="main"><header class="page-hero"><div class="container"><span class="eyebrow">HAWASSA POLYTECHNIC TECHNICAL COLLEGE</span><h1>Contact <em>HPTC</em></h1><p>Send an inquiry to the college project team.</p></div></header><section class="section-pad"><div class="container narrow"><div class="contact-form">
<h2>Send an inquiry</h2><?php if($success):?><div class="alert alert-success">Your inquiry has been saved successfully.</div><?php endif;?>
<?php if($errors):?><div class="alert alert-danger"><ul><?php foreach($errors as $x):?><li><?=e($x)?></li><?php endforeach;?></ul></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="row g-3">
<div class="col-md-6"><label class="form-label">Full name</label><input class="form-control" name="full_name" maxlength="120" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" maxlength="190" required></div>
<div class="col-12"><label class="form-label">Inquiry topic</label><select class="form-select" name="topic" required><option value="">Choose topic</option><?php foreach($topics as $x):?><option><?=e($x)?></option><?php endforeach;?></select></div>
<div class="col-12"><label class="form-label">Message</label><textarea class="form-control" name="message" rows="5" maxlength="5000" required></textarea></div>
<div class="col-12"><button class="btn btn-accent">Submit inquiry</button></div></div></form>
</div></div></section></main><footer class="site-footer"><div class="container">© <?= date('Y') ?> HPTC</div></footer></body></html>