{{-- @include('layouts.head') --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <meta name="description" content=""/>
    <meta name="author" content=""/>
    <title>Dashtreme Admin </title>
    <!-- loader-->
    <link href="{{asset('assets/css/pace.min.css')}}" rel="stylesheet"/>
    <script src="{{asset('assets/js/pace.min.js')}}"></script>
    <!--favicon-->
    <link rel="icon" href="{{asset('assets/images/favicon.ico')}}" type="image/x-icon">
    <!-- Vector CSS -->
    <link href="{{asset('assets/plugins/vectormap/jquery-jvectormap-2.0.2.css')}}" rel="stylesheet"/>
    <!-- simplebar CSS-->
    <link href="{{asset('assets/plugins/simplebar/css/simplebar.css')}}" rel="stylesheet"/>
    <!-- Bootstrap core CSS-->
    <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet"/>
    <!-- animate CSS-->
    <link href="{{asset('assets/css/animate.css')}}" rel="stylesheet" type="text/css"/>
    <!-- Icons CSS-->
    <link href="{{asset('assets/css/icons.css')}}" rel="stylesheet" type="text/css"/>
    <!-- Sidebar CSS-->
    <link href="{{asset('assets/css/sidebar-menu.css')}}" rel="stylesheet"/>
    <!-- Custom Style-->
    <link href="{{asset('assets/css/app-style.css')}}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{asset('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css')}}" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <link href="{{asset('https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css')}}" rel="stylesheet">

    <!-- DataTables CSS -->
<link rel="stylesheet" href="{{asset('https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css')}}">

<!-- jQuery + DataTables JS -->
<script src="{{asset('https://code.jquery.com/jquery-3.7.1.min.js')}}"></script>
<script src="{{asset('https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js')}}"></script>

<!-- CSS -->
<link rel="stylesheet" href="{{asset('https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css')}}" />

<!-- JS -->
<script src="{{asset('https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js')}}"></script>

  </head>
<body class="bg-theme bg-theme1">

{{-- <div id="pageloader-overlay" class="visible incoming">
  <div class="loader-wrapper-outer">
    <div class="loader-wrapper-inner">
      <div class="loader"></div>
    </div>
  </div>
</div> --}}


<!-- start loader -->
   <div id="pageloader-overlay" class="visible incoming"><div class="loader-wrapper-outer"><div class="loader-wrapper-inner" ><div class="loader"></div></div></div></div>
   <!-- end loader -->



 <div class="loader-wrapper"><div class="lds-ring"><div></div><div></div><div></div><div></div></div></div>
	<div class="card card-authentication1 mx-auto my-5">
		<div class="card-body">
		 <div class="card-content p-2">

{{-- <div class="container my-5">
  <div class="card card-authentication1 mx-auto">
    <div class="card-body">
      <div class="card-content p-2"> --}}

        <div class="text-center">
        <img src="{{ asset('assets/images/unite.jpg') }}" alt="logo icon" class="mx-auto d-block" style="width: 60px; height: auto;">
        </div>

        <div class="card-title text-uppercase text-center py-3">Changement de mot de passe obligatoire</div>

        <form method="POST" action="{{ route('password.change') }}">
          @csrf

          <div class="form-group">
              <label for="current_password" class="sr-only">Mot de passe actuel</label>
              <div class="position-relative has-icon-right">
              <input id="current_password" type="password" class="form-control input-shadow" name="current_password" required placeholder="Mot de passe actuel">
              <div class="form-control-position">
                <i class="icon-lock"></i>
              </div>
            </div>
          </div>

          <div class="form-group">
              <label for="new_password" class="sr-only">Nouveau mot de passe</label>
              <div class="position-relative has-icon-right">
              <input id="new_password" type="password" class="form-control input-shadow" name="new_password" required placeholder="Nouveau mot de passe">
              <div class="form-control-position">
                <i class="icon-lock"></i>
              </div>
            </div>
          </div>

          <div class="form-group">
              <label for="new_password_confirmation" class="sr-only">Confirmer le mot de passe</label>
              <div class="position-relative has-icon-right">
            <input id="new_password_confirmation" type="password" class="form-control input-shadow" name="new_password_confirmation" required placeholder="Confirmer le mot de passe">
              <div class="form-control-position">
                <i class="icon-lock"></i>
              </div>
            </div>
          </div>

          <button type="submit" class="btn btn-light btn-block">Changer le mot de passe</button>
        </form>

        @if(session('status'))
          <div class="alert alert-success mt-3 text-center">
              {{ session('status') }}
          </div>
        @endif
      </div>
    </div>

    <div class="card-footer text-center py-3">
      <p class="text-warning mb-0">GENDARMERIE NATIONALE</p>
    </div>
  </div>
</div>
</body>
</html>
