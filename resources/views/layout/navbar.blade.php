	<!-- Main navbar -->
	<div class="navbar navbar-inverse navbar-fixed-top bg-indigo">
		<div class="navbar-header">
			<a class="navbar-brand" href="#">
				<!-- <img src="" alt=""> -->
			</a>

			<ul class="nav navbar-nav visible-xs-block">
				<li><a data-toggle="collapse" data-target="#navbar-mobile"><i class="icon-tree5"></i></a></li>
				<li><a class="sidebar-mobile-main-toggle"><i class="icon-paragraph-justify3"></i></a></li>
			</ul>
		</div>

		<div class="navbar-collapse collapse" id="navbar-mobile">

			<ul class="nav navbar-nav">
				<li><a class="sidebar-control sidebar-main-toggle hidden-xs"><i class="icon-paragraph-justify3"></i></a></li>
			</ul>
			<ul class="nav navbar-nav">
			<input type="text" id="globalSearch" 
				class="form-control" 
				placeholder="Search by Name/ Reg Id/ Mobile No...." 
				autocomplete="off" style="width:500px;color:white;" >
			<div id="searchResults" >
			</div>
			</ul>
			<div class="navbar-right">

				@can('spot-register')
				<ul class="nav navbar-nav">
					<li class="dropdown">
						<a class="dropdown-toggle"  href="{{ route('spot_reg_event') }}" ><i class="fa fa-pencil-square-o" style="font-size: 16px;font-weight: bold;" title="Spot Register"></i></a>
						<span class="visible-xs-inline-block position-right">Spot Register</span>
					</li>
				</ul>
				@endcan
				
				<ul class="nav navbar-nav">	

					<li class="dropdown">

						<a href="#" class="dropdown-toggle" data-toggle="dropdown">
							<i class="fa fa-cog" style="font-size: 16px;font-weight: bold;" title="Settings"></i>
							<span class="visible-xs-inline-block position-right">Setting</span>
						</a>

						<div class="dropdown-menu dropdown-content">

							<ul class="media-list dropdown-content-body width-350">

								@can('change-password')
								<li class="media">
									<div class="media-body">
										<a href="{{ route('pwd.index') }}" ><i class="fa fa-key icon-color" style="font-size: 16px;font-weight: bold;"></i> Change Password</a>
									</div>
								</li>
								@endcan

								@can('change-logo')
								<li class="media">
									<div class="media-body">
										<a href="{{ route('setting.index') }}" ><i class="fa fa-user-circle icon-color" style="font-size: 16px;font-weight: bold;"></i> Change Logo</a>
									</div>
								</li>
								@endcan

								@can('admin-setting')
								<li class="media">
									<div class="media-body">
										<a href="{{ route('leads.index') }}" ><i class="fa fa-user icon-color" style="font-size: 16px;font-weight: bold;"></i> Admin Settings</a>
									</div>
								</li>
								@endcan

							</ul>
						</div>
					</li>

				</ul>


				<ul class="nav navbar-nav">	

					<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown">
							Hi! {{ session('LetLogAdmin.uName') }}
							<span class="visible-xs-inline-block position-right">Logout</span>
						</a>

						<div class="dropdown-menu dropdown-content">

							<ul class="media-list dropdown-content-body width-350">

								<li class="media">
									<div class="media-body">
										<a href="{{ route('logout') }}" onclick="return confirm('Are you sure to logout?')"><i class="fa fa-sign-out icon-color" style="font-size: 16px;font-weight: bold;"></i> Logout</a>
									</div>
								</li>

							</ul>
						</div>
					</li>

				</ul>

			</div>

		</div>
	</div>
	<!-- /main navbar -->