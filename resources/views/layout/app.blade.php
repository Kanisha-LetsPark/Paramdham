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
	
	<style>
        .highlight {
            background-color: yellow !important;
            transition: background 1s;
        }
		#searchResults{
			position:absolute; 
			background:#FFF; 
			z-index:999; 
			width:500px; 
			display:none; 
			max-height:200px; 
			overflow:auto;
			color:#1E88E5;
		}
		#globalSearch::placeholder {
			color: white;
			opacity: 1; /* ensure it doesn't look faded */
		}
		#searchResults .dropdown-item:last-child {
			border-bottom: none;
		}

		#searchResults .status-label {
			font-weight: 600;
		}
		.bg-cnf-today { background-color: #28a745; }
		.bg-cnf-yesterday { background-color: #00bb2c; }
			#searchResults .dropdown-item {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 6px 10px;
			font-size: 14px;
			border-bottom: 1px solid #f1f1f1;
		}
		.switch {
		position: relative;
		display: inline-block;
		width: 40px;
		height: 20px;
		}

		.switch input {
		opacity: 0;
		width: 0;
		height: 0;
		}

		.slider {
		position: absolute;
		cursor: pointer;
		top: 0; left: 0;
		right: 0; bottom: 0;
		background-color: #ccc;
		transition: .4s;
		border-radius: 20px;
		}

		.slider:before {
		position: absolute;
		content: "";
		height: 14px;
		width: 14px;
		left: 3px;
		bottom: 3px;
		background-color: white;
		transition: .4s;
		border-radius: 50%;
		}

		input:checked + .slider {
		background-color: #28a745;
		}

		input:checked + .slider:before {
		transform: translateX(20px);
		}

    </style>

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

			// To date
			$(".date_p").datepicker({
				dateFormat: 'yy-mm-dd',
				changeMonth: true,
				changeYear: true,
				minDate: 0,
			});
			$(".date_p").datepicker("setDate", new Date());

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
<script>
		$(document).ready(function () {
			let statuses = {
				1: { name: "Confirmed", color: "#28a745" },
				2: { name: "Yet to Confirm", color: "#ffc107" },
				3: { name: "Cancelled", color: "#ff0000" },
				4: { name: "Allocated", color: "#ff5e33" },
				5: { name: "Approved", color: "#77980a" },
				6: { name: "CheckedIn", color: "#038C8A" },
				7: { name: "CheckedOut", color: "#f45766" },
				8: { name: "Allocation Cancelled", color: "#ff0000" }
			};

			// $("#globalSearch").on("keyup", function () {
			// 	let query = $(this).val();

			// 	if (query.length < 2) {
			// 		$("#searchResults").hide();
			// 		return;
			// 	}

			// 	$.ajax({
			// 		url: "{{ route('accomodations.globalSearch') }}",
			// 		data: { q: query },
			// 		success: function (data) {
			// 			let resultsBox = $("#searchResults");
			// 			resultsBox.empty();

			// 			if (data.length > 0) {
			// 				data.forEach(item => {
			// 					let status = statuses[item.status] || { name: "Unknown", color: "#999" };

			// 					resultsBox.append(`
			// 						<div class="search-item" 
			// 							data-id="${item.id}" 
			// 							data-status="${item.status}" 
			// 							style="padding:6px; cursor:pointer; border-bottom:1px solid;">
										
			// 							<strong>${item.reg_id}</strong> - ${item.fname} ${item.lname}
			// 							<span style="float:right; color:${status.color}; font-weight:bold;">
			// 								${status.name}
			// 							</span>
			// 						</div>
			// 					`);
			// 				});
			// 				resultsBox.show();
			// 			} else {
			// 				resultsBox.hide();
			// 			}
			// 		}
			// 	});
			// });

			$('#globalSearch').on('keyup', function () {
				let query = $(this).val();

				if (query.length >= 2 || query.length === 0) {
					$.ajax({
						url: '{{ route("search_guest") }}',
						type: 'GET',
						data: { search: query },
						success: function (res) {
							let resultsDiv = $('#searchResults');
							resultsDiv.empty();

							if (res.status === 'success' && res.data.length > 0) {
								res.data.forEach(function (item) {
									resultsDiv.append(
										`<a href="javascript:void(0)" 
											class="dropdown-item search-item d-flex justify-content-between align-items-center" 
											data-id="${item.id}" 
											data-status="${item.status}" 
											data-regid="${item.reg_id}">
											<div>
												<strong>${item.fname} ${item.lname}</strong> (${item.reg_id})<br>
												<small>📞 ${item.mobile ? item.mobile : 'N/A'}</small>
											</div>
											<span class="status-label" style="color:${item.status_color}">${item.status}</span>
										</a>`
									);
								});
								resultsDiv.addClass('show');
							} else {
								resultsDiv.append(`<span class="dropdown-item text-muted">No results found</span>`);
								resultsDiv.addClass('show');
							}
						},
						error: function (xhr) {
							console.error('Search error:', xhr);
						}
					});
				} else {
					$('#searchResults').removeClass('show');
				}
			});

			// Hide when clicking outside
			$(document).on('click', function (e) {
				if (!$(e.target).closest('#searchResults, #globalSearch').length) {
					$('#searchResults').removeClass('show');
				}
			});

			// Close button click
			$(document).on('click', '#closeSearchResults', function () {
				$('#searchResults').removeClass('show');
			});

			// Handle click on search result item
			$(document).on("click", ".search-item", function () {
				let guestId = $(this).data("id");
				let statusId = $(this).data("status");

				$("#globalSearch").val('');
				
				$("#searchResults").removeClass('show');
				let redirectUrl = "{{ route('accomodation.redirect') }}";
				window.location.href = redirectUrl + "?guest_id=" + guestId + "&status=" + statusId;
			});

		});
		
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
