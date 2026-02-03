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
    <link rel="icon" href="{{asset('assets/images/favicon.ico')}}" type="image/x-icon">

    <!-- vendor css -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">

    <!-- loader-->
    <link href="{{asset('assets/css/pace.min.css')}}" rel="stylesheet"/>
    <script src="{{asset('assets/js/pace.min.js')}}"></script>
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

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{asset('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css')}}" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Material Design Iconic Font -->
    <link rel="stylesheet" href="{{asset('https://cdn.jsdelivr.net/npm/material-design-iconic-font@2.2.0/dist/css/material-design-iconic-font.min.css')}}">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="{{asset('https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css')}}">

    <!-- Tailwind CSS -->
    <link href="{{asset('https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css')}}" rel="stylesheet">

    <!-- Select2 CSS -->
    <link href="{{asset('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css')}}" rel="stylesheet" />

    <!-- Bootstrap Select CSS -->
    <link rel="stylesheet" href="{{asset('https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css')}}">

    <!-- SimpleBar CSS -->
    <link rel="stylesheet" href="{{asset('https://unpkg.com/simplebar@latest/dist/simplebar.min.css')}}" />

    <!-- intl-tel-input CSS -->
    <link rel="stylesheet" href="{{asset('https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css')}}" />

<style>
  .dropdown-menu-sm {
      min-width: auto;
      width: max-content;
      padding: 0.25rem 0;
  }
  .dropdown-menu-sm .dropdown-item {
      white-space: nowrap;
      padding: 0.25rem 0.75rem;
      font-size: 0.875rem;
  }

  #sidebar-wrapper {
      height: 100vh;           /* Hauteur totale de la fenêtre */
      overflow-y: auto;        /* Activer le scroll vertical */
      background-color: #f9f9f9;
  }

  .bootstrap-select .dropdown-toggle {
      background-color: rgb(221, 221, 235) !important;
      color: black !important;
  }

  .bootstrap-select .dropdown-menu li a {
      color: black !important;
      background-color: rgb(196, 196, 209) !important;
  }

  .rotate-icon {
      transition: transform 0.3s ease;
  }

  .rotate-icon.rotate {
      transform: rotate(180deg);
  }

  .alert-auto-close {
      position: relative;
      padding-right: 35px;
  }

  .close-alert {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      background: transparent;
      border: none;
      color: inherit;
      cursor: pointer;
      font-size: 1.2rem;
  }

  .template-debug {
      display: none !important;
  }

  .read-indicator {
      display: inline-block;
      width: 15px;
      height: 15px;
      border-radius: 50%;
      border: 2px solid #ccc;
      vertical-align: middle;
  }

  .read-indicator.unread {
      background-color: white;
  }

  .read-indicator.read {
      background-color: #28a745;
      border-color: #28a745;
  }

  .select-all-option {
      font-weight: bold;
      background-color: #f8f9fa;
      border-bottom: 1px solid #dee2e6;
  }

  /* Scroll indépendant pour sidebar et contenu */
  .pcoded-navbar .navbar-wrapper {
      height: 100vh;
      overflow-y: auto;
      overflow-x: hidden;
  }

  .pcoded-main-container {
      height: 100vh;
      overflow-y: auto;
      overflow-x: hidden;
  }

  /* Style des scrollbars pour webkit (Chrome, Safari, Edge) */
  .pcoded-navbar .navbar-wrapper::-webkit-scrollbar,
  .pcoded-main-container::-webkit-scrollbar {
      width: 6px;
  }

  .pcoded-navbar .navbar-wrapper::-webkit-scrollbar-track,
  .pcoded-main-container::-webkit-scrollbar-track {
      background: transparent;
  }

  .pcoded-navbar .navbar-wrapper::-webkit-scrollbar-thumb {
      background: rgba(0, 0, 0, 0.2);
      border-radius: 3px;
  }

  .pcoded-main-container::-webkit-scrollbar-thumb {
      background: rgba(0, 0, 0, 0.3);
      border-radius: 3px;
  }

  .pcoded-navbar .navbar-wrapper::-webkit-scrollbar-thumb:hover,
  .pcoded-main-container::-webkit-scrollbar-thumb:hover {
      background: rgba(0, 0, 0, 0.5);
  }
</style>

<!-- jQuery + DataTables JS -->
<script src="{{asset('https://code.jquery.com/jquery-3.7.1.min.js')}}"></script>
<script src="{{asset('https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js')}}"></script>

<!-- intl-tel-input JS -->
<script src="{{asset('https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js')}}"></script>

<!-- SimpleBar JS -->
<script src="{{asset('https://unpkg.com/simplebar@latest/dist/simplebar.min.js')}}"></script>

<!-- Bootstrap JS -->
<script src="{{asset('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js')}}"></script>

<!-- Bootstrap Select JS -->
<script src="{{asset('https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js')}}"></script>
</head>
