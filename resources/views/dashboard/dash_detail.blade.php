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
            <!-- <h5 class="panel-title">{{ $tags }}</h5> -->
            <div class="heading-elements">

                <div class="row">
                    <div class="col-sm-7 col-12">
                        <div id="export"></div>
                    </div>
                </div>

            </div>
        </div>

        <div class="panel-body">


            <div class="table-responsive">

                <!-- Result -->
                 <br>
                <div class="text-center" id="result_"></div>
                <div class="text-center" id="totals"></div>

                <table id="dataTable"  class="my-table">

                    <thead class="bg-head">
                        <th>#</th>
                        <th></th>
                        <th>Status</th>
                        <th>Tag</th>
                        <th>RegId</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>City</th>
                        <th>Mobile</th>
                        <th>Report By</th>
                        <th>Depart By</th>
                        <th>RegDate</th>
                        <th>Comments</th>
                    </thead>
                    <tbody>

                    </tbody>

                </table>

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


    $(function () {

        // Sidebar close
        // $('.navbar-top').addClass('sidebar-xs');

        // From dashboard click conditions
        @if(!empty($fdate) && !empty($tdate))
        const fdate = "{{ $fdate }}";
        const tdate = "{{ $tdate }}";
        const type = "{{ !empty($type)? $type : '' }}";
        const status = "{{ $status }}";
        table(fdate,tdate,type,null,status);
        @elseif(!empty($type))
        const type = "{{ $type }}";
        const fdate = "{{ !empty($fdate)? $fdate : '' }}";
        const tdate = "{{ !empty($tdate)? $tdate : '' }}";
        const status = "{{ $status }}";
        table(fdate,tdate,type,null,status);
        @elseif(!empty($gender))
        const gender = "{{ $gender }}";
        table(null,null,null,gender,null);
        @else
        table(null,null,null,null,null);
        @endif

        // Table
        function table(start,end,type,gender,status){

            // console.log(start,end,type,gender);

            $('#dataTable').DataTable().destroy();

            var table = $('#dataTable').DataTable({
                lengthMenu: [50, 75, 100 ],
                processing: true,
                serverSide: true,
                // orderable: false,
                ajax: {
                    url: "{{ route('dash_detail') }}",
                    data: function(d) {
                        d.start_date = start;
                        d.end_date = end;
                        d.type = type;
                        d.gender = gender;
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
                    { data: 'exp', name: 'exp'},
                    { data: 'status', name: 'status'},
                    { data: 'segregate', name: 'segregate'},
                    { data: 'regId', name: 'regId'},
                    { data: 'photo', name: 'photo'},
                    { data: 'name', name: 'name'},
                    { data: 'gender', name: 'gender'},
                    { data: 'age', name: 'age'},
                    { data: 'city', name: 'city'},
                    { data: 'mobile', name: 'mobile'},
                    { data: 'arrival_date', name: 'arrival_date'},
                    { data: 'departure_date', name: 'departure_date'},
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
                    // Export
                    let total_rows = this.fnSettings().fnRecordsTotal();
                    if(total_rows > 0){
                
                        $('#export').css('display','block');
                        
                        $('#export').html(`
                            <a class="btn btn-sm btn-outline btn-warning" href="{{ route('dash_detail_export') }}?fdate=${start}&tdate=${end}&type=${type}&gender=${gender}&status=${status}"><i class="fa fa-file-excel-o" style="font-size:20px;"></i></a>
                        `);

                    }  else {
                        $('#export').css('display','none');
                    }


                    // row colors
                    var rows = table.rows().nodes(); // Get all rows
                    var lastRegId = null;
                    var toggle = false; // Alternates between true/false for bg color

                    // Loop through rows and compare regId
                    $(rows).each(function(index, row) {
                        
                        var currentRegIdHtml = table.cell(row, 5).data(); // Assuming regId is in the second column (index 1)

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
        $('#dataTable tbody').on('click', 'td:nth-child(2)', function () {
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
                                <th>Reference</th>
                                <th>Association</th>
                                <th>Member</th>
                                <th>VisitPurpose</th>
                                <th>AgencyName</th>
                                <th>Duration</th>
                                <th>Address</th>
                                <th>Logs</th>
                                <th>Detail</th>
                            </tr>`;
                    
                    data.forEach((item, index) => {
                        html += `<tr>
                                    <td>${item.reference}</td>
                                    <td>${item.association}</td>
                                    <td>${item.member}</td>
                                    <td>${item.visit_purpose}</td>
                                    <td>${item.agency_name}</td>
                                    <td>${item.duration}</td>
                                    <td>${item.address},${item.address1},${item.city},${item.state},${item.zipcode}</td>
                                    <td><a href="{{ route('log_form') }}?id=${item.id}"><i class="fa fa-history"></i> Logs</a></td>
                                    <td><a href="{{ route('form_detail') }}?id=${item.id}"><i class="fa fa-info-circle"></i> Detail</a></td>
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


    });



</script>


@endsection

