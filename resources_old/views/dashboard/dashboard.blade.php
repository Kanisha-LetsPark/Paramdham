@extends('layout.app')

@section('title') Dashboard @endsection



@section('content')


    <div class="panel">

        <div class="panel-body">

            <div class="row">
                <div class="col-sm-12">

                    <div class="form-inline">

                        <div class="form-group">
                            <select onchange="setEventSession({location:this.value})" class="form-control">
                                <option value="" disabled>Location</option>
                                <option value="">ALL</option>
                                @if(!empty($location))
                                @foreach($location as $val)
                                <option value="{{ $val->id }}" @if(session('selected_location') == $val->id) selected @endif >{{ $val->name }}</option>
                                @endforeach
                                @endif
                            </select>
                            @error('location') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>


    <div class="row">
        <div class="metr">
            <a class="metrostyle d-today" href="{{ route('dash_detail',['fdate' => date('Y-m-d'),'tdate' => date('Y-m-d')]) }}">
                <span class="fa fa-calendar-o"></span>
                <span class="number" id="today">0</span>
                <span>Registered today</span>
            </a>
            <a class="metrostyle d-yesterday" href="{{ route('dash_detail',['fdate' => date('Y-m-d',strtotime('-1 day')),'tdate' => date('Y-m-d',strtotime('-1 day'))]) }}">
                <span class="fa fa-calendar"></span>
                <span class="number" id="yesterday">0</span>
                <span>Registered yesterday</span>
            </a>
            <a class="metrostyle d-week" href="{{ route('dash_detail',['fdate' => date('Y-m-d',strtotime('monday this week')),'tdate' => date('Y-m-d',strtotime('sunday this week'))]) }}">
                <span class="fa fa-calendar"></span>
                <span class="number" id="week">0</span>
                <span>Registered this week</span>
            </a>
            <a class="metrostyle d-month" href="{{ route('dash_detail',['fdate' => date('Y-m-01'),'tdate' => date('Y-m-t')]) }}">
                <span class="fa fa-calendar"></span>
                <span class="number" id="month">0</span>
                <span>Registered this month</span>
            </a>
        </div>
    </div>


    <div class="row row-flex">
        <div class="col-responsive">
            <a href="{{ route('dash_detail',['type' => 'EFORM']) }}">
            <div class="dashboard-card bg-eform">
                <i class="glyphicon glyphicon-edit"></i>
                <h3 id="eform">0</h3>
                <p>Registered from EFORM</p>
            </div>
            </a>
        </div>
        <div class="col-responsive">
            <a href="{{ route('dash_detail',['type' => 'SPOT']) }}">
            <div class="dashboard-card bg-spot">
                <i class="glyphicon glyphicon-map-marker"></i>
                <h3 id="spot">0</h3>
                <p>Registered from SPOT</p>
            </div>
            </a>
        </div>
        <div class="col-responsive">
            <a href="{{ route('dash_detail',['type' => 'CONFIRMED']) }}">
            <div class="dashboard-card bg-confirmed">
                <i class="glyphicon glyphicon-ok-circle"></i>
                <h3 id="confirmed">0</h3>
                <p>Confirmed</p>
            </div>
            </a>
        </div>
        <div class="col-responsive">
            <a href="{{ route('dash_detail',['gender' => 'MALE']) }}">
            <div class="dashboard-card bg-male">
                <i class="glyphicon glyphicon-user"></i>
                <h3 id="male">0</h3>
                <p>Male</p>
            </div>
            </a>
        </div>
        <div class="col-responsive">
            <a href="{{ route('dash_detail',['gender' => 'FEMALE']) }}">
            <div class="dashboard-card bg-female">
                <i class="glyphicon glyphicon-user"></i>
                <h3 id="female">0</h3>
                <p>Female</p>
            </div>
            </a>
        </div>

        <div class="col-responsive">
            <a href="{{ route('dash_detail',['type' => 'BED_ALLOT']) }}">
            <div class="dashboard-card bg-allocated">
                <i class="glyphicon glyphicon-bed"></i>
                <h3 id="bed_alloted">0</h3>
                <p>Beds Allocated</p>
            </div>
            </a>
        </div>
        <div class="col-responsive">
            <a href="{{ route('dash_detail',['type' => 'BED_NOTALLOT']) }}">
            <div class="dashboard-card bg-pending">
                <i class="glyphicon glyphicon-time"></i>
                <h3 id="bed_pend_allot">0</h3>
                <p>Pending Allotments</p>
            </div>
            </a>
        </div>

        <div class="col-responsive">
            <a href="{{ route('dash_detail',['type' => 'CANCELLED']) }}">
            <div class="dashboard-card bg-cancelled">
                <i class="glyphicon glyphicon-remove"></i>
                <h3 id="cancelled">0</h3>
                <p>Cancelled</p>
            </div>
            </a>
        </div>

        <div class="col-responsive">
            <a href="{{ route('dash_detail',['type' => 'YET_CONFIRM']) }}">
            <div class="dashboard-card bg-yet-confirm">
                <i class="glyphicon glyphicon-exclamation-sign"></i>
                <h3 id="yet_confirmed">0</h3>
                <p>Yet to Confirm</p>
            </div>
            </a>
        </div>

        <!-- <div class="col-responsive">
            <a href="{{ route('dash_detail',['type' => 'CHECKIN']) }}">
            <div class="dashboard-card bg-checkin">
                <i class="glyphicon glyphicon-log-in"></i>
                <h3 id="check_in">0</h3>
                <p>Check-In</p>
            </div>
            </a>
        </div>

        <div class="col-responsive">
            <a href="{{ route('dash_detail',['type' => 'CHECKOUT']) }}">
            <div class="dashboard-card bg-checkout">
                <i class="glyphicon glyphicon-log-out"></i>
                <h3 id="check_out">0</h3>
                <p>Check-Out</p>
            </div>
            </a>
        </div> -->

    </div>


    <div class="row">

        <div class="col-sm-6">

            <div class="panel">
                <div class="panel-body">
                    <table class="table table-sm table-bordered table-hover">
                        <thead>
                            <tr>
                                <th colspan="2">
                                    <div class="text-center text-info">Arrival</div>
                                </th>
                            </tr>
                            <tr>
                                <th class="text-secondary"> <a href="{{ route('dash_detail',['type' => 'ARR','fdate' => date('Y-m-d'),'tdate' => date('Y-m-d')]) }}"> Today: <span class="text-warning" id="today_arrival">0</span>  </a> </th>
                                <th class="text-secondary"> <a href="{{ route('dash_detail',['type' => 'ARR','fdate' => date('Y-m-d',strtotime('+1 day')),'tdate' => date('Y-m-d',strtotime('+1 day'))]) }}"> Tomorrow: <span class="text-warning" id="tomorrow_arrival">0</span> </a> </th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

        </div>

        <div class="col-sm-6">

            <div class="panel">
                <div class="panel-body">
                    <table class="table table-sm table-bordered table-hover">
                        <thead>
                            <tr>
                                <th colspan="2">
                                    <div class="text-center text-info">Departure</div>
                                </th>
                            </tr>
                            <tr>
                                <th class="text-secondary"> <a href="{{ route('dash_detail',['type' => 'DEP','fdate' => date('Y-m-d'),'tdate' => date('Y-m-d')]) }}"> Today: <span class="text-warning" id="today_departure">0</span>  </a> </th>
                                <th class="text-secondary"> <a href="{{ route('dash_detail',['type' => 'DEP','fdate' => date('Y-m-d',strtotime('+1 day')),'tdate' => date('Y-m-d',strtotime('+1 day'))]) }}"> Tomorrow: <span class="text-warning" id="tomorrow_departure">0</span> </a> </th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

        </div>

    </div>


