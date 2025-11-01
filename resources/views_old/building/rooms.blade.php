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
            <h5 class="panel-title">Room and Bed Management Of Buidling: <span class="text-success"><span class="text-info"> {{ !empty($record->name)? $record->name : '' }} </span></h5>
            <h2>Rooms</h2>
            <div class="form-inline">
                <select name="type" id="room-type" class="form-control">
                    <option value="" selected disabled>Tag</option>
                    <option value="">None</option>
                    @if(!empty($types))
                    @foreach($types as $val)
                    <option value="{{ $val->id }}" style="background-color:{{ $val->color_code }};color:#fff;">{{ $val->name }}</option>
                    @endforeach
                    @endif
                </select>
                <select name="gender" id="gender-type" class="form-control">
                    <option value="" selected disabled>Gender</option>
                    <option value="">None</option>
                    @if(!empty($gender))
                    @foreach($gender as $val)
                    <option value="{{ $val->id }}" style="background-color:{{ $val->color_code }};color:#fff;">{{ $val->name }}</option>
                    @endforeach
                    @endif
                </select>
                <input type="text" id="room-name" placeholder="Room Name" class="form-control">
                <button id="add-room" class="label label-primary" style="padding:6px;margin-top:10px;">Add Room</button>
            </div>
        </div>

        <div class="panel-body">

            <!-- Accordion for Rooms -->
            <div class="panel-group" id="room-accordion">
                <div id="room-list"></div>
            </div>



        </div>



   
    </div>
    <!-- /highlighting rows and columns -->




@endsection

