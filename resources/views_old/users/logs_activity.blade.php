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

        @include('users.menu')

        <div class="panel-heading">
            <!-- <h5 class="panel-title">{{ $tags }}</h5> -->
            <!-- <div class="heading-elements">

            </div> -->
            <div class="form-inline form-group">
                <label for="user-select">{{ $tags }}:</label>
                <select id="user-select" class="form-control">
                    <option value="" selected disabled>--Select User--</option>
                    @if(!empty($users))
                    @foreach($users as $val)
                    <option value="{{ $val->id }}">{{ $val->name }}</option>
                    @endforeach
                    @endif
                </select>
            </div>
        </div>

        <div class="panel-body">

            <div id="activity-timeline" class="timeline">
                <!-- Timeline items will be injected here -->
            </div>


            <button id="load-more" style="display:none;" class="btn btn-primary">Load More</button>


        </div>



   
    </div>
    <!-- /highlighting rows and columns -->




@endsection

@section('styles')
<style>

/* General Styles */
body {
    background-color: #f5f5f5;
}

/* Activity List Container */
.activity-list {
    padding: 20px 0;
}

/* Activity Item */
.activity-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding: 10px;
    background: white;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

/* Activity Badge */
.activity-badge {
    width: 30px;
    height: 30px;
    background: #007bff; /* Bootstrap primary color */
    color: white;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-right: 15px;
}

/* Activity Details */
.activity-details {
    flex-grow: 1;
}

/* Activity Header */
.activity-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Activity Time */
.activity-time {
    font-size: 12px;
    color: #999;
}

/* Load More Button */
#load-more {
    margin-top: 20px;
    padding: 10px 20px;
    font-size: 16px;
}


.activity-item {
    padding: 10px;
    margin: 5px 0;
    border-radius: 5px;
}

.activity-created {
    background-color: #d4edda; /* Light green */
    border-left: 5px solid #28a745; /* Green */
}

.activity-accessed {
    background-color: #cce5ff; /* Light blue */
    border-left: 5px solid #007bff; /* Blue */
}

.activity-updated {
    background-color: #fff3cd; /* Light yellow */
    border-left: 5px solid #ffc107; /* Yellow */
}

.activity-deleted {
    background-color: #f8d7da; /* Light red */
    border-left: 5px solid #dc3545; /* Red */
}


</style>
@endsection

@section('scripts')


<script>

    $(function(){


        let page = 1;
        const limit = 100;
        let selectedUser = '';

        // Function to fetch user activity
        function fetchUserActivity() {
            $.ajax({
                url: '{{ route("logs.index") }}',
                type: 'GET',
                data: {
                    user_id: selectedUser,
                    limit: limit,
                    page: page
                },
                success: function (response) {

                    // console.log(response);
                    // return;

                    renderTimeline(response.activities);

                    // Show or hide the "Load More" button based on response
                    if (!response.hasMore) {
                        $('#load-more').hide();  // Hide button if no more data
                    } else {
                        $('#load-more').show();  // Show button if more data is available
                    }
                }
            });
        }

        // Render activity data to the row list
        function renderTimeline(activities) {
            let activityList = '';

            // Iterate directly over the activities array
            $.each(activities, function(index, log) {
                // Determine the color class and icon based on the activity type
                let colorClass;
                let icon;

                switch (log.type) {
                    case 'Created':
                        colorClass = 'activity-created';
                        icon = 'glyphicon glyphicon-plus'; // Plus icon for created
                        break;
                    case 'Accessed':
                        colorClass = 'activity-accessed';
                        icon = 'glyphicon glyphicon-eye-open'; // Eye icon for accessed
                        break;
                    case 'Updated':
                        colorClass = 'activity-updated';
                        icon = 'glyphicon glyphicon-pencil'; // Pencil icon for updated
                        break;
                    case 'Deleted':
                        colorClass = 'activity-deleted';
                        icon = 'glyphicon glyphicon-trash'; // Trash icon for deleted
                        break;
                    default:
                        colorClass = '';
                        icon = 'glyphicon glyphicon-question-sign'; // Default icon
                }

                // Add the activity item to the list
                activityList += `
                    <div class="activity-item ${colorClass}">
                        <div class="activity-badge">
                            <span class="${icon}"></span>
                        </div>
                        <div class="activity-details">
                            <div class="activity-header">
                                <span class="activity-time">${log.created_at || 'N/A'}</span>
                                <h5>${log.type}</h5>
                                <h5>${log.path}</h5>
                            </div>
                            <p>${log.activity}</p>
                        </div>
                    </div>
                `;
            });

            $('#activity-timeline').append(activityList);
        }




        // On change of user selection
        $('#user-select').change(function () {
            // console.log("sss");
            selectedUser = $(this).val();
            page = 1;  // Reset page on user change
            $('#activity-timeline').empty();  // Clear current timeline
            fetchUserActivity();
        });

        // Load more button click event
        $('#load-more').click(function () {
            page++;  // Increase page count to load the next set
            fetchUserActivity();
        });


    });
    
</script>


@endsection

