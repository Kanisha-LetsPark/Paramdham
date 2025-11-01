$(function(){

    // base url
    const baseUrl = document.head.querySelector('meta[name="base-url"]').getAttribute('content');
    const csrfToken = document.head.querySelector('meta[name="csrf-token"]').getAttribute('content');


    // Allocate modal
    $('#bedModalOpen').on('click',function(){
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
        $('.selectBuild').removeClass('active btn-success'); 
        $('#room-list').empty();

        // check status of selected records
        // Collect the IDs of the selected rows
        var selectedIds = [];
        $('.row-checkbox:checked').each(function() {
            const rowId = $(this).val(); // Get the ID from the hidden column
            selectedIds.push(rowId);
        });
        // console.log(selectedIds);
        if(selectedIds.length > 0){
            $.post(`${baseUrl}/admin/check_acc_status`, { users:selectedIds,_token:csrfToken }, function(res) {
                

                // allow confirm required to continue if self required allocation
                if (res['status'] == 0 && res['continue'] == 1) {
                    swal({
                        text: res.message,
                        icon: "warning",
                        buttons: {
                            cancel: "Cancel",
                            confirm: {
                                text: "Continue",
                                value: true,
                            }
                        },
                        dangerMode: true
                    }).then((proceed) => {
                        if (proceed) {
                            $('#bedModal').modal('show');
                        }
                    });
                    return;
                }
                // End


                // console.log(res);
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
                $('#bedModal').modal('show');
            });
        }
        // end

    });


    // Select building
    $('.selectBuild').on('click', function () {

        const buildId = $(this).data('ids');
        // console.log(buildId);

        // Change the color of the clicked button
        $('.selectBuild').removeClass('active btn-success');

        $(this).addClass('active btn-success');

        if (buildId != "") {
            $.get(`${baseUrl}/admin/room_fetch`, { buildId: buildId }, function (res) {

                $('#room-list').empty();

                if (res['status'] == 1) {
                    let html = `<hr>`;
                    const data = res['data'];

                    data.forEach((item, index) => {

                        if(parseInt(item.bed_count) > 0 && parseInt(item.avail_bed_count) > 0){
                            html += `<div class="room-card mb-3 shadow-sm" style="border:2px ${item.room_gender_color} dotted">`;
                            html += `<div class="card-body">`;
                            // html += `<h5 class="room-card-title">${item.room_name}  <span class="badge badge-success ml-2">${item.avail_bed_count} Beds</span>  <span class="badge badge-primary ml-2">${item.bed_count} Beds Total</span>  <span style="color:${item.lead_color};">${item.lead_name}</span></h5>`;
                             html += `<h5 class="room-card-title" style="overflow:hidden;">
                            ${item.room_name} &nbsp;
                                <span style="color:${item.room_gender_color};">${item?.room_gender ?? ''}</span>&nbsp;
                                <span class="badge badge-success ml-2">${item.avail_bed_count} Beds</span>&nbsp;
                                <span class="badge badge-primary ml-2">Total: ${item.bed_count} Beds</span>&nbsp;
                                <span style="color:${item.lead_color};">${item?.lead_name ?? ''}</span>
                            </h5>`;
                            html += `<div class="btn-group btn-group-toggle mt-2" data-toggle="buttons">`;

                            item.beds.forEach((bed) => {

                                const isAllocated = bed.is_allocated ? true : false;
                                const isChanged = bed.bed_changed? true : false;

                                html += `
                                    <label class="btn ${isAllocated ? (isChanged? 'btn-warning' : 'btn-danger') : 'btn-outline-secondary'} m-1" title="${isAllocated ? 'This bed is already allocated' : ''}" ${isAllocated ? 'disabled' : ''}>
                                        <input type="checkbox" autocomplete="off" class="bed-checkbox" value="${buildId}-${item.room_id}-${bed.bed_id}"  ${isAllocated ? 'disabled' : ''} > ${bed.bed_name}
                                    </label>`;
                            });

                            html += `</div>`;
                            html += `</div>`;
                            html += `</div>`;
                        }
                    });

                    $('#room-list').append(html);
                }

                if(res['status'] == 0){
                    $('#room-list').html(`<span class="text-danger">${res['message']}</span>`);
                }


            });
        }
    });
    
    // // Select only one bed, remove previously selected beds
    // $(document).on('change', '.bed-checkbox', function () {
    //     // Get the value of the currently selected bed
    //     const currentSelectedBed = $(this).val();
        
    //     // Deselect all other previously selected beds
    //     $('.bed-checkbox:checked').each(function () {
    //         const bedValue = $(this).val();
    //         if (bedValue !== currentSelectedBed) {
    //             $(this).prop('checked', false); // Uncheck the previously selected beds
    //             $(this).closest('label').removeClass('active'); // Remove active class from the previous label
    //         }
    //     });
    
    //     // Add active class to the currently selected bed's label
    //     $(this).closest('label').addClass('active');
    
    //     // Update the selected beds array (only the current one will be selected)
    //     const selectedBeds = [];
    //     $('.bed-checkbox:checked').each(function () {
    //         selectedBeds.push($(this).val());
    //     });
    
    //     // console.log('Selected Beds:', selectedBeds);
    // });

    // Ensure only one bed is selected at a time
    $(document).on('change', '.bed-checkbox', function () {
        // If the current checkbox is being selected
        if ($(this).is(':checked')) {
            // Uncheck all other bed-checkboxes
            $('.bed-checkbox').not(this).prop('checked', false).closest('label').removeClass('active');
            
            // Add active class to the current checkbox's label
            $(this).closest('label').addClass('active');
        } else {
            // If unchecked, remove the active class
            $(this).closest('label').removeClass('active');
        }

        // Update the selected beds array (only one will be selected)
        const selectedBeds = $('.bed-checkbox:checked').map(function () {
            return $(this).val();
        }).get();

        // console.log('Selected Bed:', selectedBeds);
    });

    
    
    
    
    
    
    


    // Submit modal
    $('#submitBed').on('click', function () {

        // Collect the IDs of the selected rows
        var selectedIds = [];
        $('.row-checkbox:checked').each(function() {
            const rowId = $(this).val(); // Get the ID from the hidden column
            selectedIds.push(rowId);
        });

        let selectedBeds = [];
        // Collect all checked bed values
        $('.bed-checkbox:checked').each(function () {
            selectedBeds.push($(this).val());
        });

        if(selectedBeds.length == 0){
            swal({
                icon:'warning',
                text: "Please select beds",
                type: 'Warning!',
                timer: 2000,
                buttons: false
            });
            return;
        }

        // check one row one bed
        if(selectedBeds.length !== selectedIds.length){
            swal({
                icon:'warning',
                text: "Please select beds according to each user",
                type: 'Warning!',
                timer: 2000,
                buttons: false
            });
            return;
        }

        // console.log("Selected Beds:", selectedBeds);
        // console.log("Selected Rows:", selectedIds);
        // return;

        // Here you can send selectedBeds to the server or handle it as needed
        $.post(`${baseUrl}/admin/allocate_beds`, { beds: selectedBeds,users:selectedIds,_token:csrfToken }, function(res) {
            // Handle response
            if(res.status == 1) {
                $('#dataTable').DataTable().ajax.reload();
                $('#room-list').empty();
                $('#bedModal').modal('hide'); 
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
        });
    });



});