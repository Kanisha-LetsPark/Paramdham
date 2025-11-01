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
                
            </div>
        </div>

        <div class="panel-body">

            <div>
                <h3>Manage Buildings</h3>

                <div class="form-inline">
                    <select name="location" id="location" class="form-control">
                        <option value="" selected>Location</option>
                        @if(!empty($location))
                        @foreach($location as $val)
                        <option value="{{ $val->id }}" >{{ $val->name }}</option>
                        @endforeach
                        @endif
                    </select>
                    <input type="text" id="buildingName" class="form-control" placeholder="Building Name">
                    <button id="addBuilding" class="btn btn-sm btn-primary">Add Building</button>
                </div>
                <hr>

                <h4><u>Existing Buildings</u></h4>
                <div class="table-responsive">
                    <table class="my-table" style="width:100%;text-align:center;">
                        <thead>
                            <th>Location</th>
                            <th>Building Name</th>
                            <th>Status</th>
                            <th>Room</th>
                            <th>Action</th>
                        </thead>
                        <tbody id="buildingList">

                        </tbody>
                    </table>
                </div>
            </div>

        </div>



   
    </div>
    <!-- /highlighting rows and columns -->




@endsection

@section('scripts')


<script>
        $(document).ready(function () {


            // Function to load buildings for the selected event
            loadBuildings();
            function loadBuildings() {
                $.ajax({
                    url: '{{ route("buildings") }}',
                    type: 'GET',
                    success: function (res) {
                        if(res['status'] == 1){

                            $('#buildingList').empty();

                            const location = res['location'];

                            res['data'].forEach(function (building) {

                                let locationOptions = '<option value="" selected>Location</option>';
                                location.forEach(item => {
                                    locationOptions += `<option value="${item.id}" ${item.id == building.location ? 'selected' : ''}>${item.name}</option>`;
                                });

                                $('#buildingList').append(`
                                    <tr class="building" data-id="${building.id}">
                                        <td>
                                            <select class="form-control loc-name" disabled>${locationOptions}</select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control building-name" value="${building.name}" disabled>
                                        </td>
                                        <td>
                                            <button class="label ${(building.status == 0)? 'label-default' : 'label-success' } statusBuilding" data-status="${(building.status == 0)? 0 : 1}">${(building.status == 0)? 'Inactive' : 'Active' }</button>
                                        </td>
                                        <td>
                                            <button class="label label-info roomBuilding">Rooms</button>
                                        </td>
                                        <td>
                                            <button class="label label-info editBuilding"><i class="icon-pencil"></i></button>
                                            <button class="label label-warning closeEdit" style="display: none;"><i class="icon-close2"></i></button>
                                            <button class="label label-success updateBuilding" style="display: none;">Update</button>
                                            <button class="label label-danger deleteBuilding"><i class="icon-trash-alt"></i></button>
                                        </td>
                                    </tr>
                                `);
                            });
                        }
                    }
                });
            }

            // Make editable
            $(document).on('click', '.editBuilding', function () {
                const row = $(this).closest('tr');
                row.find('.loc-name').prop('disabled', false);
                row.find('.building-name').prop('disabled', false);
                $(this).hide(); // Hide Edit button
                row.find('.closeEdit').show(); 
                row.find('.updateBuilding').show(); // Show Update button
            });

            // Close edit
            $(document).on('click', '.closeEdit', function () {
                const row = $(this).closest('tr');

                // Reset the fields to their original values
                // const buildingId = row.data('id');
                // const originalLocation = location.find(item => item.id == row.find('.loc-name').val());
                // row.find('.loc-name').val(originalLocation ? originalLocation.id : '');
                // row.find('.building-name').val(row.find('.building-name').attr('value'));

                // Disable the fields and toggle button visibility
                row.find('.loc-name').prop('disabled', true);
                row.find('.building-name').prop('disabled', true);
                row.find('.updateBuilding').hide(); // Hide Update button
                $(this).hide(); // Hide Close button
                row.find('.editBuilding').show(); // Show Edit button
            });

            // Add building
            $('#addBuilding').click(function () {
                const buildingName = $('#buildingName').val();
                const location = $('#location').val();

                if(buildingName == ""){
                    alert('Field building name is empty');
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: '{{ route("build_add") }}',
                    data: {
                        name: buildingName,
                        location: location,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (res) {

                        if(res['status'] == 1){

                            const data = res['data'];

                            const location = res['location'];

                            let locationOptions = '<option value="" selected>Location</option>';
                            location.forEach(item => {
                                locationOptions += `<option value="${item.id}" ${item.id == data.location ? 'selected' : ''}>${item.name}</option>`;
                            });


                            $('#buildingList').prepend(`
                                 <tr class="building" data-id="${data.id}">
                                        <td>
                                            <select class="form-control loc-name" disabled>${locationOptions}</select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control building-name" value="${data.name}" disabled>
                                        </td>
                                        <td>
                                            <button class="label ${(data.status == 0)? 'label-default' : 'label-success' } statusBuilding" data-status="${(data.status == 0)? 0 : 1}">${(data.status == 0)? 'Inactive' : 'Active' }</button>
                                        </td>
                                        <td>
                                            <button class="label label-info roomBuilding">Rooms</button>
                                        </td>
                                        <td>
                                            <button class="label label-info editBuilding"><i class="icon-pencil"></i></button>
                                            <button class="label label-warning closeEdit" style="display: none;"><i class="icon-close2"></i></button>
                                            <button class="label label-success updateBuilding" style="display: none;">Update</button>
                                            <button class="label label-danger deleteBuilding"><i class="icon-trash-alt"></i></button>
                                        </td>
                                    </tr>
                            `);
                            $('#buildingName').val(''); 
                            $('#location').val('');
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
                            });
                            return;
                        }
                    },
                    error: function () {
                        alert('Error creating building.');
                    }
                });
            });

            // Update building
            $(document).on('click', '.updateBuilding', function () {
                const buildingElement = $(this).closest('.building');
                const buildingId = buildingElement.data('id');
                const buildingName = buildingElement.find('.building-name').val();
                const locName = buildingElement.find('.loc-name').val();

                $.ajax({
                    type: 'PUT',
                    url: '{{ route("build_update") }}',
                    data: {
                        id: buildingId,
                        name: buildingName,
                        location:locName,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (res) {
                        if(res['status'] == 1){
                            swal({
                                title: "",
                                text: res['message'],
                                icon: "success",
                                timer: 2000,
                                buttons: false
                            })
                        }
                    },
                    error: function () {
                        alert('Error updating building.');
                    }
                });
            });

            // Delete building
            $(document).on('click', '.deleteBuilding', function () {

                const buildingElement = $(this).closest('.building');
                const buildingId = buildingElement.data('id');

                swal('Are you sure to delete building',{
                    buttons: {
                        cancel: true,
                        confirm: "Confirm",
                    },
                }).then(function(result){
                    if(result){

                        $.ajax({
                            type: 'GET',
                            url: '{{ route("build_delete") }}?id=' + buildingId,
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function (res) {
                                if(res['status'] == 1){
                                    buildingElement.remove();
                                    swal({
                                        title: "",
                                        text: res['message'],
                                        icon: "success",
                                        timer: 2000,
                                        buttons: false
                                    });
                                }
                            },
                            error: function () {
                                alert('Error deleting building.');
                            }
                        });

                    }
                });
            });

            // Builing status
            $(document).on('click', '.statusBuilding', function () {

                const buildingElement = $(this).closest('.building');
                const buildingId = buildingElement.data('id');

                let status = $(this).data('status');

                // console.log(status);

                let status_ = (status == 1)? "Account Inactivate" : "Account Activated";

                if(status == 0 || status == 1){

                    swal('Are you sure to '+status_+' ?',{
                        buttons: {
                            cancel: true,
                            confirm: "Confirm",
                        },
                    }).then(function(result){

                        if(result){

                            $.ajax({
                                type: 'POST',
                                url: '{{ route("build_status") }}',
                                data: {
                                    status: status,
                                    id: buildingId,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function (res) {
                                    if(res['status'] == 1){
                                        loadBuildings();
                                        swal({
                                            title: "",
                                            text: res['message'],
                                            icon: "success",
                                            timer: 2000,
                                            buttons: false
                                        })
                                    }
                                },
                                error: function () {
                                    alert('Error');
                                }
                            });

                        }
                    });

                }
            });

            // Rooms link
            $(document).on('click', '.roomBuilding', function () {
                const buildingElement = $(this).closest('.building');
                const buildingId = buildingElement.data('id');

                window.location.href = "{{ route('rooms.index') }}?building_id="+buildingId;

            });


        });
    </script>




@endsection

