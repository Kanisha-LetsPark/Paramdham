<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>LetsPark | Login</title>

	<!-- Global stylesheets -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900" rel="stylesheet" type="text/css">
	<link href="{{ asset('assets/css/icons/icomoon/styles.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('assets/css/core.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('assets/css/components.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('assets/css/colors.css') }}" rel="stylesheet" type="text/css">
	<!-- /global stylesheets -->

	<link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">

	<!-- Core JS files -->
	<script type="text/javascript" src="{{ asset('assets/js/plugins/loaders/pace.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/core/libraries/jquery.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/core/libraries/bootstrap.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/plugins/loaders/blockui.min.js') }}"></script>
	<!-- /core JS files -->


	<!-- Theme JS files -->
	<script type="text/javascript" src="{{ asset('assets/js/core/app.js') }}"></script>

	<script type="text/javascript" src="{{ asset('assets/js/plugins/ui/ripple.min.js') }}"></script>
	<!-- /theme JS files -->

	<style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .login-page {
      display: flex;
      height: 100vh;
      overflow: hidden;
    }
    .logo-side {
      background: url('{{ asset("assets/images/logo1.png") }}') no-repeat center center;
      background-size: cover;
      width: 50%;
      display: none;
    }
    .form-side {
      width: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .login-form {
      width: 100%;
      max-width: 400px;
    }
    @media (min-width: 768px) {
      .logo-side {
        display: block;
      }
      .form-side {
        width: 50%;
      }
    }
  </style>
  

</head>



<body>


<div class="login-page">
    
	<div class="logo-side"></div>

    <div class="form-side">
			

		<!-- Simple login form -->
		<form class="login-form" action="{{ route('login') }}" method="post">

			@csrf

			<div class="text-center">
				<div style="display: flex;justify-content: center;">
					<img src="{{ asset('assets/images/login_icon.png') }}" alt="" class="img-responsive">
				</div>
				<h5 class="content-group">Login to your account <small class="display-block">Enter your credentials below</small></h5>
				@if(session('warn'))
				<div class="text-center text-danger">{{ session('warn') }}</div>
				@endif
				@if(session('suc'))
				<div class="text-center text-success">{{ session('suc') }}</div>
				@endif
			</div>

			<div class="form-group has-feedback has-feedback-left">
				<input type="text" name="email" class="form-control" placeholder="Username" value="{{ old('email') }}">
				<div class="form-control-feedback">
					<i class="icon-user text-muted"></i>
				</div>
				@error('email') <div class="text-danger">{{$message}}</div> @enderror
			</div>

			<div class="form-group has-feedback has-feedback-left">
				<input type="password" name="password" class="form-control" placeholder="Password">
				<div class="form-control-feedback">
					<i class="icon-lock2 text-muted"></i>
				</div>
				@error('password') <div class="text-danger">{{$message}}</div> @enderror
			</div>

			<div class="form-group">
				<button type="submit" class="btn bg-pink-400 btn-block">Sign in <i class="icon-circle-right2 position-right"></i></button>
			</div>


		</form>


		<div class="footer text-muted text-center">
			&copy; {{ date('Y') }}. <a href="#">Powered</a> by <a href="https://www.letspark.in/" target="_blank">LetsPark.in</a>
		</div>

    </div>

</div>


</body>
</html>

