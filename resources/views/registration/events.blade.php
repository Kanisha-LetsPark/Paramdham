@extends('layout.app')

@section('title') {{ isset($title)? $title : '' }} @endsection

@section('page-header')
<div class="page-header page-header-default">
    <div class="breadcrumb-line">
        <ul class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="icon-home2 position-left"></i> Dashboard</a></li>
            <li class="active">{{ $tags }}</li>
        </ul>
    </div>
</div>
@endsection

@section('content')

    <div class="panel panel-flat">

        <div class="panel-heading">
            <h5 class="panel-title">{{ $tags }}</h5>
            <div class="heading-elements">
                
            </div>
        </div>

        <div class="panel-body">

            <div class="row">

                @if(!empty($events))
                @foreach($events as $e)
                <div class="col-sm-4 col-md-4 col-lg-4 col-6">
                  <div class="list-group" style="padding: 0 !important;">
                        <a href="{{ route('spot_reg_form',['event' => $e->event_id]) }}" class="list-group-item event-link">
                            <h4 class="list-group-item-heading text-secondary">{{ $e->event_name }}</h4>
                            <p class="list-group-item-text">{{ $e->location }}</p>
                        </a>
                    </div>
                </div>
                @endforeach
                @endif

            </div>


        </div>



   
    </div>


@endsection

@section('scripts')


@endsection