@endsection

@section('styles')


@endsection


@section('scripts')

<script>

    $(document).ready(function() {

        function loadData(data = {}) {
            $.get('{{ route("dashboard") }}', data, function(res) {
                // console.log(res);
                if (res['status'] == 1) {
                    const datas = res['data'];
                    $('#today').text(datas.today_count);
                    $('#yesterday').text(datas.yesterday_count);
                    $('#week').text(datas.week_count);
                    $('#month').text(datas.month_count);

                    $('#eform').text(datas.reg_eform);
                    $('#spot').text(datas.reg_spot);
                    $('#confirmed').text(datas.confirmed);
                    $('#male').text(datas.gender_male);
                    $('#female').text(datas.gender_female);
                    $('#bed_alloted').text(datas.bed_alloted);
                    $('#bed_pend_allot').text(datas.bed_pend_allot);
                    $('#cancelled').text(datas.cancelled);
                    $('#yet_confirmed').text(datas.yet_confirmed);
                    $('#check_in').text(datas.check_in);
                    $('#check_out').text(datas.check_out);
                    $('#today_arrival').text(datas.today_arrival);
                    $('#tomorrow_arrival').text(datas.tomorrow_arrival);
                    $('#today_departure').text(datas.today_departure);
                    $('#tomorrow_departure').text(datas.tomorrow_departure);
                }
            });
        }

        // Load data initially when the page loads
        loadData();

        // Function to set event session and reload data
        window.setEventSession = function(data) {

            data['_token'] = '{{ csrf_token() }}';

            $.ajax({
                url: '{{ route("session_setting") }}', // Route to set session
                type: 'POST',
                data: data,
                success: function(response) {
                    if (response['status'] == 1) {
                        loadData(); // Reload data after session is set
                    }
                },
                error: function(xhr) {
                    console.error('Error updating session:', xhr);
                }
            });
        };

    });

</script>

@endsection



