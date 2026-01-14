<!DOCTYPE html>
<html lang="en">

<head>

	<title>Flat Able - Premium Admin Template by Phoenixcoded</title>
	<!-- HTML5 Shim and Respond.js IE11 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 11]>
		<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
		<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
		<![endif]-->
	<!-- Meta -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="description" content="" />
	<meta name="keywords" content="">
	<meta name="author" content="Phoenixcoded" />
	<!-- Favicon icon -->
	<link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">

	<!-- vendor css -->
	<link rel="stylesheet" href="assets/css/style.css">




</head>


<!-- [ auth-signin ] start -->
<div class="auth-wrapper">
	<div class="auth-content text-center">
		<img src="assets/images/logo.png" alt="" class="img-fluid mb-4">
		<div class="card borderless">
			<div class="row align-items-center ">
				<div class="col-md-12">
					<div class="card-body">
						<h4 class="mb-3 f-w-400">Unité Spéciale</h4>
						<hr>
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
						<div class="form-group mb-3">
							<input type="email" name="email" class="form-control input-shadow @error('email') is-invalid @enderror" value="{{old('email')}}" id="email" placeholder="Entrer nom d'utilisation">
                                @error('email')
                                    <small id="email" class="form-text text-dark">{{ $message }}</small>
                                @enderror
						</div>
						<div class="form-group mb-4">
							<input type="password" name="password" class="form-control input-shadow" required autocomplete="current-password" placeholder="Entrer le mot de passe" id="Password">

						</div>
						<div class="custom-control custom-checkbox text-left mb-4 mt-2">
                                <input type="checkbox" id="remember_me" name="remember" />
                                <label for="remember_me">Remember me</label>
						</div>

						<button class="btn btn-block btn-primary mb-4">Signin</button>
                        </form>
						<hr>
                            <div class="text-end">
                                <div class="form-group mb-2">
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="text-muted f-w-400">
                                            {{ __('Forgot your password?') }}
                                        </a>
                                    @endif
                                </div>

                                <p class="mb-0 text-muted">
                                    Don’t have an account?
                                    <a href="auth-signup.html" class="f-w-400">Signup</a>
                                </p>
                            </div>
                    		<div class="form-row mt-4">
                                <div class="form-group mb-0 col-6">
                                <a href="https://www.facebook.com/gendbf/?locale=fr_FR" target="_blank" class="btn btn-light btn-block">
                                    <i class="fa fa-facebook-square"></i> Facebook
                                </a>
                                </div>
                                    <div class="form-group mb-0 col-6 text-right">
                                    <button type="button" class="btn btn-light btn-block"><i class="fa fa-twitter-square"></i> Twitter</button>
                                    </div>
                            </div>
					</div>
                    <div class="card-footer text-center py-3">
                        <p class="text-warning mb-0">GENDARMERIE NATIONALE {{-- <a href="register.html"> Sign Up here</a>--}}</p>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- [ auth-signin ] end -->

<!-- Required Js -->
<script src="assets/js/vendor-all.min.js"></script>
<script src="assets/js/plugins/bootstrap.min.js"></script>

<script src="assets/js/pcoded.min.js"></script>



</body>

</html>
