@extends('layout.app')

@section('title') {{ isset($title)? $title : '' }} @endsection

@section('page-header')
<!-- <div class="page-header page-header-default">
    <div class="breadcrumb-line">
        <ul class="breadcrumb">
            <li><a href="#"><i class="icon-home2 position-left"></i> Dashboard</a></li>
            <li class="active">{{ $tags }}</li>
        </ul>
    </div>
</div> -->
@endsection

@section('content')

    <div class="panel panel-flat">


        <div class="panel-heading">
            <h5 class="panel-title">{{ $tags }}</h5>
            <div class="heading-elements">
                <a href="{{ url()->previous() }}" class="btn btn-md btn-warning">Back</a>
            </div>
        </div>

        <div class="panel-body">

            <div class="table-responsive">

                <table id="dataTable"  class="my-table" style="width:100%;">

                    <thead class="bg-head">
                        <th>#</th>
                        <th>UserName</th>
                        <th>Action</th>
                        <th>Data</th>
                        <th>DateTime</th>
                    </thead>
                    <tbody>

                    </tbody>

                </table>

            </div>


        </div>



   
    </div>
    <!-- /highlighting rows and columns -->




@endsection

@section('styles')
<style>
    .photos-column {
        padding: 2px !important; 
    }
    .bg-head{
        background: #b09977;
        color:#fff;
        font-weight:bold;
    }
    th{
        text-align: center !important;
    }


</style>
@endsection

@section('scripts')

<script type="text/javascript">

    $(function () {

        const id = "{{ !empty($id)? $id : '0' }}";

        table(id);

        // Table
        function table(id){

            $('#dataTable').DataTable().destroy();

            var table = $('#dataTable').DataTable({
                lengthMenu: [50, 75, 100 ],
                processing: true,
                serverSide: true,
                // orderable: false,
                ajax: {
                    url: "{{ route('log_form') }}",
                    data: function(d) {
                        d.id = id;
                    },
                    // success: function(res){
                    //     console.log(res);
                    // }
                },
                order: [],
                columnDefs: [
                    { orderable: false, targets: 0 }  // Disable sorting for the first column (index 0)
                ],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    { data: 'user_name', name: 'user_name'},
                    { data: 'action', name: 'action'},
                    { data: 'data', name: 'data'},
                    { data: 'created_at', name: 'created_at'},
                ],

            });

            table.draw();

        }


    });



</script>


@endsection

