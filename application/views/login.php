<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
<title><?php echo ('Login');?> | <?php echo $system_title;?></title>
<?php include 'includes.php';?>

<style>
/* Basic Reset & Body Styles */
body {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 20px;
}

/* Navbar Styles */
.navbar {
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.navbar-inner {
    padding: 0 20px;
}
.brand {
    color: white;
    font-weight: bold;
    font-size: 1.5rem;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    text-decoration: none;
}

/* Container for Login */
.container {
    max-width: 400px;
    width: 100%;
    margin: auto;
}

/* Login Box Styles */
.login-box {
    background: rgba(255,255,255,0.9);
    border-radius: 15px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    overflow: hidden;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    margin-top: 20px;
}
.box-header {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    color: #fff;
    padding: 25px 20px;
    text-align: center;
}
.box-header .title {
    font-size: 1.8rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.box-header .title i {
    font-size: 2rem;
}
.box-content {
    padding: 30px 25px;
}

/* Form Styles */
.control-group {
    margin-bottom: 20px;
}
label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    font-size: 0.95rem;
    color: #333;
}

/* Input Group Styles */
.input-group {
    display: flex;
    align-items: center;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
    transition: all 0.3s ease;
}
.input-group.focused {
    border-color: #6a11cb;
    box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.25);
}
.input-group input {
    flex: 1;
    border: none;
    padding: 12px 15px;
    font-size: 1rem;
    outline: none;
    background: transparent;
}
.input-group input::placeholder {
    color: #999;
    opacity: 1;
}
.input-group .icon {
    padding: 12px 15px;
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
}
#togglePassword {
    cursor: pointer;
}

/* Button Styles */
.btn {
    width: 100%;
    padding: 14px 20px;
    border: none;
    border-radius: 10px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}
.btn-success {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    color: #fff;
    box-shadow: 0 4px 15px rgba(106, 17, 203, 0.4);
}
.btn-success:hover {
    background: linear-gradient(135deg, #5a0fb8 0%, #1e66e0 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(106, 17, 203, 0.5);
}

/* Responsive */
@media(max-width: 480px) {
    .container {
        padding: 0 10px;
    }
    .box-header .title {
        font-size: 1.5rem;
    }
    .box-header .title i {
        font-size: 1.8rem;
    }
    .box-content {
        padding: 25px 20px;
    }
    .btn {
        padding: 12px 18px;
        font-size: 1rem;
    }
}

/* Modal Styles */
.modal {
    border-radius: 15px;
    overflow: hidden;
}
.modal-header {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    color: #fff;
    padding: 20px 25px;
    border-radius: 15px 15px 0 0 !important;
}
.modal-header h6 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}
.modal-body {
    padding: 25px;
}
.modal-body label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}
.modal-body input[type="email"],
.modal-body select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    background: #fff;
    font-size: 1rem;
    transition: all 0.3s ease;
}
.modal-body input[type="email"]:focus,
.modal-body select:focus {
    border-color: #6a11cb;
    box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.25);
    outline: none;
}
.btn-blue {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    color: #fff;
    padding: 12px 25px;
    border-radius: 10px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    width: 100%;
    font-size: 1rem;
    transition: all 0.3s ease;
}
.btn-blue:hover {
    background: linear-gradient(135deg, #5a0fb8 0%, #1e66e0 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(106, 17, 203, 0.4);
}
.modal-footer {
    background: #f8f9fa;
    padding: 15px 25px;
    border-radius: 0 0 15px 15px !important;
}
.btn {
    border-radius: 20px;
    padding: 8px 20px;
    font-size: 0.9rem;
}

/* Flash Messages */
.alert {
    border-radius: 10px;
    margin-bottom: 20px;
    padding: 15px 20px;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.alert-error {
    background: #ffebee;
    color: #c62828;
    border-left: 4px solid #f44336;
}
.alert-success {
    background: #e8f5e9;
    color: #2e7d32;
    border-left: 4px solid #4caf50;
}

/* Growl Notifications */
.growl-item {
    border-radius: 10px !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
}
.growl-title {
    font-weight: 600 !important;
}
</style>
</head>
<body>
<!-- Navbar -->
<div class="navbar navbar-top navbar-inverse">
<div class="navbar-inner">
<div class="container-fluid">
<a class="brand" href="<?php echo base_url();?>"><?php echo $system_name;?></a>
<ul class="nav pull-right">
<li class="dropdown">
<!-- Language Selector -->
<ul class="dropdown-menu">
<?php
$fields = $this->db->list_fields('language');
foreach ($fields as $field) {
    if($field == 'phrase_id' || $field == 'phrase') continue;
    ?>
    <li>
        <a href="<?php echo base_url();?>index.php?multilanguage/select_language/<?php echo $field;?>">
            <?php echo $field;?>
            <?php if($this->session->userdata('current_language') == $field):?>
                <i class="icon-ok"></i>
            <?php endif;?>
        </a>
    </li>
    <?php
}
?>
</ul>
<!-- Language Selector -->
</li>
</ul>
</div>
</div>
</div>

<!-- Main Container -->
<div class="container">
<div class="login-box">
<div class="box-header">
<h6 class="title"><?php echo ('Login Panel');?></h6>
</div>
<div class="box-content">
<!-- Logo or Title -->
<center>
<?php if(file_exists('uploads/logo.png')): ?>
<img src="<?php echo base_url();?>uploads/logo.png" style="height:80px;" />
<?php else: ?>
<h4 style="color: white; margin: 0;">Hospital Management System</h4>
<?php endif; ?>
</center>

<!-- Login Form -->
<?php echo form_open('login', array('class' => 'login-form')); ?>
<div class="control-group">
<label for="login_type"><?php echo ('Account Type');?></label>
<select class="validate[required]" name="login_type" style="width:100%;">
<option value=""><?php echo ('--- Select Account Type ---');?></option>
<option value="admin"><?php echo ('Admin');?></option>
<option value="doctor"><?php echo ('Doctor');?></option>
<option value="patient"><?php echo ('Patient');?></option>
<option value="nurse"><?php echo ('Nurse');?></option>
<option value="pharmacist"><?php echo ('Pharmacist');?></option>
<option value="laboratorist"><?php echo ('Laboratorist');?></option>
<option value="accountant"><?php echo ('Accountant');?></option>
</select>
</div>

<div class="control-group">
<label for="email"><?php echo ('Email');?></label>
<div class="input-group">
<span class="icon">
<i class="icon-envelope"></i>
</span>
<input type="text" name="email" id="email" placeholder="<?php echo ('Email');?>" required>
</div>
</div>

<div class="control-group">
<label for="password"><?php echo ('Password');?></label>
<div class="input-group">
<span class="icon">
<i class="icon-key"></i>
</span>
<input type="password" name="password" id="password" placeholder="<?php echo ('Password');?>" required>
<span id="togglePassword" style="cursor:pointer; padding:12px;">
<i class="icon-eye-open" id="eyeIcon"></i>
</span>
</div>
</div>

<!-- Password toggle script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        eyeIcon.className = type === 'password' ? 'icon-eye-open' : 'icon-eye-close';
    });
});
</script>

