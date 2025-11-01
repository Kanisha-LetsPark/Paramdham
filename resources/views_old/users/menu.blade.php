<div class="btn-group btn-group-justified btn-menu">

    @can('user-list')
    <a href="{{ route('users.index') }}"  class="btn btn-lg {{ request()->routeIs('users.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Users</a>
    @endcan

    @can('user-add')
    <a href="{{ route('users.create') }}"  class="btn btn-lg {{ request()->routeIs('users.create')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Add User</a>
    @endcan

    @can('logs-activity')
    <a href="{{ route('logs.index') }}"  class="btn btn-lg {{ request()->routeIs('logs.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">User Activity</a>
    @endcan

    @can('role-list')
    <a href="{{ route('roles.index') }}"  class="btn btn-lg {{ request()->routeIs('roles.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Role</a>
    @endcan

    @can('perm-list')
    <a href="{{ route('permissions.index') }}"  class="btn btn-lg {{ request()->routeIs('permissions.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Permissions</a>
    @endcan
    

</div>
