@extends('layout.app')

@section('title') {{ isset($title)? $title : '' }} @endsection

@section('page-header')
<div class="page-header page-header-default">
    <div class="breadcrumb-line">
        <ul class="breadcrumb">
            <li><a href="{{ route('zonecenters.index')}}"><i class="icon-home2 position-left"></i> {{ isset($title)? $title : '' }}</a></li>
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
            <a href="{{ route('zonecenters.index') }}" class="btn btn-md btn-warning">Back</a>
        </div>
    </div>

    <div class="panel-body">

        <div class="row">
            <div class="col-sm-8">

                <form class="form-horizontal" action="{{ isset($record->id)? route('zonecenters.update',['zonecenter' => $record->id]) : route('zonecenters.store') }}" autocomplete="off" method="post">

                    @csrf

                    @if(isset($record->id))
                    @method('put')
                    @endif

                    <div class="form-group">
                        <label class="control-label col-lg-2">Zone</label>
                        <div class="col-lg-10">
                            <select name="zone" class="form-control" id="">
                                <option value="">Select Zone</option>
                                @if(!empty($zones))
                                @foreach($zones as $val)
                                <option value="{{ $val }}" {{ (!empty($record->zone)&& $record->zone == $val)? "selected" : old('center') }}>{{ $val }}</option>
                                @endforeach
                                @endif
                            </select>
                            @error('center') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">Center</label>
                        <div class="col-lg-10">
                            <input type="text" name="center" class="form-control" placeholder="Center" value="{{ isset($record->center)? $record->center : old('center') }}">
                            @error('center') <div class="text-danger">{{ $message }}</div> @enderror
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