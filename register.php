<?php
require_once __DIR__.'/includes/bootstrap.php';
$errors=[];$success=false;
$programs=['Web Development','Computer Systems','Networking','Digital Applications','Engineering Technology','Business & Management','Other'];
$levels=['Grade 10','Grade 12','TVET Certificate','Diploma','Other'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$n=trim($_POST['full_name']??'');$em=trim($_POST['email']??'');$ph=trim($_POST['phone']??'');$pr=trim($_POST['program']??'');$lv=trim($_POST['education_level']??'');$msg=trim($_POST['message']??'');
 if($n===''||mb_strlen($n)>120)$errors[]='Enter your name (up to 120 characters).';
 if(!filter_var($em,FILTER_VALIDATE_EMAIL)||mb_strlen($em)>190)$errors[]='Enter a valid email.';
 if($ph===''||mb_strlen($ph)>30)$errors[]='Enter a valid phone number.';
 if(!in_array($pr,$programs,true))$errors[]='Select a program.';
 if(!in_array($lv,$levels,true))$errors[]='Select education level.';
 if(mb_strlen($msg)>3000)$errors[]='Message must be under 3,000 characters.';
 if(!$errors){$q=db()->prepare('INSERT INTO registrations(full_name,email,phone,program,education_level,message) VALUES(?,?,?,?,?,?)');$q->execute([$n,$em,$ph,$pr,$lv,$msg?:null]);$success=true;}
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Student Registration | HPTC</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="css/style.css" rel="stylesheet"></head><body><div class="topbar"><div class="container">Hawassa, Ethiopia · Learning today • Leading tomorrow</div></div><nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top" aria-label="Main navigation"><div class="container"><a class="navbar-brand fw-bold" href="index.html"><span class="brand-mark">H</span> HPTC</a><button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto"><li class="nav-item"><a class="nav-link" href="index.html">Home</a></li><li class="nav-item"><a class="nav-link" href="about.html">About</a></li><li class="nav-item"><a class="nav-link" href="departments.html">Departments</a></li><li class="nav-item"><a class="nav-link" href="programs.html">Programs</a></li><li class="nav-item"><a class="nav-link" href="news.html">News</a></li><li class="nav-item"><a class="nav-link" href="register.html">Register</a></li><li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li></ul></div></div></nav><main id="main"><header class="page-hero"><div class="container"><span class="eyebrow">HAWASSA POLYTECHNIC TECHNICAL COLLEGE</span><h1>Student <em>Registration</em></h1><p>Submit your details and program of interest.</p></div></header><section class="section-pad"><div class="container narrow"><div class="contact-form">
<h2>Registration form</h2><?php if($success):?><div class="alert alert-success">Registration saved. Contact the college to confirm official admission requirements.</div><?php endif;?>
<?php if($errors):?><div class="alert alert-danger"><ul><?php foreach($errors as $x):?><li><?=e($x)?></li><?php endforeach;?></ul></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="row g-3">
<div class="col-md-6"><label class="form-label">Full name</label><input class="form-control" name="full_name" maxlength="120" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" maxlength="190" required></div>
<div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" maxlength="30" required></div>
<div class="col-md-6"><label class="form-label">Program</label><select class="form-select" name="program" required><option value="">Choose program</option><?php foreach($programs as $x):?><option><?=e($x)?></option><?php endforeach;?></select></div>
<div class="col-12"><label class="form-label">Education level</label><select class="form-select" name="education_level" required><option value="">Choose level</option><?php foreach($levels as $x):?><option><?=e($x)?></option><?php endforeach;?></select></div>
<div class="col-12"><label class="form-label">Additional information (optional)</label><textarea class="form-control" name="message" maxlength="3000" rows="4"></textarea></div>
<div class="col-12"><button class="btn btn-accent">Submit registration</button></div></div></form>
<p class="small text-secondary mt-3">Demonstration only; this is not an official admission application.</p>
</div></div></section></main><footer class="site-footer"><div class="container">© <?= date('Y') ?> HPTC</div></footer></body></html>