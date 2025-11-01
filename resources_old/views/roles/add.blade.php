@extends('layout.app')

@section('title') {{ isset($title)? $title : '' }} @endsection

@section('page-header')
<div class="page-header page-header-default">
    <div class="breadcrumb-line">
        <ul class="breadcrumb">
            <li><a href="{{ route('roles.index')}}"><i class="icon-home2 position-left"></i> {{ isset($title)? $title : '' }}</a></li>
            <li class="active">{{ $tags }}</li>
        </ul>
    </div>
</div>
@endsection

@section('content')



<div class="panel panel-flat">

    <div class="panel-heading">
        <h5 class="panel-title">{{ isset($title)? $title : '' }} {{ $tags }}</h5>
        <div class="heading-elements">
            <a href="{{ route('roles.index') }}" class="btn btn-md btn-warning">Back</a>
        </div>
    </div>

    <div class="panel-body">

        <div class="row">
            <div class="col-sm-12">

                <form class="form-horizontal" action="{{ isset($role->id)? route('roles.update',['role' => $role->id]) : route('roles.store') }}" method="post">

                    @csrf

                    @if(isset($role->id))
                    @method('put')
                    @endif

                    <div class="form-group">
                        <label class="control-label col-lg-2">Name</label>
                        <div class="col-lg-10">
                            <input type="text" name="name" class="form-control" placeholder="Name" value="{{ isset($role->name)? $role->name: old('name') }}">
                            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">Permision</label>
                        <div class="col-lg-10">

                            <div class="row">
                                @foreach($permission as $val)
                                <div class="col-sm-3">
                                <label class="checkbox-inline">
                                    <input type="checkbox" name="permission[]" value="{{ $val->id }}"  {{ (isset($rolePermissions))? in_array($val->id, $rolePermissions) ? 'checked' : '' : '' }} > {{ $val->name }}  <span title="{{ $val->description }}"><i class="icon-info22"></i></span>
                                </label>
                                </div>
                                @endforeach
                            </div>
                            @error('permission') <div class="text-danger">{{ $message }}</div> @enderror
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