<!-- Submit Button -->
<div style="margin-top:20px;">
<button type="submit" class="btn btn-success"><?php echo ('Login');?></button>
</div>
<?php echo form_close(); ?>
</div>
</div>

<!-- Footer include -->
<?php include 'application/views/footer.php'; ?>
</div>
</div>

<!-- Password Reset Modal -->
<div id="modal-simple" class="modal hide fade">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
<h6 id="modal-tablesLabel"><?php echo ('Reset Password');?></h6>
</div>
<div class="modal-body">
<?php echo form_open('login/reset_password'); ?>
<select class="validate[required]" name="account_type" style="margin-bottom:10px; width:100%;">
<option value=""><?php echo ('Account Type');?></option>
<option value="admin"><?php echo ('Admin');?></option>
<option value="doctor"><?php echo ('Doctor');?></option>
<option value="patient"><?php echo ('Patient');?></option>
<option value="nurse"><?php echo ('Nurse');?></option>
<option value="pharmacist"><?php echo ('Pharmacist');?></option>
<option value="laboratorist"><?php echo ('Laboratorist');?></option>
<option value="accountant"><?php echo ('Accountant');?></option>
</select>
<input type="email" name="email" placeholder="<?php echo ('Email');?>" style="width:100%; margin-top:10px;"/>
<input type="submit" value="<?php echo ('Reset');?>" class="btn btn-blue" style="margin-top:10px; width:100%;"/>
<?php echo form_close(); ?>
</div>
<div class="modal-footer">
<button class="btn btn-default" data-dismiss="modal">Close</button>
</div>
</div>

<!-- Flash Messages -->
<?php if($this->session->flashdata('flash_message_error') != ""):?>
<script>
$(document).ready(function() {
    Growl.error({title:"<?php echo $this->session->flashdata('flash_message_error');?>",text:" "});
});
</script>
<?php endif;?>

<?php if($this->session->flashdata('flash_message_success') != ""):?>
<script>
$(document).ready(function() {
    Growl.success({title:"<?php echo $this->session->flashdata('flash_message_success');?>",text:" "});
    // Redirect after 2 seconds
    setTimeout(function() {
        window.location.href = "<?php echo base_url();?><?php echo $this->session->userdata('login_type');?>/dashboard";
    }, 2000);
});
</script>
<?php endif;?>

</body>
</html>