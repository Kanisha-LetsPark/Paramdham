<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="base-url" content="{{ url('/') }}">
	<title>LetsPark | @yield('title')</title>

	<!-- Global stylesheets -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900" rel="stylesheet" type="text/css">
	<link href="{{ asset('assets/css/icons/icomoon/styles.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('assets/css/icons/fontawesome/styles.min.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('assets/css/core.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('assets/css/components.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ asset('assets/css/colors.css') }}" rel="stylesheet" type="text/css">
	<!-- /global stylesheets -->

	<link rel="shortcut icon" href="{{ asset('assets/images/favicon.jpg') }}" type="image/x-icon">

	<!-- Font awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

	<!-- custome style -->
	<link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" type="text/css">

	@yield('styles')


  <!-- Core JS files -->
	<script type="text/javascript" src="{{ asset('assets/js/plugins/loaders/pace.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/core/libraries/jquery.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/core/libraries/bootstrap.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/plugins/loaders/blockui.min.js') }}"></script>
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script type="text/javascript" src="{{ asset('assets/js/core/libraries/jquery_ui/interactions.min.js') }}"></script>
	<!-- Form Validation -->
	<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/validation/validate.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/selects/bootstrap_multiselect.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/inputs/touchspin.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/selects/select2.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/styling/switch.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/styling/switchery.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/styling/uniform.min.js') }}"></script>
  	<!-- End form_validation -->

	<!-- Date Picker -->
	<script type="text/javascript" src="{{ asset('assets/js/core/libraries/jquery_ui/widgets.min.js') }}"></script>


	<script type="text/javascript" src="{{ asset('assets/js/plugins/tables/datatables/datatables.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/selects/select2.min.js') }}"></script>
	
	<script type="text/javascript" src="{{ asset('assets/js/core/app.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/pages/form_select2.js') }}"></script>
  	<script type="text/javascript" src="{{ asset('assets/js/pages/datatables_advanced.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/pages/form_validation.js') }}"></script>

	<script type="text/javascript" src="{{ asset('assets/js/plugins/ui/ripple.min.js') }}"></script>

	<script src="{{ asset('assets/jquery.jeditable.min.js') }}"></script>

	<!-- Sweet alert -->
	<!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
	 
	<script src="{{ asset('assets/sweetalert.min.js') }}"></script>

	@if(session()->has('suc'))
		<script type="text/javascript">
			$(function () {

				swal({
					title: "",
					text: "{{ Session::get('suc') }}",
					icon: "success",
					timer: 2000,
					buttons: false
				})

			});
		</script>
	@endif

	@if(session()->has('warn'))
		<script type="text/javascript">
			$(function () {

				swal({
					icon:'warning',
					text: "{{ Session::get('warn') }}",
					type: 'Warning!',
					timer: 2000,
					buttons: false
				})
				
			});
		</script>
	@endif


	<script>
		$(function(){

			// Input submit disable
			$('input[type=submit]').click(function() {
				$(this).attr('disabled', 'disabled');
				$(this).val('Please wait...');
				$(this).parents('form').submit();
			});

			// Date from
			$(".from-date").datepicker({
				dateFormat: 'yy-mm-dd',
				changeMonth: true,
				changeYear: true,
				yearRange: "c-2:c",
			});

			// To date
			$(".to-date").datepicker({
				dateFormat: 'yy-mm-dd',
				changeMonth: true,
				changeYear: true,
				yearRange: "c-2:c",
				// minDate: '-3M',
				// maxDate: 'D',
			});

		});


		// Toggle the "active" class on button click
		function toggleActive(button) {
			// Remove "active" class from other buttons if needed
			const buttons = document.querySelectorAll('.btn');
			buttons.forEach(btn => btn.classList.remove('active'));

			// Add or toggle the "active" class on the clicked button
			button.classList.toggle('active');
		}


	</script>

  	@yield('scripts')


</head>

<body class="navbar-top">

  @include('layout.navbar')


	<!-- Page container -->
	<div class="page-container">

		<!-- Page content -->
		<div class="page-content">


      @include('layout.sidebar')


			<!-- Main content -->
			<div class="content-wrapper">

				<!-- Page header -->
				@yield('page-header')
				<!-- /page header -->


				<!-- Content area -->
				<div class="content">


          			@yield('content')
          

					<!-- Footer -->
					<div class="footer text-muted">
						&copy; {{ date('Y') }}. <a href="#">Web App</a> by <a href="#" target="_blank">LetsPark.in</a>
					</div>
					<!-- /footer -->

				</div>
				<!-- /content area -->

			</div>
			<!-- /main content -->

		</div>
		<!-- /page content -->

	</div>
	<!-- /page container -->



</body>
</html>
