@extends('layout.app')

@section('title') {{ isset($title)? $title : '' }} @endsection

@section('page-header')
<div class="page-header page-header-default">
    <div class="breadcrumb-line">
        <ul class="breadcrumb">
            <li><a href="{{ route('genders.index')}}"><i class="icon-home2 position-left"></i> {{ isset($title)? $title : '' }}</a></li>
            <li class="active">{{ $tags }}</li>
        </ul>
    </div>
</div>
@endsection

@section('content')



<div class="panel panel-flat">

    @include('setting.menu')

    <div class="panel-heading">
        <h5 class="panel-title">{{ isset($title)? $title : '' }} {{ $tags }}</h5>
        <div class="heading-elements">
            <a href="{{ route('genders.index') }}" class="btn btn-md btn-warning">Back</a>
        </div>
    </div>

    <div class="panel-body">

        <div class="row">
            <div class="col-sm-8">

                <form class="form-horizontal" action="{{ isset($record->id)? route('genders.update',['gender' => $record->id]) : route('genders.store') }}" method="post">

                    @csrf

                    @if(isset($record->id))
                    @method('put')
                    @endif

                    <div class="form-group">
                        <label class="control-label col-lg-2">Name</label>
                        <div class="col-lg-10">
                            <input type="text" name="name" class="form-control" placeholder="Name" value="{{ isset($record->name)? $record->name: old('name') }}">
                            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">ColorCode</label>
                        <div class="col-lg-10">
                            <input type="color" name="color_code" class="form-control" placeholder="Color Code" value="{{ isset($record->color_code)? $record->color_code : old('color_code') }}">
                            @error('color_code') <div class="text-danger">{{ $message }}</div> @enderror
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