@extends('layout.app')

@section('title', 'Archived Visitors')

@section('content')
<div class="panel panel-flat">
    <div class="panel-heading">
        <h5 class="panel-title">All Visitors</h5>
    </div>


    <div class="panel-body">
         <div class="row mb-3">
            <div class="col-md-4">
                <select id="eventFilter" class="form-control">
                    <option value="">-- All Events --</option>
                    @foreach($events as $event)
                        <option value="{{ $event->event_id }}">{{ $event->event_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="text-center" id="totals"></div>

        <div class="table-responsive">
            <table id="guestsTable" class="table table-bordered">
                <thead class="bg-head">
                    <tr>
                        <th>#</th>
                        <th>Reg ID</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Event Name</th>
                        <th>Event Code</th>
                        <th>Last Status</th>
                        <th>Details</th>
                    </tr>
                </thead>
            </table>
        </div>

    </div>
</div>
@endsection

@section('styles')
<link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
<style>
    .bg-head {
        background: #b09977;
        color: white;
        font-weight: bold;
    }

    .btn-info {
        background-color: #00BCD4;
        border-color: #00ACC1;
        color: #fff;
    }
</style>
@endsection

@section('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    var table = $('#guestsTable').DataTable({
        processing: true,
        serverSide: true,
        pageLength: 25,
        ajax: {
            url: "{{ route('archive.list') }}",
            data: function(d) {
                d.event_id = $('#eventFilter').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'reg_id', name: 'reg_id' },
            { data: 'name', name: 'name' },
            { data: 'mobile', name: 'mobile' },
            { data: 'event_name', name: 'event_name' },
            { data: 'event_short_code', name: 'event_short_code' },
            {
                data: 'status',
                name: 'status',
                render: function(data) {
                    switch(parseInt(data)) {
                        case 1: return 'Confirmed';
                        case 2: return 'Yet to Confirm';
                        case 3: return 'Cancelled';
                        case 4: return 'Allocated';
                        case 5: return 'Approved';
                        case 6: return 'CheckedIn';
                        case 7: return 'CheckedOut';
                        case 8: return 'Allocation Cancelled';
                        default: return 'Unknown';
                    }
                }
            },
            {
                data: 'reg_id',
                name: 'action',
                orderable: false,
                searchable: false,
                render: function(data) {
                    // return `<a href="/admin/archive/${data}" class="btn btn-sm btn-info"><i class="fa fa-eye"></i></a>`;
                    return `<a href="{{ route('archive.show', '') }}/${data}" class="btn btn-sm btn-info"><i class="fa fa-eye"></i></a>`;
                }
            }
        ],
        order: [[6, 'desc']]
    });

    $('#eventFilter').change(function() {
        table.ajax.reload();
    });
});
</script>
@endsection

