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

        <div id="content" class="panel-body" style="padding: 0px 10px 10px 10px;font-size: 14px;font-family: 'Calibri';">

            @if(!empty($records))
            @foreach($records as $key => $record)    

            <div class="row {{ ($key > 0)? 'page-break' : '' }}" data-username="{{ $record->fname }}_{{ $record->lname }}" >
                <div class="col-sm-12">

                    <div class="row">
                        <div class="col-xs-8 text-left">
                            <h6>EN: <strong>{{ $record->event_name }}</strong></h6>
                        </div>
                        <div class="col-xs-4 text-right">
                            <h6>RegId - <strong>{{ $record->reg_id }}</strong></h6>
                        </div>
                    </div>


                <table class="table table-sm table-bordered">
                    @php
                        $fields = [];

                        if(!empty($record->photo)) $fields[] = ['Profile Picture', '<img src="'.asset('register/photo/'.$record->photo).'"  onerror="this.style.display=\'none\'"  alt="Profile Picture" width="125" height="140" style="object-fit: cover; border: 1px solid #ccc;" >'];
                        if(!empty($record->fname)) $fields[] = ['Name', $record->fname . ' ' . $record->lname];
                        if(!empty($record->name_dlaw)) $fields[] = ['Daughter-in-law Name', $record->name_dlaw];
                        if(!empty($record->name_inlaw)) $fields[] = ['Mother-in-law Name', $record->name_inlaw];
                        if(!empty($record->photo_dlaw)) $fields[] = ['Daughter-in-law Photo', '<img src="'.asset('register/photo/'.$record->photo_dlaw).'"  onerror="this.style.display=\'none\'"  alt="Daughter-in-law Picture" width="125" height="140" style="object-fit: cover; border: 1px solid #ccc;" >'];
                        if(!empty($record->photo_inlaw)) $fields[] = ['Mother-in-law Photo', '<img src="'.asset('register/photo/'.$record->photo_inlaw).'"  onerror="this.style.display=\'none\'"  alt="Mother-in-law Picture" width="125" height="140" style="object-fit: cover; border: 1px solid #ccc;" >'];
                        if(!empty($record->mobile_dlaw)) $fields[] = ['Daughter-in-law Mobile', $record->mobile_dlaw];
                        if(!empty($record->mobile_inlaw)) $fields[] = ['Mother-in-law Mobile', $record->mobile_inlaw];
                        if(!empty($record->age_dlaw)) $fields[] = ['Daughter-in-law Age', $record->age_dlaw];
                        if(!empty($record->age_mlaw)) $fields[] = ['Mother-in-law Age', $record->age_mlaw];
                        if(!empty($record->gender)) $fields[] = ['Gender', $record->gender];
                        if(!empty($record->age)) $fields[] = ['Age', $record->age];
                        if(!empty($record->mobile)) $fields[] = ['Mobile', $record->mobile];
                        if(!empty($record->address)) $fields[] = ['Address', $record->address . ', ' . $record->address1 . ', ' . $record->city . ', ' . $record->state . ', ' . $record->zipcode];
                        if(!empty($record->email)) $fields[] = ['Email', $record->email];
                        if(!empty($record->marital)) $fields[] = ['Marital Status', $record->marital];
                        if(!empty($record->education)) $fields[] = ['Education', $record->education];
                        if(!empty($record->occupation)) $fields[] = ['Occupation', $record->occupation];
                        if(!empty($record->association)) $fields[] = ['Association', $record->association];
                        if(!empty($record->member)) $fields[] = ['Member', $record->member];
                        if(!empty($record->agency_name)) $fields[] = ['Agency Name', $record->agency_name];
                        if(!empty($record->visit_purpose)) $fields[] = ['Visit Purpose', $record->visit_purpose];
                        if(!empty($record->duration)) $fields[] = ['Duration', $record->duration];
                        if(!empty($record->accomodation)) $fields[] = ['Accomodation', $record->accomodation];
                        if(!empty($record->total_people)) $fields[] = ['Total People', $record->total_people];
                        if(!empty($record->arrival_date)) $fields[] = ['Arrival Date', date('d/m/Y H:i:s', strtotime($record->arrival_date))];
                        if(!empty($record->departure_date)) $fields[] = ['Departure Date', date('d/m/Y H:i:s', strtotime($record->departure_date))];
                        if(!empty($record->reference)) $fields[] = ['Reference', $record->reference];
                        if(!empty($record->comments)) $fields[] = ['Comments', $record->comments];
                        if(!empty($record->participated)) $fields[] = ['Participated?', $record->participated];
                        if(!empty($record->expected)) $fields[] = ['Expected', $record->expected];
                        if(!empty($record->specific_learn)) $fields[] = ['Specific Learn', $record->specific_learn];
                        if(!empty($record->reg_type)) $fields[] = ['Registration Type', $record->reg_type];
                        if(!empty($record->studied)) $fields[] = ['Studied', $record->studied];
                        if(!empty($record->part_sadhana)) $fields[] = ['Participated in Sadhana', $record->part_sadhana];
                        if(!empty($record->goal_sadhana)) $fields[] = ['Sadhana Goal', $record->goal_sadhana];
                        if(!empty($record->designation)) $fields[] = ['Designation', $record->designation];
                        if(!empty($record->zone_center)) $fields[] = ['Zone Center', $record->zone_center];
                        if(!empty($record->sanidhya_before)) $fields[] = ['Sanidhya Before', $record->sanidhya_before];
                        if(!empty($record->sangh_name)) $fields[] = ['Sangh Name', $record->sangh_name];
                        if(!empty($record->tap_sadhana)) $fields[] = ['Tap Sadhana', $record->tap_sadhana];
                        if(!empty($record->seva_types)) $fields[] = ['Seva Participate', $record->seva_types];
                        if(!empty($record->seva_skills)) $fields[] = ['Seva Skills', $record->seva_skills];
                        if(!empty($record->seva_why)) $fields[] = ['Seva Why', $record->seva_why];

                    @endphp

                    @for($i = 0; $i < count($fields); $i += 2)
                        <tr>
                            <th>{{ $fields[$i][0] }}</th>
                            <td>{!! $fields[$i][1] !!}</td>

                            @if(isset($fields[$i + 1]))
                                <th>{{ $fields[$i + 1][0] }}</th>
                                <td colspan="2">{!! $fields[$i + 1][1] !!}</td>
                            @else
                                <th></th><td colspan="2"></td>
                            @endif
                        </tr>
                    @endfor

                    @if($record->sub_members->isNotEmpty())
                    <tr class="trbg">
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Mobile</th>
                    </tr>
                    @foreach($record->sub_members as $key => $val)
                    <tr>
                        <td><img src="{{ asset('register/photo/'.$val['photo']) }}" onerror="this.style.display='none'"  alt="Photo{{$key}}" width="125" height="140" style="object-fit: cover; border: 1px solid #ccc;"></td>
                        <td>{{ $val['name'] }}</td>
                        <td>{{ $val['age'] }}</td>
                        <td>{{ $val['gender'] }}</td>
                        <td>{{ $val['mobile'] }}</td>
                    </tr>
                    @endforeach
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
    .trbg {
        background: #eee;
        border-top: 2px solid #000;
    }

    #content {
        /* Remove fixed height and overflow */
        padding: 10px;
    }

    .profile-picture {
        width: auto;
        height: 100px;
    }

    .page-break {
        page-break-before: always;
    }

    .row {
        page-break-inside: avoid !important;
    }

    table, tr, td, th {
        page-break-inside: avoid !important;
    }


    @media print {
        .no-print {
            display: none;
        }

        .page-break {
            page-break-before: always !important;
        }

        tr, td, th, table {
            page-break-inside: avoid !important;
        }
    }
