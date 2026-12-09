<!DOCTYPE html>
<html lang="en">
<head>
	<title>MRP</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<!-- <link rel="icon" type="image/png" href="img/logo.png"/> -->
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="login/vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/vendor/select2/select2.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login/css/util.css">
	<link rel="stylesheet" type="text/css" href="login/css/main.css">
<!--===============================================================================================-->
	<style type="text/css">
		.container-login100::before {
			content: "";
			display: block;
			position: absolute;
			z-index: -1;
			width: 100%;
			height: 100%;
			top: 0;
			left: 0;
			background: rgba(250, 250, 250, 0.7);
		}
	</style>
</head>
<body>
	<div class="limiter">
		<div class="container-login100" style="background-image:url('login/images/leoco.png');">
			<div class="wrap-login100 p-t-10 p-b-30" style="width:430px;">
				<div class="login100-form validate-form m-t-10" action='#' style="background-color:rgb(219, 223, 227, 0.5); border-radius:10px; border:1px solid rgb(158, 158, 158, 0.5);">
					<div class="login100-form-avatar" style="margin-top:15px;">
						<img src="login/images/logo.jpg" alt="AVATAR">
					</div>

					<span class="login100-form-title p-t-20 p-b-45" style="color:#4c5a69;">Material Resource Planning (MRP)</span>

					<div class="wrap-input100 validate-input m-b-10 m-l-35" style="width:85%;" data-validate = "Username is required">
						<input class="input100" type="text" name="username" id="user" placeholder="Username">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-user"></i>
						</span>
					</div>

					<div class="wrap-input100 validate-input m-b-10 m-l-35" style="width:85%;" data-validate = "Password is required">
						<input class="input100" type="password" name="pass" id="pass" placeholder="Password">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-lock"></i>
						</span>
					</div>

					<div class="alert alert-danger m-b-10 m-l-35" style="width:85%; display:none;" role="alert" id="altLogin" aria-label="Danger"></div>

					<div class="container-login100-form-btn p-t-10 m-l-35" style="width:85%; margin-bottom:10px;">
						<button class="login100-form-btn" onclick="logInProses()">
							Login
						</button>
					</div>

					<div class="text-center bottom-0" style="position:absolute; color:#4c5a69; font-size:15px; width:100%; left:0px;">
						More info : 
				        <b>
				          <a href="mailto:group@larasatijabar.com" style="color:#2c3a49; font-size:15px;">aeconsys.com</a>
				        </b>
					</div>
				</div>
			</div>
		</div>
	</div>

<!--===============================================================================================-->	
	<script src="login/vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="login/vendor/bootstrap/js/popper.js"></script>
	<script src="login/vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="login/vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="login/js/main.js"></script>

	<script type="text/javascript">
		function logInProses() {
			$('#altLogin').hide();
			var user = $('#user');
			var pass = $('#pass');
			var stat = true;

			if (user.val()=='') { user.parent().addClass('alert-validate'); stat = false; }
			if (pass.val()=='') { pass.parent().addClass('alert-validate'); stat = false; }

			if (stat) {
				$.ajax({
					type : 'POST',
					url  : 'login_get.php',
					dataType: 'JSON',
					data : {
						act : 'cek',
						user: user.val(),
						pass: window.btoa(pass.val())
					},
					success: function(result) {
						if (result.stat=='ok') { window.location.assign('index.php'); }
						else {
							user.val('');
							pass.val('');
							$('#altLogin').html(result.stat);
							$('#altLogin').show();
						}
					}
				});
			}
		}

		$(document).ready(function() {
			$('#user').keypress(function (e) { if(e.which == 13) { logInProses(); return false; } });
			$('#pass').keypress(function (e) { if(e.which == 13) { logInProses(); return false; } });
		});
	</script>

</body>
</html>