@extends('layout.app')

@section('title') {{ $title ?? 'Accommodation Payments' }} @endsection

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="panel panel-flat">

    <div class="panel-heading d-flex justify-content-between align-items-center">
        <h5 class="panel-title">Accommodation Payments</h5>
    </div>

    <div class="panel-body">

        <!-- Filters Row -->
        <div class="row mb-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" id="startDate" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" id="endDate" class="form-control">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100 mb-1" id="filterBtn">FILTER</button>
                <button class="btn btn-secondary w-100" id="resetBtn">RESET</button>
            </div>
            <div class="col-md-3 text-end">
                <a id="exportBtn" href="{{ route('payments.export') }}" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Export Payments
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table id="accommodationTable" class="table table-bordered table-striped table-hover">
                <thead class="bg-head">
                    <tr>
                        <th>#</th>
                        <th>Guest Name</th>
                        <th>Event</th>
                        <th>Amount</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($accommodations as $key => $acc)
                    @php
                        $latestPayment = $acc->payments->first();
                    @endphp
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            {{ ($acc->fname ?? '') . ' ' . ($acc->lname ?? '') }}
                            @if(isset($acc->reg_id))
                                ({{ $acc->reg_id }})
                            @endif
                        </td>
                        <td>{{ $acc->eventSetting->event_name ?? '' }}</td>
                        <td>{{ $latestPayment->amount ?? '-' }}</td>
                        <td>{{ $acc->arrival_date }}</td>
                        <td>{{ $acc->departure_date }}</td>
                        <td>
                            @if($acc->payments->isNotEmpty())
                                @if($latestPayment->status === 'Refunded')
                                    <span class="refunded-tick" title="Refunded">&#10003;</span>
                                @else
                                    <a href="{{ route('payments.create', ['customer_id' => $acc->id, 'payment_id' => $latestPayment->id]) }}" class="btn btn-warning">Refund</a>
                                @endif
                            @else
                                <a href="{{ route('payments.create', ['customer_id' => $acc->id]) }}" class="btn btn-primary">Add Payment</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.bg-head { background: #b09977; color: #fff; font-weight: bold; text-align: center; }
th, td { text-align: center; vertical-align: middle !important; }
.refunded-tick { font-size: 25px; color: green; cursor: default; }
</style>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    var table = $('#accommodationTable').DataTable({
        pageLength: 50,
        lengthMenu: [10, 25, 50, 100],
        language: { search: "_INPUT_", searchPlaceholder: "Search..." },
        dom: '<"d-flex justify-content-between align-items-center"lf>rt<"d-flex justify-content-between align-items-center"ip>'
    });

    // Date filter
    $.fn.dataTable.ext.search.push(function(settings, data) {
        var start = $('#startDate').val();
        var end = $('#endDate').val();
        var checkIn = data[4]; 
        var checkOut = data[5]; 

        if ((start === "" || checkIn >= start) && (end === "" || checkOut <= end)) return true;
        return false;
    });

    $('#filterBtn').click(function() { table.draw(); });
    $('#resetBtn').click(function() { $('#startDate, #endDate').val(''); table.draw(); });

    // Update export link dynamically
    const exportBtn = document.getElementById('exportBtn');
    const startDateInput = document.getElementById('startDate');
    const endDateInput = document.getElementById('endDate');

    function updateExportLink() {
        const start = startDateInput.value;
        const end = endDateInput.value;
        let url = "{{ route('payments.export') }}";
        const params = new URLSearchParams();
        if(start) params.append('start', start);
        if(end) params.append('end', end);
        if(params.toString()) url += `?${params.toString()}`;
        exportBtn.href = url;
    }

    startDateInput.addEventListener('change', updateExportLink);
    endDateInput.addEventListener('change', updateExportLink);
    updateExportLink();
});
</script>
@endsection
