@extends('layout.app')

@section('title') {{ isset($title)? $title : '' }} @endsection

@section('page-header')
<div class="page-header page-header-default">
    <div class="breadcrumb-line">
        <ul class="breadcrumb">
            <li><a href="{{ route('registertypes.index')}}"><i class="icon-home2 position-left"></i> {{ isset($title)? $title : '' }}</a></li>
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
            <a href="{{ route('registertypes.index') }}" class="btn btn-md btn-warning">Back</a>
        </div>
    </div>

    <div class="panel-body">

        <div class="row">
            <div class="col-sm-8">

                <form class="form-horizontal" action="{{ isset($record->id)? route('registertypes.update',['registertype' => $record->id]) : route('registertypes.store') }}" autocomplete="off" method="post">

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

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-sm btn-primary">{{ $tags }}</button>
                    </div>

                </form>
            </div>
        </div>
        

    </div>


</div>



@endsection