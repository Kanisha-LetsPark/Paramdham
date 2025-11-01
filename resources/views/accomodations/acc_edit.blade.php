@extends('layout.app')

@section('title') Registered @endsection



@section('content')

    <!-- date and time -->
    <div class="panel">

        <div class="panel-heading">
           <h5 class="panel-title">{{ $tags }}</h5>
            <div class="heading-elements">
                <a href="{{ url()->previous() }}" class="btn btn-sm btn-warning">Back</a>
            </div>
        </div>

        <div  class="panel-body">

            <div class="row">
                <div class="col-sm-6">

                    <form action="{{ route('acc_update') }}" class="form-horizontal" method="post">

                        @csrf

                        <input type="text" hidden name="id" value="{{ $id }}">

                        <table class="table table-bordered">
                            <tr>
                                <th colspan="2" class="h6">Name: <mark>{{ $name }}</mark> | RegId: <mark>{{ $regId }} </mark></th>
                            </tr>
                            <tr>
                                <th >Arriavel Date</th>
                                <td>
                                    <input type="datetime-local" name="arrival_date" class="form-control"
                                        placeholder="Arrival Date to Paramdham" id="arrivalDateInput"
                                        value="{{ $record->arrival_date ? \Carbon\Carbon::parse($record->arrival_date)->format('Y-m-d\TH:i') : '' }}"
                                        @if(!empty($isCheckin) && $isCheckin == 1)
                                            disabled readonly style="background-color:#e9ecef; cursor:not-allowed;"
                                        @endif
                                    >
                                </td>
                            </tr>
                            <tr>
                                <th >Departure Date</th>
                                <td >
                                    <input type="datetime-local" name="departure_date" class="form-control"
                                        placeholder="Departure Date from Paramdham" id="departureDateInput"
                                         value="{{ $record->departure_date ? \Carbon\Carbon::parse($record->departure_date)->format('Y-m-d\TH:i') : '' }}">
                                </td>
                            </tr>
                            <tr class="text-center">
                                <td colspan="2"><button type="submit" class="btn btn-sm btn-success">Update</button></td>
                            </tr>
                        </table>

                    </form>

                </div>
            </div>



        </div>
    </div>



@endsection

@section('styles')



@endsection



@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const arrivalInput = document.getElementById('arrivalDateInput');
        const departureInput = document.getElementById('departureDateInput');

        if (arrivalInput.value) {
            departureInput.min = arrivalInput.value;
        }

        arrivalInput.addEventListener('change', function () {
            departureInput.min = this.value;

            // If already selected departure date is before new arrival
            if (departureInput.value && departureInput.value < this.value) {
                alert("Departure date cannot be before arrival date.");
                departureInput.value = ''; // clear it
            }
        });

        departureInput.addEventListener('change', function () {
            if (arrivalInput.value && this.value < arrivalInput.value) {
                alert("Departure date must be after arrival date.");
                this.value = ''; // clear invalid input
            }
        });
    });
</script>
@endsection



