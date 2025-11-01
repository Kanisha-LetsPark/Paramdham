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

            <label for="">Select Building Name:</label><br>
            <div class="btn-group" role="group" aria-label="Button Group">
                @if(!empty($buildings))
                @foreach($buildings as $val)
                <button type="button" class="btn btn-default selectBuild" data-ids="{{ $val->id }}">{{ $val->name }}</button>
                @endforeach
                @endif  
            </div>

            
            <div style="padding-top:10px;" id="room-list"></div>


        </div>



   
    </div>
    <!-- /highlighting rows and columns -->




@endsection

@section('scripts')

<script type="text/javascript">

  $(function () {

    // base url
    const baseUrl = document.head.querySelector('meta[name="base-url"]').getAttribute('content');
    const csrfToken = document.head.querySelector('meta[name="csrf-token"]').getAttribute('content');
  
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

                    let total_beds = 0;
                    let avail_beds = 0;

                    html = `<div class="text-center">
                    <span class="label label-success">Avail Beds: <strong style="font-size:12px;font-weight:bold;color:#fff;" id="avail_beds">0</strong> </span> &nbsp;&nbsp;
                    <span class="label label-warning">Occupied Beds: <strong style="font-size:12px;font-weight:bold;color:#fff;" id="occ_beds">0</strong> </span> &nbsp;&nbsp;
                    <span class="label label-primary">Total Beds: <strong style="font-size:12px;font-weight:bold;color:#fff;" id="total_beds">0</strong> </span> 
                    </div>`;

                    const data = res['data'];

                    data.forEach((item, index) => {

                        avail_beds += parseInt(item.avail_bed_count);
                        total_beds += parseInt(item.bed_count);

                        html += `<div class="room-card mb-3 shadow-sm border-0">`;
                        html += `<div class="card-body">`;
                        html += `<h5 class="room-card-title">${item.room_name} <span class="badge badge-success ml-2">${item.avail_bed_count} Beds</span>  <span class="badge badge-primary ml-2">Total: ${item.bed_count} Beds</span>    <span style="color:${item.lead_color};">${item?.lead_name ?? ''}</span></h5>`;
                        html += `<div class="btn-group btn-group-toggle mt-2" data-toggle="buttons">`;

                        item.beds.forEach((bed) => {

                            const isAllocated = bed.is_allocated ? true : false;
                            const isChanged = bed.bed_changed? true : false;

                            html += `
                                <label class="btn ${isAllocated ? (isChanged? 'btn-warning' : 'btn-danger') : 'btn-outline-secondary inactive'} m-1" title="${isAllocated ? 'This bed is already allocated' : ''}" ${isAllocated ? 'disabled' : ''}>
                                    <input type="checkbox" autocomplete="off" class="bed-checkbox" value="${buildId}-${item.room_id}-${bed.bed_id}"  ${isAllocated ? 'disabled' : ''} > ${bed.bed_name}
                                </label>`;
                        });

                        html += `</div>`;
                        html += `</div>`;
                        html += `</div>`;
                    });

                    $('#room-list').append(html);
                    $('#total_beds').text(total_beds);
                    $('#avail_beds').text(avail_beds);
                    $('#occ_beds').text(total_beds - avail_beds);
                }

                if(res['status'] == 0){
                    $('#room-list').html(`<span class="text-danger">${res['message']}</span>`);
                }


            });
        }
    });

  });
  
</script>




@endsection

