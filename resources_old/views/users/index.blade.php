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

        @include('users.menu')

        <div class="panel-heading">
            <h5 class="panel-title">{{ $tags }}</h5>
            <div class="heading-elements">
                @can('user-add')
                <!-- <a href="{{ route('users.create') }}" class="btn btn-md btn-success">Add</a> -->
                @endcan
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

            <div class="table-responsive">

                <table id="dataTable"  class="table table-bordered">

                    <thead>
                        <th>#</th>
                        <th>Location</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Action</th>
                    </thead>
                    <tbody>

                    </tbody>

                </table>

            </div>


        </div>



   
    </div>
    <!-- /highlighting rows and columns -->




@endsection

@section('scripts')

<script type="text/javascript">

  $(function () {

    // Table
    var table = $('#dataTable').DataTable({
        lengthMenu: [10, 25, 50, 75, 100 ],
        processing: true,
        serverSide: true,
        ajax: "{{ route('users.index') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex'},
            { data: 'location_name', name: 'location_name'},
            { data: 'name', name: 'name'},
            { data: 'username', name: 'username'},
            { data: 'email', name: 'email'},
            { data: 'role_name', name: 'role_name'},
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });

    // Onclic update user status
    $('table').on('click', '.status_users[data-ids]', function (e){

        let ids = $(this).data('ids').split('-');

        let status_ = (ids[0] == 1)? "Account Inactivate" : "Account Activated";

        if(ids[1]){

            swal('Are you sure to '+status_+' ?',{
                buttons: {
                    cancel: true,
                    confirm: "Confirm",
                },
            }).then(function(result){
                if(result){

                    $.ajaxSetup({
                        headers:{
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type:"POST",
                        url: "{{ route('users.status') }}",
                        data: {id:ids},
                        success:function(res){
                            // console.log(res);
                            if(res['status'] == 1){
                                // Table refresh
                                table.draw();
                                swal("Success!", status_, "success")
                            } 
                            if(res['status'] == 0){
                                swal("Warning!", "Oops something went wrong..", "warning")
                            }
                        }
                    });

                }
            });
            
        } else {
            swal("Warning!", "Oops something went wrong..", "warning")
        }
        
    });

 

  });



</script>

@endsection

