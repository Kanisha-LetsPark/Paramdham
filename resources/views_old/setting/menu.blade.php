<div class="btn-group btn-group-justified btn-menu" style="padding-bottom: 0px;">

    @can('lead-setting')
    <a href="{{ route('leads.index') }}"  class="btn btn-lg {{ request()->routeIs('leads.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Visitor Category</a>
    @endcan

    @can('location-setting')
    <a href="{{ route('locations.index') }}"  class="btn btn-lg {{ request()->routeIs('locations.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Locations</a>
    @endcan

    @can('input-field')
    <a href="{{ route('fields.index') }}"  class="btn btn-lg {{ request()->routeIs('fields.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Form Fields</a>
    @endcan
    
    <a href="{{ route('registertypes.index') }}"  class="btn btn-lg {{ request()->routeIs('registertypes.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Register For</a>

</div>

<div class="btn-group btn-group-justified btn-menu" style="padding-top: 0px;padding-bottom: 0px;">


<a href="{{ route('designations.index') }}"  class="btn btn-lg {{ request()->routeIs('designations.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Designation Sankul</a>

<a href="{{ route('tapsadhans.index') }}"  class="btn btn-lg {{ request()->routeIs('tapsadhans.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Tap Sadhana</a>

<a href="{{ route('zonecenters.index') }}"  class="btn btn-lg {{ request()->routeIs('zonecenters.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Zone & Center</a>

<a href="{{ route('sevaks.index') }}"  class="btn btn-lg {{ request()->routeIs('sevaks.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Types Of Seva</a>




</div>

<div class="btn-group btn-group-justified btn-menu" style="padding-top: 0px;padding-bottom: 0px;">

<a href="{{ route('genders.index') }}"  class="btn btn-lg {{ request()->routeIs('genders.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">Gender Category</a>

<a href="{{ route('whatsapps.index') }}"  class="btn btn-lg {{ request()->routeIs('whatsapps.index')? 'btn-employee-active' : 'btn-employee' }}" style="border-right: 1px solid white;">WhatsApp Msg</a>




</div>
