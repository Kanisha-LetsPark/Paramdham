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
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    @endif
    <div class="panel panel-flat">

        <div class="panel-heading">
            <div class="row">
                <div class="col-sm-12">

                    <div class="form-inline">

                        <div class="form-group">

                            {{ $tags }} : 
                                                
                            <select onchange="setEventSession({location:this.value})" class="form-control">
                                <option value="" disabled="">Location</option>
                                <option value="">ALL</option>
                                @if(!empty($location))
                                @foreach($location as $val)
                                <option value="{{ $val->id }}" @if(session('selected_location') == $val->id) selected @endif >{{ $val->name }}</option>
                                @endforeach
                                @endif 
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="heading-elements">

            </div>
        </div>

        <div class="panel-body">

        <div id="building-list"></div>

        <div style="padding-top:10px;" id="room-list"></div>
            <!-- Modal -->
            <form id="commentForm">
                @csrf
                <input type="hidden" name="accomodations_id" id="commentPersonId">

                <div class="modal fade" id="commentModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">Comments</h5>
                            </div>

                            <div class="modal-body">
                                <!-- Previous comments -->
                                <h6>Previous Comments</h6>
                                <Div id="commentsList"></div>

                                <!-- Add new -->
                                <textarea name="comment" id="commentText" class="form-control" placeholder="Write a new comment..." required></textarea>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Save Comment</button>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- /highlighting rows and columns -->

@endsection

@section('styles')
<style>
    .ui-datepicker {
        z-index: 9999 !important;
    }

    .bed-box {
        text-align: center;
        font-weight: bold;
        cursor: pointer;
        pointer-events: unset !important;
        border-radius: 5px;
    }

</style>
@endsection

@section('scripts')

