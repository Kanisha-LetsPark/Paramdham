			<!-- Main sidebar -->
			<div class="sidebar sidebar-main sidebar-default sidebar-fixed" >
				<div class="sidebar-content">

					<div class="sidebar_logo" style="padding:15px 10px;">
						<img src="{{ asset('logo') }}/{{ isset($side_bar_logo->logo )? $side_bar_logo->logo : '' }}" style="max-width:100%;height:auto;" alt="Logo">
					</div>

					<!-- Main navigation -->
					<div class="sidebar-category sidebar-category-visible">
						<div class="category-content no-padding">

							
							<ul class="navigation navigation-main navigation-accordion">
							
								<li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard')? 'active-side' : '' }}"><i class="fa fa-tachometer icon-color" title="Dashboard"></i> <span>Dashboard</span></a></li>
								
								<!-- users module-->
								@can('user-module')
								@can('user-list')
									<li><a href="{{ route('users.index') }}" class="legitRipple {{ request()->routeIs('users.index')? 'active-side' : '' }}"><i class="fa fa-users icon-color"  title="Users"></i> <span>Users</span></a></li>
								@endcan
								@endcan

								@can('Accomodations')
									<li><a href="{{ route('acc_report') }}" class="legitRipple {{ request()->routeIs('acc_report')? 'active-side' : '' }}"><i class="fa fa-building icon-color" title="Accomodations"></i> <span>Accomodations</span></a></li>
								@endcan

								@can('Approval')
									<li><a href="{{ route('approval.index') }}" class="legitRipple {{ request()->routeIs('approval.index')? 'active-side' : '' }}"><i class="fa fa-check-circle icon-color" title="Approval"></i> <span>Approval</span></a></li>
								@endcan

								@can('Check-In')
								<li><a href="{{ route('checkin.index') }}" class="legitRipple {{ request()->routeIs('checkin.index')? 'active-side' : '' }} "><i class="fa fa-sign-in icon-color" title="Check In/Out"></i> <span>Check In/Out</span></a></li>
								@endcan

								@can('event-setting')
									<li><a href="{{ route('events.index') }}" class="legitRipple {{ request()->routeIs('events.index')? 'active-side' : '' }}"><i class="fa fa-ticket icon-color" title="Events"></i> <span>Events</span></a></li>
								@endcan

								@can('Building')
								<li><a href="{{ route('building_main') }}" class="legitRipple {{ request()->routeIs('building_main')? 'active-side' : '' }}"><i class="fa fa-building icon-color" title="Building"></i> <span>Building</span></a></li>
								@endcan

								@can('View-Occupancy')
								<li><a href="{{ route('room_bed.index') }}" class="legitRipple {{ request()->routeIs('room_bed.index')? 'active-side' : '' }}"><i class="fa fa-bed icon-color" title="Occupancy"></i> <span>View Occupancy</span></a></li>
								@endcan
						

							</ul>
						</div>
					</div>
					<!-- /main navigation -->

				</div>
			</div>
			<!-- /main sidebar -->