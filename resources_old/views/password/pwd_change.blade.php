@extends('layout.app')

@section('title') {{ isset($title)? $title : '' }} @endsection

@section('page-header')
<div class="page-header page-header-default">
    <div class="breadcrumb-line">
        <ul class="breadcrumb">
            <li><a href="{{ route('users.index')}}"><i class="icon-home2 position-left"></i> {{ isset($title)? $title : '' }}</a></li>
            <li class="active">{{ isset($tags)? $tags : '' }}</li>
        </ul>
    </div>
</div>
@endsection

@section('content')



<div class="panel panel-flat">

    <div class="panel-heading">
        <h5 class="panel-title">{{ isset($tags)? $tags : '' }}</h5>
        <div class="heading-elements">
            
        </div>
    </div>

    <div class="panel-body">

        <div class="text-center">
            @if (Session::has('warn'))
            <div class="text-warning">{{ Session::get('warn') }}</div>
            @endif
            @if (Session::has('suc'))
            <div class="text-success">{{ Session::get('suc') }}</div>
            @endif
        </div>

        <div class="row">
            <div class="col-sm-8">

                <form class="form-horizontal" action="" autocomplete="off" method="post">

                    @csrf

                    <div class="form-group">
                        <label class="control-label col-lg-3">Current Password</label>
                        <div class="col-lg-9">
                            <input type="password" name="current_password" id="cur_password" class="form-control"  placeholder="Current Password" value="">
                            @error('current_password') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-3">New Password</label>
                        <div class="col-lg-9">
                            <input type="password" name="new_password" id="new_password" class="form-control"  placeholder="New Password" value="">
                            @error('new_password') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-3">New Confirm Password</label>
                        <div class="col-lg-9">
                            <input type="password" name="new_confirm_password" id="conf_password" class="form-control"  placeholder="Confirm Password" value="">
                            @error('new_confirm_password') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-3"></label>
                        <div class="col-lg-9">
                            <input type="checkbox"  id="check"> Show Password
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
    //Passoword View 
    $(document).ready(function(){
        $('#check').click(function(){
            // alert($(this).is(':checked'));
            $(this).is(':checked') ? $('.form-control').attr('type', 'text') : $('.form-control').attr('type', 'password');
        });
    });
</script>
@endsection