<script type="text/javascript">


    // base url
    const baseUrl = document.head.querySelector('meta[name="base-url"]').getAttribute('content');
    const csrfToken = document.head.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // defualt load selection location
    @if(session()->has('selected_location'))
    loadBuilding(`{{ session('selected_location') }}`);
    @endif

    // Function to set event session and reload data
    window.setEventSession = function(data) {

        data['_token'] = '{{ csrf_token() }}';

        $.ajax({
            url: '{{ route("session_setting") }}', // Route to set session
            type: 'POST',
            data: data,
            success: function(response) {
                if (response['status'] == 1) {
                    loadBuilding(data); // Reload data after session is set
                }
            },
            error: function(xhr) {
                console.error('Error updating session:', xhr);
            }
        });
    };
    // End

    // load building if changed location
    function loadBuilding(id){

        $.get(`{{ route('room_building') }}`,{location:id},function(res){

            $('#building-list').empty();
            $('#room-list').empty();

            if(res['status'] == 1){

                let html = `<label for="">Select Building Name:</label><br>
                <div class="btn-group" role="group" aria-label="Button Group">`;

                const data = res['data'];

                data.forEach((item,index) => {
                    html += `<button type="button" class="btn btn-default selectBuild" data-ids="${item.id}" data-names="${item.name}">${item.name}</button>`;
                });

                html += `</div>`;

                $('#building-list').html(html);
            }

            
            if(res['status'] == 0){
                $('#building-list').html(`<span class="text-danger">${res['message']}</span>`);
            }

        });
    }


    // Select building
    $(document).on('click', '.selectBuild', function () {

        const buildId = $(this).data('ids');
        const buildName = $(this).data('names');
        // console.log(buildId,buildName);

        // Change the color of the clicked button
        $('.selectBuild').removeClass('active btn-success');

        $(this).addClass('active btn-success');

        if (buildId != "") {

            const dateValue = new Date().toISOString().split("T")[0];

            // console.log(dateValue);
        
            loadRooms(buildId,buildName,dateValue,"");

        }
    });

    // Load Rooms of buidlings
    function loadRooms(buildId,buildName,selectedDate,selectedTime){

        // console.log(selectedDate);

        $.get(`${baseUrl}/admin/room_fetch`, { buildId: buildId,date:selectedDate}, function (res) {

            $('#room-list').empty();

            if (res['status'] == 1) {

                let html = `<hr>`;

                let total_beds = 0;
                let avail_beds = 0;

                // <input type="time" id="room_time_${buildId}" autocomplete="off" class="form-control"  value="${selectedTime}" style="max-width: 200px; display: inline-block;" onchange="timeChange(this.value,'${buildId}','${buildName}')">

                html = `<div class="row" style="margin-bottom: 10px;">
           
                        <div class="col-sm-4 form-inline">
                            <label for="room_date_${buildId}" class=""><i class="icon-calendar"></i></label>&nbsp;&nbsp;
                            <input type="text" id="room_date_${buildId}" autocomplete="off" class="form-control date_p"  value="${selectedDate}" style="max-width: 200px; display: inline-block;" onchange="dateChange(this.value,'${buildId}','${buildName}')">
                            
                        </div>

                        <div class="col-sm-8">
                            <span class="label label-success">
                                Avail Beds: <strong style="font-size:12px; font-weight:bold; color:#fff;" id="avail_beds">0</strong>
                            </span> &nbsp;&nbsp;
                            <span class="label label-warning">
                                Occupied Beds: <strong style="font-size:12px; font-weight:bold; color:#fff;" id="occ_beds">0</strong>
                            </span> &nbsp;&nbsp;
                            <span class="label label-primary">
                                Total Beds: <strong style="font-size:12px; font-weight:bold; color:#fff;" id="total_beds">0</strong>
                            </span>
                            <span class="label label-danger">
                                <button onclick="exportExcel('${buildId}','${buildName}')" style="background: none; border: none; color: #fff; cursor: pointer;">
                                    Export
                                    <strong style="font-size:12px; font-weight:bold; color:#fff;">
                                        <i class="fa fa-file-excel-o"></i>
                                    </strong>
                                </button>
                            </span>
                            <div id="exportStatus" style="display: none; margin-top: 10px; color: green;">
                                <i class="fa fa-spinner fa-spin"></i> Exporting... Please wait.
                            </div>
                        </div>

                    </div>`;


                const data = res['data'];

                data.forEach((item, index) => {

                    avail_beds += parseInt(item.avail_bed_count);
                    total_beds += parseInt(item.bed_count);

                    html += `<div class="room-card mb-3 shadow-sm" style="border:2px ${item.room_gender_color} dotted">`;
                    html += `<div class="card-body">`;
                    html += `<h5 class="room-card-title" style="overflow:hidden;">
                        ${item.room_name} &nbsp;
                        <span style="color:${item.room_gender_color};">${item?.room_gender ?? ''}</span>&nbsp;
                        <span class="badge badge-success ml-2">${item.avail_bed_count} Beds</span>&nbsp;
                        <span class="badge badge-primary ml-2">Total: ${item.bed_count} Beds</span>&nbsp;
                        <span style="color:${item.lead_color};">${item?.lead_name ?? ''}</span>&nbsp;
                        <span class="label label-warning">
                                <button onclick="exportRoom('${buildId}','${item.room_id}','${item.room_name}')" style="background: none; border: none; color: #fff; cursor: pointer;">
                                    Export
                                    <strong style="font-size:12px; font-weight:bold; color:#fff;">
                                        <i class="fa fa-file-excel-o"></i>
                                    </strong>
                                </button>
                        </span>&nbsp;
                        <span id="exportRoom" style="display: none;color: green;">
                                <i class="fa fa-spinner fa-spin"></i> Exporting... Please wait.
                        </span>
                        <span class="badge badge-info pull-right toggle-detail-room h1" style="cursor: pointer;" data-rooms="${item.room_id}/${buildId}">
                            <span class="toggle-icon">+</span>
                        </span>
                    </h5>`;

                    html += `<div class="btn-group btn-group-toggle mt-2" data-toggle="buttons">`;

                    item.beds.forEach((bed) => {

                        const isAllocated = bed.is_allocated ? true : false;
                        const isChanged = bed.bed_changed? true : false;

                        html += `
                            <label class="btn ${isAllocated ? (isChanged? 'btn-warning' : 'btn-danger') : 'btn-outline-secondary inactive'} m-1" title="${isAllocated ? 'This bed is already allocated' : ''}" ${isAllocated ? 'disabled' : ''}>
                                <input type="checkbox" autocomplete="off" class="bed-checkbox" value="${buildId}-${item.room_id}-${bed.bed_id}"  ${isAllocated ? 'disabled' : ''} > ${bed.bed_name}
                            </label>`;

                        // html += `
                        //     <label 
                        //         class="btn bed-box ${isAllocated ? (isChanged ? 'btn-warning' : 'btn-danger') : 'btn-outline-secondary'} m-1" 
                        //         data-bed-id="${bed.bed_id}" 
                        //         data-room-id="${item.room_id}" 
                        //         data-allocated="${isAllocated ? 1 : 0}" 
                        //         onclick="bedDetails(${bed.bed_id}, ${item.room_id}, ${isAllocated ? 1 : 0})"
                        //         title="${isAllocated ? 'This bed is already allocated' : ''}"
                        //     >
                        //         ${bed.bed_name}
                        //     </label>
                        // `;


                    });

                    html += `</div>`;

                    html += `<div id="room_data_${item.room_id}"></div>`;

                    html += `</div>`;
                    html += `</div>`;
                });

                $('#room-list').append(html);
                $('#total_beds').text(total_beds);
                $('#avail_beds').text(avail_beds);
                $('#occ_beds').text(total_beds - avail_beds);

            //Initialize datepicker only once per input (to preserve selected value)
                $('.date_p').each(function () {
                    if (!$(this).hasClass('hasDatepicker')) {
                        $(this).datepicker({
                            dateFormat: 'yy-mm-dd',
                            changeMonth: true,
                            changeYear: true,
                            minDate: 0,
                        });
                    }
                });

            }

            if(res['status'] == 0){
                $('#room-list').html(`<span class="text-danger">${res['message']}</span>`);
            }
        });

    }

    // Date change load room
    function dateChange(date,buildId,buildName){
        const time = $(`#room_time_${buildId}`).val();
        // console.log(date,time,buildId,buildName);
        if (buildId != "") {
        
            loadRooms(buildId,buildName,date,time);

        }
    }

    // Time change
    function timeChange(time,buildId,buildName){
        const date = $(`#room_date_${buildId}`).val();
        // console.log(date,time,buildId,buildName);
        if (buildId != "") {
        
            // loadRooms(buildId,buildName,date,time);

        }
    }

    // Load Data details each room wise
    $(document).on('click', '.toggle-detail-room', function () {
        const icon = $(this).find('.toggle-icon');
        const current = icon.text().trim();
        const isExpanding = current === '+';

        // Flip icon
        icon.text(isExpanding ? '-' : '+');

        const dataAttr = $(this).data('rooms');
        if (!dataAttr || !dataAttr.includes("/")) return;

        const [rId, bId] = dataAttr.split("/");

        if(rId) {

            const date = $(`#room_date_${bId}`).val();

            // console.log(date);

            const appendData = $(`#room_data_${rId}`);

            // If collapsing, just clear and return
            if (!isExpanding) {
                appendData.slideUp().html('');
                return;
            }

            appendData.html(`<div class="text-center text-muted">Loading...</div>`);

            $.get(`{{ route('room_details') }}`, {rId,bId, date}, function(res) {

                //console.log(res);
                if (res.status === 1) {
                let html = '';

                // Arrival Table
                if (res.arrival.length > 0) {
                    html += `<h4 class="text-center"><span class="label label-success">Arrival [${res.arrival.length}]</span></h4>`;
                    html += `<div class="table-responsive"><table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Bed</th>
                                <th>Registration ID</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>City</th>
                                <th>Arrival Date</th>
                                <th>Arrival Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>`;

                    res.arrival.forEach((person, index) => {
                        let statusHtml = (person.status == 6)
                            ? `<span style="color:green; font-size:18px;">&#10004;</span>` // ✔
                            : `<span style="color:red; font-size:18px;">&#10006;</span>`; // ✖

                        html += `<tr>
                            <td>${index + 1}</td>
                            <td>${person.bed_name}</td>
                            <td>${person.reg_id}</td>
                            <td>${person.fname} ${person.lname}</td>
                            <td>${person.mobile}</td>
                            <td>${person.city}</td>
                            <td>${person.arrival_date}</td>
                            <td>${person.arrival_time}</td>
                            <td>${statusHtml}</td>
                            <td>
                                <span class="badge badge-info add-comment"
                                    style="cursor: pointer;"
                                    data-id="${person.id}"
                                    data-comment="${person.latest_comment || ''}"
                                    title="${person.latest_comment ? 'Edit Comment' : 'Add Comment'}">
                                    <i class="fa fa-comment"></i>
                                </span>
                            </td>
                        </tr>`;
                    });

                    html += `</tbody></table></div>`;
                }

                // 🔹 Departure Table
                if (res.departure.length > 0) {
                    html += `<h4 class="text-center"><span class="label label-warning">Departure [${res.departure.length}]</span></h4>`;
                    html += `<div class="table-responsive"><table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Bed</th>
                                <th>Registration ID</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>City</th>
                                <th>Departure Date</th>
                                <th>Departure Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>`;

                    res.departure.forEach((person, index) => {
                        let statusHtml = (person.status == 6)
                            ? `<span style="color:green; font-size:18px;">&#10004;</span>`
                            : `<span style="color:red; font-size:18px;">&#10006;</span>`;

                        html += `<tr>
                            <td>${index + 1}</td>
                            <td>${person.bed_name}</td>
                            <td>${person.reg_id}</td>
                            <td>${person.fname} ${person.lname}</td>
                            <td>${person.mobile}</td>
                            <td>${person.city}</td>
                            <td>${person.departure_date}</td>
                            <td>${person.departure_time}</td>
                            <td>${statusHtml}</td>
                            <td>
                               <span class="badge badge-info add-comment"
                                    style="cursor: pointer;"
                                    data-id="${person.id}"
                                    data-comment="${person.latest_comment || ''}"
                                    title="${person.latest_comment ? 'Edit Comment' : 'Add Comment'}">
                                    <i class="fa fa-comment"></i>
                                </span>
                            </td>
                        </tr>`;
                    });

                    html += `</tbody></table></div>`;
                }

                // 🔹 Allocated Table
                if (res.allocated.length > 0) {
                    html += `<h4 class="text-center"><span class="label label-danger">Allocated [${res.allocated.length}]</span></h4>`;
                    html += `<div class="table-responsive"><table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Bed</th>
                                <th>Registration ID</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>City</th>
                                <th>Arrival Date</th>
                                <th>Arrival Time</th>
                                <th>Departure Date</th>
                                <th>Departure Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>`;

                    res.allocated.forEach((person, index) => {
                        let statusHtml = (person.status == 6)
                            ? `<span style="color:green; font-size:18px;">&#10004;</span>`
                            : `<span style="color:red; font-size:18px;">&#10006;</span>`;

                        html += `<tr>
                            <td>${index + 1}</td>
                            <td>${person.bed_name}</td>
                            <td>${person.reg_id}</td>
                            <td>${person.fname} ${person.lname}</td>
                            <td>${person.mobile}</td>
                            <td>${person.city}</td>
                            <td>${person.arrival_date}</td>
                            <td>${person.arrival_time}</td>
                            <td>${person.departure_date}</td>
                            <td>${person.departure_time}</td>
                            <td>${statusHtml}</td>
                            <td>
                                <span class="badge bg-primary text-white view-logs-btn" 
                                    style="cursor:pointer;" 
                                    data-id="${person.id}" 
                                    data-name="${person.fname} ${person.lname}" 
                                    data-comment="${person.latest_comment ?? ''}" 
                                    data-comments='${JSON.stringify(person.comments)}'>
                                    <i class="fa fa-comment"></i>
                                </span>
                            </td>
                        </tr>`;
                    });

                    html += `</tbody></table></div>`;
                }

                // 🔹 If no data found
                if (!html) {
                    html = `<div class="text-danger">No data found.</div>`;
                }

                    appendData.html(html).slideDown();

                } else {
                    appendData.html(`<div class="text-danger text-center">${res.message}</div>`).slideDown();
                }

            });

        }


        // Optional: toggle associated details
        // $(this).closest('.room-card').find('.room-detail').slideToggle();
    });



    // function exportExcel(buildingId,buildingName) {
    //     $('#exportStatus').show().html('<i class="fa fa-spinner fa-spin"></i> Preparing export...');

    //     // Use AJAX only to validate or confirm availability if needed
    //     // Then, trigger download via GET request
    //     const url = "{{ route('room_bed.exports') }}?buildingId=" + buildingId;

    //     // Create a temporary link and simulate click
    //     const link = document.createElement('a');
    //     link.href = url;
    //     link.setAttribute('download', '');
    //     link.style.display = 'none';
    //     document.body.appendChild(link);
    //     link.click();
    //     document.body.removeChild(link);

    //     $('#exportStatus').html('✅ Export started. File should download shortly.');
    //     setTimeout(() => $('#exportStatus').fadeOut(), 3000);
    // }

    function exportExcel(buildingId,buildingName) {
        const exportStatus = document.getElementById('exportStatus');
        exportStatus.style.display = 'block';
        exportStatus.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Exporting... Please wait.';

        fetch("{{ route('room_bed.exports') }}", {
            method: "POST",
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ buildingId: buildingId })
        })
        .then(async response => {
            if (!response.ok) {
                // Read error response
                const text = await response.text();
                let message = 'Export failed.';
                try {
                    const json = JSON.parse(text);
                    message = json.message || message;
                } catch (e) {
                    message = text || message;
                }
                throw new Error(message);
            }

                // // Get filename from header
                // const disposition = response.headers.get('Content-Disposition');
                // let filename = 'export.xlsx';
                // if (disposition && disposition.includes('filename=')) {
                //     filename = disposition.split('filename=')[1].replace(/['"]/g, '');
                // }

            return response.blob().then(blob => {
                const url = window.URL.createObjectURL(blob);

                // Sanitize buildingName for safe filenames
                const safeBuildingName = buildingName.replace(/[<>:"\/\\|?*]+/g, '').trim();

                // Generate timestamp YYYYMMDD_HHMMSS
                const now = new Date();
                const pad = (num) => num.toString().padStart(2, '0');
                const timestamp = now.getFullYear().toString() +
                                pad(now.getMonth() + 1) +
                                pad(now.getDate()) + '_' +
                                pad(now.getHours()) +
                                pad(now.getMinutes()) +
                                pad(now.getSeconds());

                const filename = `${safeBuildingName}_${timestamp}.xlsx`;

                const a = document.createElement('a');
                a.href = url;
                a.download = filename;
                document.body.appendChild(a); 
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);
                exportStatus.innerHTML = '✅ Export complete!';
                setTimeout(() => exportStatus.style.display = 'none', 3000);
            });
        })
        .catch(err => {
            exportStatus.innerHTML = `❌ ${err.message}`;
        });
    }

    // Export rooms
    function exportRoom(buildingId,roomId,roomName) {
        const exportStatus = document.getElementById('exportRoom');
        exportStatus.style.display = 'inline';
        exportStatus.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Exporting... Please wait.';

        const date = $(`#room_date_${buildingId}`).val();

        // console.log(date,buildingId,roomId);

        fetch("{{ route('room.exports') }}", {
            method: "POST",
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ buildingId,roomId,date})
        })
        .then(async response => {
            if (!response.ok) {
                // Read error response
                const text = await response.text();
                let message = 'Export failed.';
                try {
                    const json = JSON.parse(text);
                    message = json.message || message;
                } catch (e) {
                    message = text || message;
                }
                throw new Error(message);
            }

                // // Get filename from header
                // const disposition = response.headers.get('Content-Disposition');
                // let filename = 'export.xlsx';
                // if (disposition && disposition.includes('filename=')) {
                //     filename = disposition.split('filename=')[1].replace(/['"]/g, '');
                // }

            return response.blob().then(blob => {
                const url = window.URL.createObjectURL(blob);

                // Sanitize buildingName for safe filenames
                const safeRoomName = roomName.replace(/[<>:"\/\\|?*]+/g, '').trim();

                // Generate timestamp YYYYMMDD_HHMMSS
                const now = new Date();
                const pad = (num) => num.toString().padStart(2, '0');
                const timestamp = now.getFullYear().toString() +
                                pad(now.getMonth() + 1) +
                                pad(now.getDate()) + '_' +
                                pad(now.getHours()) +
                                pad(now.getMinutes()) +
                                pad(now.getSeconds());

                const filename = `${safeRoomName}_${timestamp}.xlsx`;

                const a = document.createElement('a');
                a.href = url;
                a.download = filename;
                document.body.appendChild(a); 
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);
                exportStatus.innerHTML = '✅ Export complete!';
                setTimeout(() => exportStatus.style.display = 'none', 3000);
            });
        })
        .catch(err => {
            exportStatus.innerHTML = `❌ ${err.message}`;
        });
    }

    // function bedDetails(bedId, roomId, isAllocated) {
    //     // console.log('Bed:', bedId, 'Room:', roomId, 'Allocated:', isAllocated);
        
    //     if (isAllocated) {
    //         // alert(`Bed ${bedId} is already allocated.`);
            
    //     } else {
    //         return;
    //     }
    // }
    
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Click handler for the span
$(document).on('click', '.view-logs-btn', function() {
    const personId = $(this).data('id');          // get the person ID
    const personName = $(this).data('name');      // optional name
    const latestComment = $(this).data('comment'); // if you store latest comment
    const comments = $(this).data('comments') || []; // previous comments if stored as JSON

    // Set hidden field in modal
    $('#commentPersonId').val(personId);

    // Prefill textarea if latest comment exists
    $('#commentText').val(latestComment || '');

    // Fill previous comments as table
    let tableHtml = '';
    if (comments.length > 0) {
        tableHtml = `
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Sr. No</th>
                        <th>Comment</th>
                    </tr>
                </thead>
                <tbody>
        `;

        comments.forEach((c, index) => {
            tableHtml += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${c.comment}</td>
                </tr>
            `;
        });

        tableHtml += `</tbody></table>`;
    } else {
        tableHtml = `<p class="text-muted">No comments yet.</p>`;
    }

    $('#commentsList').html(tableHtml);

    // Optional: fetch latest comments from server if needed
    if (typeof fetchComments === 'function') fetchComments(personId);

    // Show modal
    $('#commentModal').modal('show');
});

$(document).on('submit', '#commentForm', function(e) {
    e.preventDefault(); // stop page reload

    let submitBtn = $(this).find('button[type="submit"]');
    submitBtn.prop('disabled', true).text('Saving...');

    $.ajax({
        url: "{{ route('save-comment') }}",
        method: "POST",
        data: $(this).serialize(),
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Comment Added!',
                text: response.message,
                timer: 2000,
                showConfirmButton: false
            });

            // Reset form for next comment
            $('#commentForm')[0].reset(); 

        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Something went wrong!'
            });
        },
        complete: function() {
            submitBtn.prop('disabled', false).text('Save Comment');
        }
    });
});

function openCommentModal(personId, latestComment = '', comments = []) {
    // set hidden field
    $('#commentPersonId').val(personId);

    // clear textarea
    $('#commentText').val('');

        // fill previous comments
        let tableHtml = '';
        if (comments.length > 0) {
            tableHtml = `
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Sr. No</th>
                            <th>Comment</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            comments.forEach((c, index) => {
                tableHtml += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${c.comment}</td>
                    </tr>
                `;
            });

            tableHtml += `</tbody></table>`;
        } else {
                tableHtml = `<p class="text-muted">No comments yet.</p>`;
        }

        $('#commentsList').html(tableHtml);
        // open modal
        $('#commentModal').modal('show');

        fetchComments(personId);
}

$('#commentForm').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: $(this).serialize(),
        success: function (response) {
            Swal.fire({
                icon: 'success',
                title: 'Comment Added',
                showConfirmButton: false,
                timer: 1200
            });

            // Refresh comments list without closing modal
            fetchComments($('#commentPersonId').val());
            $('#commentText').val(''); // clear textarea
        },
        error: function () {
            Swal.fire('Error', 'Something went wrong', 'error');
        }
    });
});

function fetchComments(personId) {
    $.ajax({
        url: `/comments/${personId}`, // your API route to get comments
        method: 'GET',
        success: function (comments) {
            let tableHtml = `<table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Comment</th>
                    </tr>
                </thead>
                <tbody>`;

            if (comments.length > 0) {
                comments.forEach((c, i) => {
                    tableHtml += `
                        <tr>
                            <td>${i + 1}</td>
                            <td>${c.comment}</td>
                        </tr>`;
                });
            } else {
                tableHtml += `<tr><td colspan="2" class="text-muted">No comments yet.</td></tr>`;
            }

            tableHtml += `</tbody></table>`;

            $('#commentsList').html(tableHtml); // inject new table
        }
    });
}


</script>



@endsection

