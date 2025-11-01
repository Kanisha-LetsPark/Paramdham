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

    <!-- ================= PANEL HEADING ================= -->
    <div class="panel-heading">
        <h5 class="panel-title">{{ $tags }}</h5>
        <div class="heading-elements">
            <div class="row">
                <div class="col-sm-5 col-12 text-right">
                    <!-- Toggle Filters Button -->
                    <button type="button" id="toggleFiltersBtn" class="btn btn-xs btn-outline">Show Filters</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= COLLAPSIBLE FILTERS ================= -->
    <div class="panel-body" id="filtersPanel" style="display: none; border-bottom:1px solid #ddd; margin-bottom:15px;">
        <!-- Filters Row -->
        <div class="row mb-2">
            <!-- Left Side: Date Filters -->
            <div class="col-md-7 col-12 mb-2">
                <div class="form-inline flex-wrap">
                    <div class="input-group mr-1 mb-1">
                        <span class="input-group-addon"><i class="icon-calendar"></i></span>
                        <select name="date_type" class="form-control">
                            <option value="" disabled>DateType</option>
                            <option value="REG">RegDate</option>
                            <option value="ARR" {{ (!empty($type) && $type == "ARR") ? "selected" : "" }}>ArrDate</option>
                            <option value="DEP" {{ (!empty($type) && $type == "DEP") ? "selected" : "" }}>DepDate</option>
                        </select>
                    </div>
                    <div class="input-group mr-1 mb-1">
                        <span class="input-group-addon"><i class="icon-calendar"></i></span>
                        <input type="text" name="from_date" class="form-control from-date" value="{{ $fdate ?? '' }}" placeholder="Select From Date">
                    </div>
                    <div class="input-group mr-1 mb-1">
                        <input type="time" name="from_time" class="form-control" placeholder="Select Time">
                    </div>
                    <div class="input-group mr-1 mb-1">
                        <span class="input-group-addon"><i class="icon-calendar"></i></span>
                        <input type="text" name="to_date" class="form-control to-date" value="{{ $tdate ?? '' }}" placeholder="Select To Date">
                    </div>
                    <div class="input-group mr-1 mb-1">
                        <input type="time" name="to_time" class="form-control" placeholder="Select Time">
                    </div>
                    <button type="button" id="dateSearch" onclick="toggleActive(this)" class="btn btn-xs btn-outline mr-1 mb-1">Search</button>
                    <button type="button" id="yesterday_" onclick="toggleActive(this)" class="btn btn-xs btn-outline mr-1 mb-1">Yesterday</button>
                    <button type="reset" onclick="resetEventSession()" class="btn btn-xs btn-outline mb-1">Reset</button>
                </div>
            </div>

            <!-- Right Side: Action Buttons -->
            <div class="col-md-5 col-12 mb-2 text-md-right">
                <div class="btn-group" role="group" aria-label="Button Group">
                    <button type="button" onclick="toggleActive(this)" class="btn btn-outline" id="statusModalOpen">Status</button>
                    <button type="button" onclick="toggleActive(this)" class="btn btn-outline" id="segregateModalOpen">Tag</button>
                    <button type="button" onclick="toggleActive(this)" class="btn btn-outline" id="bedModalOpen">Allocate</button>
                    <button type="button" onclick="toggleActive(this)" class="btn btn-outline" id="details">Details</button>
                    @can('delete_records')
                        <button type="button" onclick="toggleActive(this)" class="btn btn-outline" id="delete_remove">Delete</button>
                    @endcan
                </div>
            </div>
        </div>

        <!-- Dropdown Filters -->
        <div class="row mb-2">
            <div class="col-sm-12 mb-1">
                <div class="form-inline flex-wrap">
                    <div class="input-group mr-1 mb-1">
                        <select onchange="setEventSession({event_id:this.value})" class="form-control">
                            <option value="" selected>--Reg. Source--</option>
                            <option value="">ALL</option>
                            @if(!empty($events))
                                @foreach($events as $val)
                                    <option value="{{ $val->event_id }}" @if(session('selected_event_id') == $val->event_id) selected @endif>{{ $val->event_name }}</option>
                                @endforeach
                                <option value="EFORM" @if(session('selected_event_id') == 'EFORM') selected @endif>EFORM</option>
                                <option value="SPOT" @if(session('selected_event_id') == 'SPOT') selected @endif>SPOT</option>
                            @endif
                        </select>
                    </div>
                    <div class="input-group mr-1 mb-1">
                        <select onchange="setEventSession({gender:this.value})" class="form-control">
                            <option value="" selected>--Gender--</option>
                            <option value="">ALL</option>
                            <option value="Male" @if(session('selected_gender') == 'Male') selected @endif>Male</option>
                            <option value="Female" @if(session('selected_gender') == 'Female') selected @endif>Female</option>
                        </select>
                    </div>
                    <div class="input-group mr-1 mb-1">
                        <select onchange="setEventSession({leads:this.value})" class="form-control">
                            <option value="" selected>--Tag--</option>
                            <option value="">ALL</option>
                            @if(!empty($segregate))
                                @foreach($segregate as $val)
                                    <option value="{{ $val->id }}" @if(session('selected_leads') == $val->id) selected @endif style="background-color:{{ $val->color_code }};color:#fff;">{{ $val->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="input-group mr-1 mb-1">
                        <select onchange="setEventSession({status:this.value})" class="form-control">
                            <option value="" disabled selected>Status</option>
                            <option value="">ALL</option>
                            @if(!empty($status))
                                @foreach($status as $val)
                                    <option value="{{ $val['id'] }}" @if(session('selected_status') == $val['id']) selected @endif>{{ $val['name'] }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= TABLE ONLY IN PANEL BODY ================= -->
    <div class="panel-body">
        <div class="table-responsive mt-2">
            <div class="text-center" id="result_"></div>
            <div class="text-center" id="totals"></div>
            <table id="dataTable" class="my-table">
                <thead class="bg-head">
                    <th><input type="checkbox" id="select-rows"></th>
                    <th>#</th>
                    <th></th>
                    <th>Status</th>
                    <th>Tag</th>
                    <th>ESCode</th>
                    <th>RegId</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Age</th>
                    <th>City</th>
                    <th>Mobile</th>
                    <th>StayDays</th>
                    <th>Report By</th>
                    <th>Depart By</th>
                    <th>Association</th>
                    <th>RegDate</th>
                    <th>WA Status</th>
                    <th>Comments</th>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>
    <!-- /highlighting rows and columns -->


    <!-- Modal status -->
    <div id="statusModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Status</h4>
                </div>
                <div class="modal-body">
                    <select name="status" id="statusSelect" class="form-control">
                        <option value="" disabled selected>Select</option>
                        @if(!empty($status))
                        @foreach($status as $val)
                        @if(in_array($val['id'],[1,2,3]))
                        <option value="{{ $val['id'] }}">{{ $val['name'] }}</option>
                        @endif
                        @endforeach
                        @endif
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="submitStatus">Update</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal segregate -->
    <div id="segregateModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Tag Based on Leads</h4>
                </div>
                <div class="modal-body">
                    <select name="segregate" id="segregateSelect" class="form-control">
                        <option value="" disabled selected>Select</option>
                        @if(!empty($segregate))
                        @foreach($segregate as $val)
                        <option value="{{ $val->id }}" style="background-color:{{ $val->color_code }};color:#fff;">{{ $val->name }}</option>
                        @endforeach
                        @endif
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="submitSegregate">Update</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Allocate -->
    <div id="bedModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Bed Allocation</h4>
                </div>
                <div class="modal-body">
                    <label for="">Select Building Name:</label><br>
                    <div class="btn-group" role="group" aria-label="Button Group">
                        @if(!empty($buildings))
                        @foreach($buildings as $val)
                        <button type="button" class="btn btn-default selectBuild" data-ids="{{ $val->id }}">{{ $val->name }}</button>
                        @endforeach
                        @endif  
                    </div>
                
                    <div id="room-list"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="submitBed">Submit</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- WhatsApp Logs Modal -->
    <div class="modal fade" id="waLogsModal" tabindex="-1" role="dialog" aria-labelledby="waLogsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">WhatsApp Logs - <span id="waModalName"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="waLogsContent">
                Loading...
            </div>
            </div>
        </div>
    </div>

    <!-- Call Modal -->
    <div class="modal fade" id="callModal" tabindex="-1" role="dialog" aria-labelledby="callModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fa fa-phone"></i> Call Log - <span id="callModalName"></span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body" id="callModalContent">

                    <form id="callForm">
                        @csrf
                        <input type="hidden" name="guest_id" id="callGuestId">

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label><strong>To/From:</strong></label>
                                <input type="text" id="callTo" name="to_guest" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label><strong>Related To:</strong></label>
                                <input type="text" name="related_to" class="form-control" placeholder="e.g. Room Issue, Confirmation">
                            </div>
                            <div class="col-md-6">
                                <label><strong>Call Type:</strong></label>
                                <select name="call_type" id="callType" class="form-control">
                                    <option value="Outbound">Outbound</option>
                                    <option value="Inbound">Inbound</option>
                                    <option value="Missed">Missed</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label><strong>Call Start Time:</strong></label>
                                <input type="datetime-local" id="callStartTime" name="call_start_time" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label><strong>Duration (MM:SS):</strong></label>
                                <input type="text" name="call_duration" class="form-control" placeholder="e.g. 02:35">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label><strong>Description:</strong></label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Enter call details..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success btn-block">Save Call Log</button>
                    </form>

                    <hr>

                    <h6 class="text-primary mb-2">📜 Call History</h6>
                    <div id="callHistory" style="max-height:300px; overflow-y:auto;">
                        Loading...
                    </div>

                </div>
            </div>
        </div>
    </div>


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

    .my-table td {
        border: 0px solid #999 !important;
        border-bottom: 1px solid #999 !important;
        padding: 3px 6px !important;
    }

</style>
@endsection

@section('scripts')

<script type="text/javascript">


    // set event session
    function setEventSession(data) {

        // console.log(data);

        data['_token'] = '{{ csrf_token() }}';

        $.ajax({
            url: '{{ route("session_setting") }}', // Your route to set session
            type: 'POST',
            data: data,
            success: function(response) {
                if(response['status'] == 1){
                    // reload table
                    $('#dataTable').DataTable().ajax.reload(); 
                }
            },
            error: function(xhr) {
                console.error('Error updating session:', xhr);
                // Handle errors as needed
            }
        });
    }

    // reset session
    function resetEventSession() {

        $.ajax({
            url: '{{ route("session_reset") }}', // Your route to set session
            type: 'GET',
            success: function(response) {
                if(response['status'] == 1){
                    // reload table
                    // $('#dataTable').DataTable().ajax.reload(); 
                    window.location.reload();
                }
            },
            error: function(xhr) {
                console.error('Error updating session:', xhr);
                // Handle errors as needed
            }
        });
    }


    $(function () {

        // Sidebar close
        // $('.navbar-top').addClass('sidebar-xs');

        table(null,null,null);

        // date range
        $("#dateSearch").on('click', function () {

            if ($('#date_range').val() === '') {
                swal("Warning!", "Please choose date range", "warning");
                return;
            }

            // Retrieve the selected start and end dates
            let start = $('input[name=from_date]').val();
            let end = $('input[name=to_date]').val();
            let date_type = $('select[name=date_type]').val();

            if(start != '' && end != ''){

                // Table
                table(start,end,date_type);

                $('#result_').html('<span><b>Start Date:</b> '+start+'  -To-  <b>End Date:</b> '+end+'</span>')


            } else {

                swal("Warning!", "Please choose from date and to date than search", "warning")

            } 
            

        });


        // yesturday
        $('#yesterday_').on('click',function(){

            let cur_date = '<?= date('Y-m-d',strtotime('-1 days'))?>';

            let new_start = cur_date;
            let new_end = cur_date;

            let date_type = $('select[name=date_type]').val();
                
            // Table
            table(new_start,new_end,date_type);

            $('#result_').html('<span><b>Start Date:</b> '+new_start+'  -To-  <b>End Date:</b> '+new_end+'</span>')
            

        });

        // Table
        function table(start,end,date_type){

            // console.log(start,end,date_type);

            $('#dataTable').DataTable().destroy();

            var table = $('#dataTable').DataTable({
                // scrollY: '900px', 
                // scrollX: true,
                scrollCollapse: true,
                lengthMenu: [30, 50, 75, 100, 200],
                processing: true,
                serverSide: true,
                // orderable: false,
                ajax: {
                    url: "{{ route('acc_report') }}",
                    data: function(d) {
                        d.start_date = start;
                        d.end_date = end;
                        d.date_type = date_type;
                        d.guest_id = "{{ $guest_id ?? '' }}";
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
                    { data: 'rows', name: 'rows',orderable: false},
                    { data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    { data: 'exp', name: 'exp'},
                    { data: 'status', name: 'status'},
                    { data: 'segregate', name: 'segregate'},
                    { data: 'event_short_code', name: 'event_short_code'},
                    { data: 'regId', name: 'regId'},
                    { data: 'photo', name: 'photo'},
                    { data: 'name', name: 'name'},
                    { data: 'gender', name: 'gender'},
                    { data: 'age', name: 'age'},
                    { data: 'city', name: 'city'},
                    { data: 'mobile', name: 'mobile'},
                    { data: 'stay_days', name: 'stay_days'},
                    { data: 'arrival_date', name: 'arrival_date'},
                    { data: 'departure_date', name: 'departure_date'},
                    { data: 'association', name: 'association'},
                    { data: 'created_at', name: 'created_at'},
                    { data: 'wa_logs', name: 'wa_logs'},
                    { data: 'comments', name: 'comments', className: 'editable-name'},
                ],
                

                createdRow: function(row, data, dataIndex) {
                    $('td', row).eq(6).addClass('photos-column');
                    // $('td', row).eq(0).addClass('details-control');
                },

                footerCallback: function (row, data, start, end, display) {   

                    let totals = 0;

                    if(data.length > 0){

                        const datas = JSON.parse(data[0]['totals']);

                        totals = datas;
                    }


                    $('#totals').html(`<strong>Total: </strong><span>${totals}</span>`);


                },

                drawCallback: function( settings, starts, ends, max, total, pre ) { 
                    // Export
                    let total_rows = this.fnSettings().fnRecordsTotal();

                    if (total_rows > 0) {
                        // Build export button HTML
                        let exportBtn = `
                            <button type="button" id="exportBtn" class="btn btn-outline btn-warning btn-sm ml-1"
                                onclick="window.location.href='{{ route('acc_export') }}?dateType=${date_type}&fdate=${start}&tdate=${end}'">
                                <i class="icon-file-excel"></i> Export
                            </button>
                        `;

                        // Remove existing export button (to avoid duplicates)
                        $('#exportBtn').remove();

                        // Append after Delete button
                        $('#delete_remove').after(exportBtn);
                    } else {
                        // Remove export button if no data
                        $('#exportBtn').remove();
                    }

                    // row colors
                    var rows = table.rows().nodes(); // Get all rows
                    var lastRegId = null;
                    var toggle = false; // Alternates between true/false for bg color

                    // Loop through rows and compare regId
                    $(rows).each(function(index, row) {
                        
                        var currentRegIdHtml = table.cell(row, 6).data(); // Assuming regId is in the second column (index 1)

                        var currentRegIdMatch = currentRegIdHtml.match(/\d+/);
                        var currentRegId = currentRegIdMatch ? currentRegIdMatch[0] : null; // Extract the numeric part

                        // If regId changes, toggle background color
                        if (currentRegId !== lastRegId) {
                            toggle = !toggle; // Switch between true and false
                        }

                        // Apply the background color based on the toggle
                        if (toggle) {
                            $(row).css('background-color', '#f0f0f0'); // Apply grey color for even-like rows
                        } else {
                            $(row).css('background-color', '#ffffff'); // White for odd-like rows
                        }

                        // Set lastRegId to the current one for the next iteration
                        lastRegId = currentRegId;
                    });
                    //end color

                    // update comment
                    // Make cells in 'name' column editable using jEditable
                    $('.editable-name').editable(function(value, settings) {
                        var cell = table.cell(this); // Get the cell being edited
                        var rowData = table.row($(this).closest('tr')).data(); // Get the row data
                        var field = 'comments'; // Name of the field you are editing

                        // Send an AJAX request to save the updated data
                        $.ajax({
                            url: "{{ route('acc_comments') }}", // Replace with your actual update route
                            type: "POST",
                            data: {
                                "_token": "{{ csrf_token() }}", // Laravel CSRF token
                                id: rowData.id, // The unique ID for the row being edited
                                field: field,
                                value: value
                            },
                            success: function(response) {
                                // Optional: show a message or do something upon successful save
                                // console.log(response);
                            },
                            error: function(xhr) {
                                // Optional: handle any errors that occur during the save
                                console.log('Error occurred while updating');
                            }
                        });

                        // Return the new value to update the cell visually
                        return value;
                    }, {
                        type: 'text',
                        submit: 'save',
                        placeholder: 'Edit',
                        onblur: 'submit', // Auto-save on blur
                        cssclass: 'form-control' // Optional: add Bootstrap or custom styling to the input field
                    });
                    // End

                },

            });

            table.draw();

            // Status change request
            $('#users').change(function(){
                // console.log($('#users').val());
                table.draw();
            });


        }

        // Apply 'editable-name' class to all 'name' column cells
        $('#dataTable tbody').on('click', 'td.editable-name', function() {
            $(this).editable(); // Make it editable on click
        });


        // Expand table
        $('#dataTable tbody').on('click', 'td:nth-child(3)', function () {
            var table = $('#dataTable').DataTable();
            var tr = $(this).closest('tr');
            var row = table.row(tr);
            var icon = $(this).find('span > i');

            // console.log(row.data(),row);

            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
                icon.removeClass('icon-minus-circle2 text-danger').addClass('icon-user-plus text-success');
            } else {
                // Open this row
                // row.child(format(row.data())).show();
                format(row.data(),row);
                tr.addClass('shown');
                icon.removeClass('icon-user-plus text-success').addClass('icon-minus-circle2 text-danger');
            }
        });

        function format(d,row) {

            let html = '<div>Loading...</div>';

            // Fetch the data
            userData(d['id'], function(data) {
                
                if (data !== null) {
                    html = '<table class="my-table" style="background:#ededed;width:60%">';
                    html += `<tr style="background:#b09977;color:#fff;">
                                <th>Detail</th>
                                <th>Emerg_Contact</th>
                                <th>Relationship</th>
                                <th>Email</th>
                                <th>Marital</th>
                                <th>Education</th>
                                <th>Name_DLAW</th>
                                <th>Age_DLAW</th>
                                <th>Photo_DLAW</th>
                                <th>Mobile_DLAW</th>
                                <th>Name_MLAW</th>
                                <th>Age_MLAW</th>
                                <th>Photo_MLAW</th>
                                <th>Mobile_MLAW</th>
                                <th>Occupation</th>
                                <th>Reference</th>
                                <th>Association</th>
                                <th>Member</th>
                                <th>VisitPurpose</th>
                                <th>AgencyName</th>
                                <th>Duration</th>
                                <th>Address</th>
                                <th>Participated</th>
                                <th>Expected</th>
                                <th>SpecificLearn</th>
                                <th>Reg_For</th>
                                <th>Studied</th>
                                <th>Part_Sadhana</th>
                                <th>Goal_Sadhana</th>
                                <th>Designation</th>
                                <th>Zone_Center</th>
                                <th>Sanidhya_Before</th>
                                <th>Sangh_Name</th>
                                <th>Tap_Sadhana</th>
                                <th>SevaTypes</th>
                                <th>SevaSkills</th>
                                <th>SevaWhy</th>
                                <th>Logs</th>
                            </tr>`;
                    
                    data.forEach((item, index) => {
                        html += `<tr>
                                    <td><a href="{{ route('form_detail') }}?id=${item.id}"><i class="fa fa-info-circle"></i> Detail</a></td>
                                    <td>${item.emobile}</td>
                                    <td>${item.relationship}</td>
                                    <td>${item.email}</td>
                                    <td>${item.marital}</td>
                                    <td>${item.education}</td>
                                    <td>${item.name_dlaw}</td>
                                    <td>${item.age_dlaw}</td>
                                    <td><img src="${item.photo_dlaw}" alt='dlaw' class='img-responsive' style='max-width:50px;' /></td>
                                    <td>${item.mobile_dlaw}</td>
                                    <td>${item.name_inlaw}</td>
                                    <td>${item.age_mlaw}</td>
                                    <td><img src="${item.photo_inlaw}" alt='dlaw' class='img-responsive' style='max-width:50px;' /></td>
                                    <td>${item.mobile_inlaw}</td>
                                    <td>${item.occupation}</td>
                                    <td>${item.reference}</td>
                                    <td>${item.association}</td>
                                    <td>${item.member}</td>
                                    <td>${item.visit_purpose}</td>
                                    <td>${item.agency_name}</td>
                                    <td>${item.duration}</td>
                                    <td>${item.address},${item.address1},${item.city},${item.state},${item.zipcode}</td>
                                    <td>${item.participated}</td>
                                    <td>${item.expected}</td>
                                    <td>${item.specific_learn}</td>
                                    <td>${item.reg_type}</td>
                                    <td>${item.studied}</td>
                                    <td>${item.part_sadhana}</td>
                                    <td>${item.goal_sadhana}</td>
                                    <td>${item.designation}</td>
                                    <td>${item.zone_center}</td>
                                    <td>${item.sanidhya_before}</td>
                                    <td>${item.sangh_name}</td>
                                    <td>${item.tap_sadhana}</td>
                                    <td>${item.seva_types}</td>
                                    <td>${item.seva_skills}</td>
                                    <td>${item.seva_why}</td>
                                    <td><a href="{{ route('log_form') }}?id=${item.id}"><i class="fa fa-history"></i> Logs</a></td>
                                </tr>`;
                    });

                    html += '</table>';
                } else {
                    html = '<div>Data Not Found</div>';
                }

                // Update the row with the fetched data
                row.child(html).show();
                // return html;
            });

            row.child(html).show();
        }

        function userData(id, callback) {
            // console.log(id);
            $.get(`{{ route('acc_data') }}`, { id: id }, function(res) {
                // console.log(id,res);
                if (res['status'] == 1) {
                    callback(res['data']);
                } else {
                    callback(null);
                }
            });
        }
        // end

        // Handle click on "select all" control
        $('#select-rows').on('click', function() {
            const table = $('#dataTable').DataTable();
            const rows = table.rows({ 'search': 'applied' }).nodes();
            $('input[type="checkbox"]', rows).prop('checked', this.checked);
        });

        // Handle click on individual checkboxes
        $('#dataTable tbody').on('click', 'input.row-checkbox', function() {
            if (!this.checked) {
                var el = $('#select-rows').get(0);
                if (el && el.checked && ('indeterminate' in el)) {
                    el.indeterminate = true;
                }
            }
        });

    

        // status modal
        $('#statusModalOpen').on('click',function(){
            var selectedRow = $('.row-checkbox:checked'); 
            if (selectedRow.length === 0) {
                swal({
                    icon:'warning',
                    text: "Select atleast one record!",
                    type: 'Warning!',
                    timer: 2000,
                    buttons: false
                });
                return;
            } 
            $('select[name=status]').val('');
            $('#statusModal').modal('show');

        });

        $('#submitStatus').on('click', function() {

            // Get the selected status ID
            const statusId = $('#statusSelect').val();
            if(statusId === "" || statusId === null){
                swal({
                    icon:'warning',
                    text: "Select status",
                    type: 'Warning!',
                    timer: 2000,
                    buttons: false
                });
                return;
            }
            // End

            // Collect the IDs of the selected rows
            var selectedIds = [];
            $('.row-checkbox:checked').each(function() {
                const rowId = $(this).val(); // Get the ID from the hidden column
                selectedIds.push(rowId);
            });

            if(selectedIds.length == 0){
                swal({
                    icon:'warning',
                    text: "Select atleast one record!",
                    type: 'Warning!',
                    timer: 2000,
                    buttons: false
                });
                return;
            }
            // end

            $(this).prop('disabled', true).text('Updating...');
                
            // AJAX request to submit the selected status
            $.ajax({
                url: '{{ route("acc_status_update") }}', // Replace with your endpoint URL
                type: 'POST',
                data: {
                    status: statusId,
                    rowId: selectedIds,
                    _token: '{{ csrf_token() }}' 
                },
                success: function(response) {
                    if(response['status'] == 1){

                        // reload table
                        $('#dataTable').DataTable().ajax.reload(); 

                        // hide modal
                        $('#statusModal').modal('hide');

                        swal({
                            title: "",
                            text: response['message'],
                            icon: "success",
                            timer: 2000,
                            buttons: false
                        });
                        
                    } else {
                        swal({
                            icon:'warning',
                            text: response['message'],
                            type: 'Warning!',
                            timer: 2000,
                            buttons: false
                        });
                        return;
                    }
                },
                error: function(xhr) {
                    // Handle error response
                    console.error('Error updating status:', xhr.responseText);
                },
                complete: function() {
                    // Re-enable the button after the request is complete
                    $('#submitStatus').prop('disabled', false).text('Update');
                }
            });
        
        });
        // end


        // segregate modal
        $('#segregateModalOpen').on('click',function(){
            var selectedRow = $('.row-checkbox:checked'); 
            if (selectedRow.length === 0) {
                swal({
                    icon:'warning',
                    text: "Select atleast one record!",
                    type: 'Warning!',
                    timer: 2000,
                    buttons: false
                });
                return;
            } 
            $('select[name=segregate]').val('');
            $('#segregateModal').modal('show');

        });

        $('#submitSegregate').on('click', function() {

            // Get the selected status ID
            const statusId = $('#segregateSelect').val();
            if(statusId === "" || statusId === null){
                swal({
                    icon:'warning',
                    text: "Select segregation leads",
                    type: 'Warning!',
                    timer: 2000,
                    buttons: false
                });
                return;
            }
            // End

            // Collect the IDs of the selected rows
            var selectedIds = [];
            $('.row-checkbox:checked').each(function() {
                const rowId = $(this).val(); // Get the ID from the hidden column
                selectedIds.push(rowId);
            });

            if(selectedIds.length == 0){
                swal({
                    icon:'warning',
                    text: "Select atleast one record!",
                    type: 'Warning!',
                    timer: 2000,
                    buttons: false
                });
                return;
            }
            // end

            $(this).prop('disabled', true).text('Updating...');
                
            // AJAX request to submit the selected status
            $.ajax({
                url: '{{ route("acc_segregate_update") }}', // Replace with your endpoint URL
                type: 'POST',
                data: {
                    segregate: statusId,
                    rowId: selectedIds,
                    _token: '{{ csrf_token() }}' 
                },
                success: function(response) {
                    if(response['status'] == 1){

                        // reload table
                        $('#dataTable').DataTable().ajax.reload(); 

                        // hide modal
                        $('#segregateModal').modal('hide');

                        swal({
                            title: "",
                            text: response['message'],
                            icon: "success",
                            timer: 2000,
                            buttons: false
                        });
                        
                    } else {
                        swal({
                            icon:'warning',
                            text: response['message'],
                            type: 'Warning!',
                            timer: 2000,
                            buttons: false
                        });
                        return;
                    }
                },
                error: function(xhr) {
                    // Handle error response
                    console.error('Error updating status:', xhr.responseText);
                },
                complete: function() {
                    // Re-enable the button after the request is complete
                    $('#submitSegregate').prop('disabled', false).text('Update');
                }
            });
        
        });
        // end

    });


    // Details
    $(function(){
        $('#details').on('click',function(){
            
            var selectedRow = $('.row-checkbox:checked'); 
            if (selectedRow.length === 0) {
                swal({
                    icon:'warning',
                    text: "Select atleast one record!",
                    type: 'Warning!',
                    timer: 2000,
                    buttons: false
                });
                return;
            } 

            // check status of selected records
            // Collect the IDs of the selected rows
            var selectedIds = [];
            $('.row-checkbox:checked').each(function() {
                const rowId = $(this).val(); // Get the ID from the hidden column
                selectedIds.push(rowId);
            });
            // console.log(selectedIds);
            if(selectedIds.length > 0){

                // window.location.href = `{{ route('form_detail') }}?users=${selectedIds.join(",")}`;
                window.open(`{{ route('form_detail') }}?users=${selectedIds.join(",")}`, '_blank');

            }
            // end

        });

    });

    @can('delete_records')
    // Delete
    $(function(){

        $('#delete_remove').on('click', function(){

            let selectedRow = $('.row-checkbox:checked'); 
            if (selectedRow.length === 0) {
                swal({
                    icon: 'warning',
                    text: "Select at least one record!",
                    timer: 2000,
                    buttons: false
                });
                return;
            }

            // Collect the IDs of the selected rows
            let selectedIds = [];
            $('.row-checkbox:checked').each(function() {
                const rowId = $(this).val();
                selectedIds.push(rowId);
            });

            // Show confirmation dialog
            swal({
                title: "Are you sure?",
                text: "This action will permanently delete the selected records.",
                icon: "warning",
                buttons: ["Cancel", "Yes, delete"],
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete && selectedIds.length > 0) {

                    $.ajax({
                        url: '{{ route("acc_remove") }}',
                        type: 'POST',
                        data: {
                            rowId: selectedIds,
                            _token: '{{ csrf_token() }}' 
                        },
                        success: function(response) {
                            if (response['status'] == 1) {
                                $('#dataTable').DataTable().ajax.reload();

                                swal({
                                    text: response['message'],
                                    icon: "success",
                                    timer: 2000,
                                    buttons: false
                                });
                            } else {
                                swal({
                                    icon: 'warning',
                                    text: response['message'],
                                    timer: 2000,
                                    buttons: false
                                });
                            }
                        },
                        error: function() {
                            swal({
                                icon: 'error',
                                text: "Something went wrong while deleting!",
                                timer: 2000,
                                buttons: false
                            });
                        }
                    });
                }
            });

        });
    });
    @endcan


    $(document).on('click', '.view-logs-btn', function() {
        let accId = $(this).data('id');
        let accName = $(this).data('name');

        // Set modal title
        $('#waModalName').text(accName);

        // Show modal
        $('#waLogsModal').modal('show');

        // Clear previous content
        $('#waLogsContent').html('<p class="text-muted">Loading...</p>');

        // Fetch logs via AJAX
        $.ajax({
            url: '{{ route("wa_logs_fetch") }}',
            type: 'GET',
            data: { acc_id: accId },
            success: function(data) {
                $('#waLogsContent').html(data);
            },
            error: function() {
                $('#waLogsContent').html('<p class="text-danger">Failed to load logs.</p>');
            }
        });
    });


    $(document).on('click', '.call-btn', function() {
        let guestId = $(this).data('id');
        let guestName = $(this).data('name');

        // Reset form before setting values
        $('#callForm')[0].reset();

        $('#callGuestId').val(guestId);
        $('#callTo').val(guestName);
        $('#callFrom').val("{{ auth()->user()->name }}");
        $('#callModalName').text(guestName);
        // Call type logic based on call start time
        $('#callStartTime').off('change').on('change', function() {
            let selected = new Date($(this).val());
            let now = new Date();

            if (selected > now) {
                // Future date → outbound and disabled
                $('#callType').val('Outbound').prop('disabled', true);
            } else {
                // Past or current date → enable field
                $('#callType').prop('disabled', false);
            }
        });

        // Fetch previous call history
        $.ajax({
            url: "{{ route('call_history') }}",
            type: "GET",
            data: { guest_id: guestId },
            success: function(res) {
                $('#callHistory').html(res.html);
            }
        });

        $('#callModal').modal('show');
    });

</script>

<script src="{{ asset('assets/allocation.js') }}"></script>
<script>
    $(document).ready(function(){
        $('#toggleFiltersBtn').click(function(){
            $('#filtersPanel').slideToggle(300);
            $(this).toggleClass('collapsed'); // toggle the state class

            // Change text based on class
            if($(this).hasClass('collapsed')){
                $(this).text('Show Filters');
            } else {
                $(this).text('Hide Filters');
            }
        });

         // Submit call log form
    $('#callForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('call_store') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {
                if (res.status) {
                    alert('Call log saved successfully!');
                    $('#callModal').modal('hide');
                } else {
                    alert('Failed to save log.');
                }
            }
        });
    });

    });
</script>
@endsection

