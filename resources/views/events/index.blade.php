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
                <a href="{{ route('events.create') }}" class="btn btn-md btn-success">Create Form</a>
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
                        <th>ShortCode</th>
                        <th>EventName</th>
                        <th>Location</th>
                        <th>FormLink</th>
                        <th>Status</th>
                        <th>Archive</th>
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
        ajax: "{{ route('events.index') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'event_short_code', name: 'event_short_code'},
            {data: 'event_name', name: 'event_name'},
            {data: 'location_name', name: 'location_name'},
            {data: 'form_link', name: 'form_link'},
            {data: 'status', name: 'status' },
            {data: 'archive', name: 'archive' , orderable: false, searchable: false },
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
                        url: "{{ route('events.status') }}",
                        data: {id:ids},
                        success:function(res){
                            // console.log(res);
                            if(res['status'] == 1){
                                // Table refresh

                                table.draw();
                                
                                swal({
                                    title: "",
                                    text: status_,
                                    icon: "success",
                                    timer: 2000,
                                    buttons: false
                                })
                            } 
                            if(res['status'] == 0){
                                
                                swal({
                                    icon:'warning',
                                    text: "Oops something went wrong!",
                                    type: 'Warning!',
                                    timer: 2000,
                                    buttons: false
                                })

                            }
                        }
                    });

                }
            });
            
        } else {
            swal("Warning!", "Oops something went wrong..", "warning")
        }
        
    });

    // Event delegation to bind click event after DataTable is rendered
    $('#dataTable tbody').on('click', '.btn-copy', function () {
        var link = $(this).data('link');

        // Create a temporary input to copy the link
        var tempInput = $('<input>');
        $('body').append(tempInput);
        tempInput.val(link).select();
        document.execCommand('copy');
        tempInput.remove();

        // Change button text
        var button = $(this);
        var originalText = button.text();
        button.text('Link Copied!');

        swal({
            title: "",
            text: "Link Copied!",
            icon: "success",
            timer: 2000,
            buttons: false
        });

        // Reset after 2 seconds
        setTimeout(function () {
            button.text(originalText);
        }, 2000);
    });

  });
  
</script>




@endsection

