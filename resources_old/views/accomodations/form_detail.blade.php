@extends('layout.app')

@section('title') Registered @endsection



@section('content')

    <!-- date and time -->
    <div class="panel">

        <div class="panel-heading no-print">
            <br>
            <div class="heading-elements">
                <a href="{{ url()->previous() }}" class="btn btn-sm btn-warning">Back</a>
                <!-- <button class="btn btn-sm btn-secondary" onclick="window.print()">Print Profile</button> -->
                <button class="btn btn-sm btn-secondary" onclick="downloadPDF()">Download PDF</button>
            </div>
        </div>

        <div id="content" class="panel-body" style="padding: 0px 20px 20px 20px">

            @if(!empty($records))
            @foreach($records as $key => $record)    

            <div class="row {{ ($key > 0)? 'page-break' : '' }}">
                <div class="col-sm-12">

                    <h6 class="text-center">Registered Id - {{  $record->reg_id }}</h6>

                    <table class="table table-sm table-bordered">
                        <tr>
                            <th>Profile Picture</th>
                            <td>
                                <img src="{{ asset('register/photo/'.$record->photo) }}" alt="Profile Picture" class="img-thumbnail profile-picture">
                            </td>
                        </tr>
                        <tr>
                            <th>Registred Id</th>
                            <td>{{ $record->reg_id }}</td>
                        </tr>
                        <tr>
                            <th>Source of Registered</th>
                            <td>{{ $record->source }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $record->fname }} {{ $record->lname }}</td>
                        </tr>
                        <tr>
                            <th>Gender</th>
                            <td>{{ $record->gender }}</td>
                        </tr>
                        <tr>
                            <th>Age</th>
                            <td>{{ $record->age }}</td>
                        </tr>
                        <tr>
                            <th>Mobile</th>
                            <td>{{ $record->mobile }}</td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>{{ $record->address }},{{ $record->address1 }},{{ $record->city }}, {{ $record->state }}, {{ $record->zipcode }}</td>
                        </tr>

                        @if(!empty($record->emobile))
                        <tr>
                            <th>Emergency Contact</th>
                            <td>{{ $record->emobile }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->relationship))
                        <tr>
                            <th>Relationship with Emergency Contact</th>
                            <td>{{ $record->relationship }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->email))
                        <tr>
                            <th>Email</th>
                            <td>{{ $record->email }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->marital))
                        <tr>
                            <th>Marital Status</th>
                            <td>{{ $record->marital }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->education))
                        <tr>
                            <th>Education</th>
                            <td>{{ $record->education }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->occupation))
                        <tr>
                            <th>Occupation</th>
                            <td>{{ $record->occupation }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->association))
                        <tr>
                            <th>Association</th>
                            <td>{{ $record->association }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->member))
                        <tr>
                            <th>Member</th>
                            <td>{{ $record->member }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->agency_name))
                        <tr>
                            <th>Agency Name</th>
                            <td>{{ $record->agency_name }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->visit_purpose))
                        <tr>
                            <th>Visit Purpose</th>
                            <td>{{ $record->visit_purpose }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->duration))
                        <tr>
                            <th>Duration</th>
                            <td>{{ $record->duration }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->accomodation))
                        <tr>
                            <th>Accomodation</th>
                            <td>{{ $record->accomodation }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->total_people))
                        <tr>
                            <th>Total People</th>
                            <td>{{ $record->total_people }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->arrival_date))
                        <tr>
                            <th>Arrival Date</th>
                            <td>{{ $record->arrival_date }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->departure_date))
                        <tr>
                            <th>Departure Date</th>
                            <td>{{ $record->departure_date }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->created_at))
                        <tr>
                            <th>Registered Date</th>
                            <td>{{ $record->created_at }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->reference))
                        <tr>
                            <th>Reference</th>
                            <td>{{ $record->reference }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->comments))
                        <tr>
                            <th>Comments</th>
                            <td>{{ $record->comments }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->participated))
                        <tr>
                            <th>Participated?</th>
                            <td>{{ $record->participated }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->expected))
                        <tr>
                            <th>Expected</th>
                            <td>{{ $record->expected }}</td>
                        </tr>
                        @endif

                        @if(!empty($record->specific_learn))
                        <tr>
                            <th>Specific Learn</th>
                            <td>{{ $record->specific_learn }}</td>
                        </tr>
                        @endif
                        
                    </table>
                </div>
            </div>

            @endforeach
            @endif

        </div>
    </div>



@endsection

@section('styles')

    <style>

        @media print {
            .no-print {
                display: none;
            }
        }
        .container {
            margin-top: 20px;
        }
        .profile-picture {
            /* width: 150px; */
            height: 150px;
        }

        .page-break {
            page-break-before: always; /* Forces a new page */
        }

    </style>

@endsection


@section('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>

    function downloadPDF() {

        const element = document.getElementById("content");

        const timestamp = new Date().toISOString().replace(/[-T:]/g, '_').split('.')[0]; 

        html2pdf()
            .from(element)
            .set({
                margin: 10,
                filename: `user_detail_${timestamp}.pdf`,
                pagebreak: { mode: ['css', 'legacy'] } // Enables CSS page breaks
            })
            .save();
    }

</script>


@endsection



