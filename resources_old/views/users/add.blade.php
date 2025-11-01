@extends('layout.app')

@section('title') {{ isset($title)? $title : '' }} @endsection

@section('page-header')
<div class="page-header page-header-default">
    <div class="breadcrumb-line">
        <ul class="breadcrumb">
            <li><a href="{{ route('users.index')}}"><i class="icon-home2 position-left"></i> {{ isset($title)? $title : '' }}</a></li>
            <li class="active">{{ $tags }}</li>
        </ul>
    </div>
</div>
@endsection

@section('content')



<div class="panel panel-flat">

    @include('users.menu')

    <div class="panel-heading">
        <h5 class="panel-title">{{ isset($title)? $title : '' }} {{ $tags }}</h5>
        <div class="heading-elements">
            <!-- <a href="{{ route('users.index') }}" class="btn btn-md btn-warning">Back</a> -->
        </div>
    </div>

    <div class="panel-body">

        <div class="row">
            <div class="col-sm-8">

                <form class="form-horizontal" action="{{ isset($record->id)? route('users.update',['user' => $record->id]) : route('users.store') }}" method="post">

                    @csrf

                    @if(isset($record->id))
                    @method('put')
                    @endif

                    <div class="form-group">
                        <label class="control-label col-lg-2">Role</label>
                        <div class="col-lg-10">
                            <select name="roles" class="form-control" id="">
                                <option value="">--Role--</option>
                                @if(!empty($roles))
                                @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ (isset($userRole))? in_array($role->id, $userRole) ? 'selected' : '' : '' }}  {{ (old('roles') == $role->id)? 'selected' : '' }}>{{ $role->name }}</option>
                                @endforeach
                                @endif
                            </select>
                            @error('roles') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">Location</label>
                        <div class="col-lg-10">
                            @if(!empty($location))
                                <div class="row">
                                @foreach($location as $val)
                                    <div class="col-sm-4">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="location[]" value="{{ $val->id }}" 
                                            {{ (!empty($record->location) && in_array($val->id, (array)json_decode($record->location,true))) ? 'checked' : '' }}>
                                            {{ $val->name }}
                                        </label>
                                    </div>                                    
                                    </div>
                                @endforeach
                                </div>
                            @endif
                            @error('location') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>


                    <div class="form-group">
                        <label class="control-label col-lg-2">Name</label>
                        <div class="col-lg-10">
                            <input type="text" name="name" class="form-control" placeholder="Name" value="{{ isset($record->name)? $record->name: old('name') }}">
                            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">Username</label>
                        <div class="col-lg-10">
                            <input type="text" name="username" class="form-control" placeholder="Username" value="{{ isset($record->username)? $record->username : old('username') }}">
                            @error('username') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">Email</label>
                        <div class="col-lg-10">
                            <input type="email" name="email" class="form-control" placeholder="Email" value="{{ isset($record->email)? $record->email : old('email') }}">
                            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">Password</label>
                        <div class="col-lg-10">
                            @if(isset($record->email))
                            <input type="checkbox" id="isPwd" name="isPwd">
                            @endif
                            <input type="password" name="password" id="password" class="form-control" {{ isset($record->email)? 'disabled' : '' }} placeholder="Password" value="">
                            @error('password') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-sm btn-primary">{{ $tags }}</button>
                    </div>

                </form>
            </div>
        </div>
        

    </div>


</div>



@endsection

@section('scripts')
<script>
    $(window).load(function(){
      $('#isPwd').change(function(){
         $("#password").prop("disabled", !$(this).is(':checked'));
      });
    });
</script>
@endsection