@section('scripts')


    <script>

        const csrfToken = '{{ csrf_token() }}';
        const buildingId = '{{ $building_id }}';

        // Load rooms and their beds
        function loadRooms() {

            $.get('{{ route("rooms.index") }}?building_id=' + buildingId, function(res) {

                $('#room-list').empty();

                if (res['status'] == 1) {

                    const rooms = res['data'];

                    const types = res['types'];

                    const genderTypes = res['gender_types'];

                    rooms.forEach(room => {

                        let typeOptions = '<option value="" selected>Tag</option>';
                        types.forEach(item => {
                            typeOptions += `<option value="${item.id}" style="background-color:${item.color_code };color:#fff;" ${item.id == room.type ? 'selected' : ''}>${item.name}</option>`;
                        });

                        // Genders
                        let genderOptions = '<option value="" selected>Gender</option>';
                        genderTypes.forEach(item => {
                            genderOptions += `<option value="${item.id}" style="background-color:${item.color_code };color:#fff;" ${item.id == room.gender ? 'selected' : ''}>${item.name}</option>`;
                        });


                        $('#room-list').append(`
                            <div class="panel panel-default border-bottom">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" data-parent="#room-accordion" href="#collapse-${room.id}" class="text-info form-inline">
                                            <select id="room-type-${room.id}" class="form-control" style="display: inline-block; width: auto;" disabled>${typeOptions}</select>
                                            <select id="gender-type-${room.id}" class="form-control" style="display: inline-block; width: auto;" disabled>${genderOptions}</select>
                                            <input type="text" id="room-name-${room.id}" value="${room.name}" class="form-control" style="display: inline-block; width: auto;" disabled>
                                            <span class="badge badge-info">${room.beds_count} Beds</span>
                                            <button class="label label-primary" onclick="toggleRoomEdit(${room.id})" id="edit-room-btn-${room.id}" style="margin-left: 10px;"><i class="icon-pencil"></i></button>
                                            <button class="label label-success" onclick="updateRoom(${room.id})" id="update-room-btn-${room.id}" style="display: none;">Update</button>
                                            <button class="label label-warning" onclick="toggleRoomEdit(${room.id}, false)" id="cancel-room-btn-${room.id}" style="display: none;"><i class="icon-close2"></i></button>
                                            <button class="label label-danger" onclick="deleteRoom(${room.id})"><i class="icon-trash-alt"></i></button>
                                        </a>

                                    </h4>
                                </div>
                                <div id="collapse-${room.id}" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        <h4>Beds for ${room.name}</h4>
                                        <div class="form-inline">
                                            <input type="text" id="bed-name-${room.id}" placeholder="Bed Name" class="form-control" style="margin-bottom: 10px;">
                                            <input type="text" id="bed-start-${room.id}" placeholder="Range Start(Optional)" class="form-control" style="margin-bottom: 10px;">
                                            <input type="text" id="bed-end-${room.id}" placeholder="Range End(Optional)" class="form-control" style="margin-bottom: 10px;">
                                            <button onclick="addBed(${room.id})" class="label label-success">Add Bed</button>
                                        </div>
                                        <div class="row" id="bed-list-${room.id}"></div>
                                    </div>
                                </div>
                            </div>
                        `);
                        loadBeds(room.id); // Load beds for this room
                    });

                }

            });
        }

        // Toggle function for enabling/disabling room name editing
        function toggleRoomEdit(roomId, editMode = true) {
            const roomInput = $(`#room-name-${roomId}`);
            const roomType = $(`#room-type-${roomId}`);
            const genderType = $(`#gender-type-${roomId}`);
            const editBtn = $(`#edit-room-btn-${roomId}`);
            const updateBtn = $(`#update-room-btn-${roomId}`);
            const cancelBtn = $(`#cancel-room-btn-${roomId}`);

            if (editMode) {
                roomInput.prop('disabled', false); // Enable the input field
                roomType.prop('disabled', false);
                genderType.prop('disabled', false); 
                editBtn.hide(); // Hide the "Edit" button
                updateBtn.show(); // Show the "Update" button
                cancelBtn.show(); // Show the "Cancel" button
            } else {
                roomInput.prop('disabled', true);
                roomType.prop('disabled', true);
                genderType.prop('disabled', true);
                editBtn.show(); // Show the "Edit" button
                updateBtn.hide(); // Hide the "Update" button
                cancelBtn.hide(); // Hide the "Cancel" button
                loadRooms(); // Reload rooms to reset input value
            }
        }


        // update room
        function updateRoom(roomId) {
            const roomName = $(`#room-name-${roomId}`).val();
            const roomType = $(`#room-type-${roomId}`).val();
            const genderType = $(`#gender-type-${roomId}`).val();

            if (roomName.trim() !== "") {
                $.post('{{ route("rooms.update") }}', { id: roomId, name: roomName,type:roomType,gender:genderType, _token: csrfToken }, function(res) {
                    if (res.status == 1) {
                        swal({
                            title: "",
                            text: res['message'],
                            icon: "success",
                            timer: 2000,
                            buttons: false
                        });
                        loadRooms();
                    }
                });
            } else {
                alert('Room name cannot be empty');
            }
        }


        function loadBeds(roomId) {

            $.get(`{{ route('beds.index') }}?roomId=${roomId}`, function(res) {

                $(`#bed-list-${roomId}`).empty();

                if (res['status'] == 1) {
                    res['data'].forEach(bed => {
                        $(`#bed-list-${roomId}`).append(`
                            <div class="col-sm-6 col-lg-6 col-md-6 form-inline">
                                <input type="text" id="bed-names-${bed.id}" value="${bed.name}" class="form-control" style="display: inline-block; width: auto;" disabled>
                                <button class="label label-primary" onclick="toggleBedEdit(${bed.id})" id="edit-bed-btn-${bed.id}" style="margin-left: 10px;"><i class="icon-pencil"></i></button>
                                <button class="label label-success" onclick="updateBed(${bed.id}, ${roomId})" id="update-bed-btn-${bed.id}" style="display: none;">Update</button>
                                <button class="label label-warning" onclick="toggleBedEdit(${bed.id}, false)" id="cancel-bed-btn-${bed.id}" style="display: none;"><i class="icon-close2"></i></button>
                                <button class="label label-danger" onclick="deleteBed(${bed.id}, ${roomId})"><i class="icon-trash"></i></button>
                            </div>
                        `);
                    });
                }

            });
        }

        function toggleBedEdit(bedId, editMode = true) {
            const bedInput = $(`#bed-names-${bedId}`);
            const editBtn = $(`#edit-bed-btn-${bedId}`);
            const updateBtn = $(`#update-bed-btn-${bedId}`);
            const cancelBtn = $(`#cancel-bed-btn-${bedId}`);

            if (editMode) {
                bedInput.prop('disabled', false); // Enable the input field for editing
                editBtn.hide(); // Hide the "Edit" button
                updateBtn.show(); // Show the "Update" button
                cancelBtn.show(); // Show the "Cancel" button
            } else {
                bedInput.prop('disabled', true); // Disable the input field
                editBtn.show(); // Show the "Edit" button
                updateBtn.hide(); // Hide the "Update" button
                cancelBtn.hide(); // Hide the "Cancel" button
                loadBeds(bedId); // Reload beds to reset input value if canceled
            }
        }

        function updateBed(bedId, roomId) {
            const bedName = $(`#bed-names-${bedId}`).val();

            if (bedName.trim() !== "") {
                $.ajax({
                    url: `{{ route('beds.update') }}`, // Update route for bed
                    type: 'PUT', // Use PUT method for update
                    data: { id: bedId, name: bedName, _token: csrfToken },
                    success: function(res) {
                        if (res.status == 1) {
                            swal({
                                title: "",
                                text: res['message'],
                                icon: "success",
                                timer: 2000,
                                buttons: false
                            });
                            loadBeds(roomId); // Reload beds after update
                        }
                    }
                });
            } else {
                alert('Bed name cannot be empty');
            }
        }




        $(document).ready(function() {

            loadRooms();

            $('#add-room').click(function() {
                const roomName = $('#room-name').val();
                const roomType = $('#room-type').val();
                const gender = $('#gender-type').val();
                if (roomName.trim() !== "") {
                    $.post('{{ route("rooms.store") }}', { name: roomName,type:roomType,building_id: buildingId,gender:gender, _token: csrfToken }, function(res) {
                        if(res['status'] == 1){
                            loadRooms();
                            $('#room-type').val('');
                            $('#room-name').val('');
                            $("#gender-type").val('');
                            swal({
                                title: "",
                                text: res['message'],
                                icon: "success",
                                timer: 2000,
                                buttons: false
                            });
                        }
                    });
                } else {
                    alert('Room name cannot be empty');
                }
            });
        });

        function addBed(roomId) {
            const bedName = $(`#bed-name-${roomId}`).val();
            const bedStart = $(`#bed-start-${roomId}`).val();
            const bedEnd = $(`#bed-end-${roomId}`).val();

            $.post(`{{ route('beds.store') }}`, { name: bedName,start:bedStart,end:bedEnd,roomId:roomId, _token: csrfToken }, function(res) {
                
                if(res['status'] == 1){
                    loadBeds(roomId);
                    $(`#bed-name-${roomId}`).val(''); 
                    $(`#bed-start-${roomId}`).val('');
                    $(`#bed-end-${roomId}`).val('');
                    swal({
                        title: "",
                        text: res['message'],
                        icon: "success",
                        timer: 2000,
                        buttons: false
                    });
                }
                if(res['status'] == 0){
                    swal({
                        icon:'warning',
                        text: res['message'],
                        type: 'Warning!',
                        timer: 2000,
                        buttons: false
                    })
                }
            });

        }

        function deleteRoom(id) {
            if (confirm('Are you sure you want to delete this room?')) {
                $.ajax({
                    url: '{{ route("rooms.delete") }}?id='+id,
                    type: 'GET',
                    success: function(res) {
                        // console.log(res);
                        if(res['status'] == 1){
                            loadRooms();
                        }
                    }
                });
            }
        }

        function deleteBed(bedId, roomId) {
            if (confirm('Are you sure you want to delete this bed?')) {
                $.ajax({
                    url: `{{ route("beds.delete") }}?bedId=` + bedId,
                    type: 'GET',
                    data: { _token: csrfToken },
                    success: function(res) {
                        // console.log(res,bedId);
                        if(res['status'] == 1){
                            loadBeds(roomId);
                        }
                    }
                });
            }
        }

    </script>



@endsection