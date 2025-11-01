@extends('layout.app')

@section('title') {{ isset($title)? $title : '' }} @endsection

@section('page-header')
<div class="page-header page-header-default">
    <div class="breadcrumb-line">
        <ul class="breadcrumb">
            <li><a href="{{ route('permissions.index')}}"><i class="icon-home2 position-left"></i> {{ isset($title)? $title : '' }}</a></li>
            <li class="active">{{ $tags }}</li>
        </ul>
    </div>
</div>
@endsection

@section('content')



<div class="panel panel-flat">

    <div class="panel-heading">
        <h5 class="panel-title">{{ isset($title)? $title : '' }}</h5>
        <div class="heading-elements">
           
        </div>
    </div>

    <div class="panel-body">

        <div class="row">
            <div class="col-sm-6">

                <form class="form-horizontal" action="{{ route('setting.store') }}" enctype="multipart/form-data" method="post">

                    @csrf

                    <input type="hidden" name="old_logo" value="{{ isset($logos->logo)? $logos->logo : '' }}">

                    <fieldset class="content-group">

                        <legend class="text-bold">Upload Logo</legend>

                        <div class="form-group">
                            <!-- <label class="control-label col-lg-4">Upload Logo:</label> -->
                            <div class="col-lg-6">
                                <input type="file" name="logo" class="form-control" id="">
                                @error('logo') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-lg-6">
                                <button type="submit" class="btn btn-sm btn-primary">Upload</button>
                            </div>
                        </div>

                    </fieldset>

                </form>
            </div>
            <div class="col-sm-6 text-center" style="border-left: 1px dotted gray;">
                @if(isset($logos->logo))
                    <!-- <h6>Uploaded Logo</h6> -->
                    <img src="{{ asset('logo/'.$logos->logo) }}" alt="Logo" style="max-width:100%;height:auto">
                @endif
                

            </div>
        </div>
        

    </div>


</div>



@endsection