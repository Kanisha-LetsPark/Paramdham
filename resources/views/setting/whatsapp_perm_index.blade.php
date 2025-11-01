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

        @include('setting.menu')

        <div class="panel-heading">
            <h5 class="panel-title">{{ $tags }}</h5>
            <div class="heading-elements">
                <a href="{{ route('whatsapps.create') }}" class="btn btn-md btn-success">Add</a>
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

                <table id="dataTable"  class="table table-sm table-bordered">

                    <thead>
                        <th>#</th>
                        <th>Template Name</th>
                        <th>Status</th>
                        <th>Description</th>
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

    var table = $('#dataTable').DataTable({
        lengthMenu: [25, 50, 75, 100 ],
        processing: true,
        serverSide: true,
        ajax: "{{ route('whatsapps.index') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'template_name', name: 'template_name'},
            {data: 'status', name: 'status'},
            {data: 'description', name: 'description'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });

       // Onclic update user status
    $('table').on('click', '.status_[data-ids]', function (e){

        let ids = $(this).data('ids').split('-');

        let status_ = (ids[0] == 1)? "Inactivate" : "Activated";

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
                        url: "{{ route('whatsapps.status') }}",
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

