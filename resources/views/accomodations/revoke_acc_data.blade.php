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
        <div class="heading-elements">
            <!-- Toggle Filters Button -->
            <button type="button" id="toggleFiltersBtn" class="btn btn-xs btn-outline">Show Filters</button>
        </div>
    </div>

    <!-- ================= FILTERS CARD (COLLAPSIBLE) ================= -->
    <div class="panel-body" id="filtersPanel" style="border-bottom:1px solid #ddd; display:none;">

        <div class="row">

            <div class="col-sm-5 col-12">
                <div class="btn-group" role="group" aria-label="Button Group">
                    <button type="button" onclick="toggleActive(this)" class="btn btn-outline" id="delete_revoke">Revoke</button>
                </div>
            </div>

            <div class="col-sm-7 col-12">
                <div class="form-inline">
                    <div class="input-group">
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
                    <div class="input-group">
                        <select onchange="setEventSession({gender:this.value})" class="form-control">
                            <option value="" selected>--Gender--</option>
                            <option value="">ALL</option>
                            <option value="Male" @if(session('selected_gender') == 'Male') selected @endif>Male</option>
                            <option value="Female" @if(session('selected_gender') == 'Female') selected @endif>Female</option>
                        </select>
                    </div>
                    <div class="input-group">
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
                </div>
            </div>

        </div>

        <!-- Session Messages -->
        <div class="text-center mt-2">
            @if (Session::has('warn'))
                <div class="text-warning">{{ Session::get('warn') }}</div>
            @endif
            @if (Session::has('suc'))
                <div class="text-success">{{ Session::get('suc') }}</div>
            @endif
        </div>

    </div>

    <!-- ================= TABLE CARD ================= -->
    <div class="panel-body flex-grow-1" style="padding: 10px;">
        <div class="table-responsive" style="min-height:100%;">
            <div class="text-center" id="result_"></div>
            <div class="text-center" id="totals"></div>

            <table id="dataTable" class="my-table" style="width:100%;">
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
                    <th>Report By</th>
                    <th>Depart By</th>
                    <th>Association</th>
                    <th>RegDate</th>
                    <th>Comments</th>
                </thead>
                <tbody></tbody>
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


    $(function () {

        // Sidebar close
        // $('.navbar-top').addClass('sidebar-xs');

        table(null,null,null);


        // Table
        function table(start,end,date_type){

            // console.log(start,end,date_type);

            $('#dataTable').DataTable().destroy();

            var table = $('#dataTable').DataTable({
                // scrollY: '400px', 
                // scrollX: true,
                // scrollCollapse: true,
                lengthMenu: [50, 75, 100,200],
                processing: true,
                serverSide: true,
                // orderable: false,
                ajax: {
                    url: "{{ route('revoke_acc') }}",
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
                    { data: 'arrival_date', name: 'arrival_date'},
                    { data: 'departure_date', name: 'departure_date'},
                    { data: 'association', name: 'association'},
                    { data: 'created_at', name: 'created_at'},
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

                },

            });

            table.draw();

        }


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
            $.get(`{{ route('revoke_acc_data') }}`, { id: id }, function(res) {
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



    });

    // Delete
    $(function(){

        $('#delete_revoke').on('click', function(){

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
                text: "This action will revoke the deleted records.",
                icon: "warning",
                buttons: ["Cancel", "Yes, Revoke"],
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete && selectedIds.length > 0) {

                    $.ajax({
                        url: '{{ route("acc_revoke") }}',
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



</script>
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
    });
</script>

@endsection