</style>
@endsection



@section('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>

    // function downloadPDF() {
    //     const element = document.getElementById("content");

    //     const firstUserRow = element.querySelector(".row[data-username]");
    //     const username = firstUserRow ? firstUserRow.getAttribute("data-username") : "user";
    //     const timestamp = new Date().toISOString().replace(/[-T:]/g, '_').split('.')[0];

    //     // Wait for all images to load
    //     Promise.all(Array.from(document.images).map(img => {
    //         if (img.complete) return Promise.resolve();
    //         return new Promise(resolve => {
    //             img.onload = img.onerror = resolve;
    //         });
    //     })).then(() => {
    //         html2pdf()
    //             .from(element)
    //             .set({
    //                 margin: 10,
    //                 filename: `${username}_${timestamp}.pdf`,
    //                 image: { type: 'jpeg', quality: 0.98 },
    //                 html2canvas: {
    //                     scale: 2,
    //                     useCORS: true,
    //                     logging: true,
    //                     allowTaint: false
    //                 },
    //                 jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
    //                 pagebreak: { mode: ['css', 'legacy'], avoid: ['.no-print', '.avoid-break'] }
    //             })
    //             .save();
    //     });
    // }

    function downloadPDF() {

        const rows = document.querySelectorAll(".row[data-username]");

        // Wait for all images to load
        Promise.all(Array.from(document.images).map(img => {
            if (img.complete) return Promise.resolve();
            return new Promise(resolve => {
                img.onload = img.onerror = resolve;
            });
        })).then(() => {
            rows.forEach((row, index) => {
                const username = row.getAttribute("data-username") || `user_${index}`;
                const timestamp = new Date().toISOString().replace(/[-T:]/g, '_').split('.')[0];

                html2pdf()
                    .from(row)
                    .set({
                        margin: 10,
                        filename: `${username}_${timestamp}.pdf`,
                        image: { type: 'jpeg', quality: 0.98 },
                        html2canvas: {
                            scale: 2,
                            useCORS: true,
                            allowTaint: false
                        },
                        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
                        pagebreak: { mode: ['css', 'legacy'], avoid: ['.no-print', '.avoid-break'] }
                    })
                    .save();
            });
        });
    }


</script>

@endsection



