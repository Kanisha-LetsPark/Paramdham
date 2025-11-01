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
                @can('perm-add')
                <a href="{{ route('permissions.create') }}" class="btn btn-md btn-success">Add</a>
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
                        <th>Name</th>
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
        lengthMenu: [10, 25, 50, 75, 100 ],
        processing: true,
        serverSide: true,
        ajax: "{{ route('permissions.index') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'name', name: 'name'},
            {data: 'description', name: 'description'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });

    

  });

</script>

@endsection

