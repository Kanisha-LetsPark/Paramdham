@extends('registration.app')

@section('title') Registration Form @endsection


@section('content')

<div class="py-4">

    <div class="text-center">
        <!-- <p style="color: #bd4b31;">{{ !empty($record->header_name)? $record->header_name : '' }} </p> -->
        <!-- <img class="d-block mx-auto mb-4" src="{{ !empty($record->header_logo)? asset('events/'.$record->header_logo) : '' }}" alt="Logo"
            style="width:30%;height:auto;"> -->
        <p style="text-align: center;">

            @if(!empty($record->header_subtext))
            <span style="font-family: 'Source Serif 4', serif;">
                <span style="font-size: clamp(1rem, 4vw, 2.5rem); color: #8e8776;"><strong> {{ $record->header_subtext }}  </strong></span>
            </span><br>
            @endif

            @if(!empty($record->header_subtext2))
            <span style="font-family: 'Source Serif 4', serif;">
                <span style="font-size: clamp(1rem, 4vw, 2.5rem); color: #8e8776;"><strong> {{ $record->header_subtext2 }}  </strong></span>
            </span><br>
            @endif

            @if(!empty($record->header_subtext3))
            <span style="font-family: 'Source Serif 4', serif;">
                <span style="font-size: clamp(1rem, 4vw, 2.5rem); color: #8e8776;"><strong> {{ $record->header_subtext3 }}  </strong></span>
            </span><br>
            @endif

        </p>
    </div>
    <hr>

    <div class="row">

        <div class="col-md-12 col-lg-12 col-12">

            <form id="myForm" action="{{ route('reg_store') }}" autocomplete="off" enctype="multipart/form-data" method="post">

                @csrf

                <input type="hidden" name="event_id" value="{{ !empty($record->event_id)? $record->event_id : '' }}">

                <input type="hidden" name="utm_source" value="{{ !empty($utm_source)? $utm_source : '' }}">
                <input type="hidden" name="utm_medium" value="{{ !empty($utm_medium)? $utm_medium : '' }}">
                <input type="hidden" name="utm_campaign" value="{{ !empty($utm_campaign)? $utm_campaign : '' }}">


                @if(in_array('REGFOR',$fields))
                <div class="row mb-3">
                    <label for="photo" class="col-sm-2 col-form-label">Register For <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        @if(!empty($regTypes))
                        @foreach($regTypes as $key => $val)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="reg_type" id="reg_type_{{ $key }}" value="{{ $val->name }}">
                            <label class="form-check-label" for="reg_type_{{ $key }}">{{ $val->name }}</label>
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>
                @endif

                @if(in_array('PHOTO',$fields))
                <div class="row mb-3">
                    <label for="photo" class="col-sm-2 col-form-label">Photograph <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="file" name="photo" class="form-control" id="photo" accept=".jpg, .jpeg, .png, image/jpeg, image/png">
                    </div>
                </div>
                @endif

                @if(in_array('PHOTO_CAPTURE', $fields))
                    <div class="row form-group mb-3">
                        <label for="photo_capture" class="col-sm-2 col-form-label">Photograph <span
                            class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <div id="photo-capture-capture-btn">
                                <button type="button" class="btn btn-sm btn-primary" onclick="openCamera('photo_capture')">Capture Photo</button>
                            </div>

                            <div id="photo_capture-preview-container" style="display: none;" class="mt-2">
                                <img id="photo_capture-preview" class="img-thumbnail mb-2" style="max-width: 200px;">
                                <br>
                                <button type="button" class="btn btn-sm btn-warning" onclick="removeCaptured('photo_capture')">Remove Photo</button>
                            </div>

                            <input type="hidden" name="photo_capture" id="photo_capture">
                            
                        </div>
                    </div>
                @endif

                @if(in_array('FN',$fields) || in_array('LN',$fields))
                <div class="row mb-3">
                    <label for="fname" class="col-sm-2 col-form-label">Name <span class="text-danger">*</span></label>
                    @if(in_array('FN',$fields))
                    <div class="col-sm-5">
                        <input type="text" name="fname" class="form-control mb-2" id="fname" placeholder="First Name">
                    </div>
                    @endif
                    @if(in_array('LN',$fields))
                    <div class="col-sm-5">
                        <input type="text" name="lname" class="form-control" placeholder="Last Name">
                    </div>
                    @endif
                </div>
                @endif

                @if(in_array('NAME_DLAW',$fields))
                <div class="row mb-3">
                    <label for="name_dlaw" class="col-sm-2 col-form-label">Name: Daughter-in-law <span class="text-danger">*</span></label>
                    <div class="col-sm-5">
                        <input type="text" name="name_dlaw" class="form-control mb-2" id="name_dlaw" placeholder="Name: Daughter-in-law">
                    </div>
                </div>
                @endif

                @if(in_array('NAME_INLAW',$fields))
                <div class="row mb-3">
                    <label for="name_inlaw" class="col-sm-2 col-form-label">Name: Mother-in-law <span class="text-danger">*</span></label>
                    <div class="col-sm-5">
                        <input type="text" name="name_inlaw" class="form-control mb-2" id="name_inlaw" placeholder="Name: Mother-in-law">
                    </div>
                </div>
                @endif

                @if(in_array('AGE_DLAW',$fields))
                <div class="row mb-3">
                    <label for="age_dlaw" class="col-sm-2 col-form-label">Age: Daughter-in-law <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" inputmode="numeric" maxlength="2" name="age_dlaw" class="form-control"
                            placeholder="Age: Daughter-in-low" id="age_dlaw">
                    </div>
                </div>
                @endif

                @if(in_array('AGE_MLAW',$fields))
                <div class="row mb-3">
                    <label for="age_mlaw" class="col-sm-2 col-form-label">Age: Mother-in-law <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" inputmode="numeric" maxlength="2" name="age_mlaw" class="form-control"
                            placeholder="Age: Mother-in-low" id="age_mlaw">
                    </div>
                </div>
                @endif

                @if(in_array('PHOTO_DLAW',$fields))
                <div class="row mb-3">
                    <label for="photo_dlaw" class="col-sm-2 col-form-label">Photograph: Daughter-in-law <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="file" name="photo_dlaw" class="form-control" id="photo_dlaw" accept=".jpg, .jpeg, .png, image/jpeg, image/png">
                    </div>
                </div>
                @endif

                @if(in_array('PHOTO_INLAW',$fields))
                <div class="row mb-3">
                    <label for="photo_inlaw" class="col-sm-2 col-form-label">Photograph: Mother-in-law <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="file" name="photo_inlaw" class="form-control" id="photo_inlaw" accept=".jpg, .jpeg, .png, image/jpeg, image/png">
                    </div>
                </div>
                @endif

                
                @if(in_array('MOBILE_DLAW',$fields))
                <div class="row mb-3">
                    <label for="mobile_dlaw" class="col-sm-2 col-form-label">Mobile#: Daughter-in-law <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="tel" inputmode="numeric" name="mobile_dlaw" class="form-control" placeholder="Mobile" id="mobile_dlaw">
                        <span id="dlaw_error-message" style="color: red; display: none;">Invalid phone number</span>
                    </div>
                </div>
                @endif

                @if(in_array('MOBILE_INLAW',$fields))
                <div class="row mb-3">
                    <label for="mobile_inlaw" class="col-sm-2 col-form-label">Mobile#: Mother-in-law <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="tel" inputmode="numeric" name="mobile_inlaw" class="form-control" placeholder="Mobile" id="mobile_inlaw">
                        <span id="inlaw_error-message" style="color: red; display: none;">Invalid phone number</span>
                    </div>
                </div>
                @endif

                @if(in_array('GENDER',$fields))
                <div class="row mb-3">
                    <label for="" class="col-sm-2 col-form-label">Gender <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="inlineRadio1" value="Male">
                            <label class="form-check-label" for="inlineRadio1">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="inlineRadio2" value="Female">
                            <label class="form-check-label" for="inlineRadio2">Female</label>
                        </div>
                    </div>
                </div>
                @endif

                @if(in_array('AGE',$fields))
                <div class="row mb-3">
                    <label for="age" class="col-sm-2 col-form-label">Age <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" inputmode="numeric" maxlength="2" name="age" class="form-control"
                            placeholder="Age" id="age">
                    </div>
                </div>
                @endif

                @if(in_array('ADDRS',$fields))
                <div class="row mb-3">
                    <label for="address" class="col-sm-2 col-form-label">Address <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" name="address" class="form-control mb-2" placeholder="Street Address"
                            id="address">
                        <input type="text" name="address1" class="form-control mb-2" placeholder="Street Address Line2"
                            id="">
                        <div class="row">
                            <div class="col-6 col-sm-6">
                                <input type="text" name="city" class="form-control mb-2" placeholder="City" id="">
                            </div>
                            <div class="col-6 col-sm-6">
                                <input type="text" name="state" class="form-control mb-2" placeholder="State / Province"
                                    id="">
                            </div>
                            <div class="col-6 col-sm-6">
                                <input type="text" name="zipcode" class="form-control mb-2"
                                    placeholder="Postal / Zip Code" id="">
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if(in_array('MOBILE',$fields))
                <div class="row mb-3">
                    <label for="mobile" class="col-sm-2 col-form-label">Mobile <span
                            class="text-danger">*</span></label>
                    <!-- <div class="col-sm-10">
                        <input type="tel" inputmode="numeric" name="mobile" class="form-control" placeholder="Mobile"
                            id="mobile">
                    </div> -->
                    <div class="col-sm-10">
                        <input type="tel" inputmode="numeric" name="mobile" class="form-control" placeholder="Mobile" id="mobile">
                        <span id="error-message" style="color: red; display: none;">Invalid phone number</span>
                    </div>
                </div>
                @endif

                @if(in_array('EMOBILE',$fields))
                <div class="row mb-3">
                    <label for="emobile" class="col-sm-2 col-form-label">Emergency Contact <span
                            class="text-danger">*</span></label>
                    <!-- <div class="col-sm-10">
                        <input type="tel" inputmode="numeric" name="mobile" class="form-control" placeholder="Mobile"
                            id="mobile">
                    </div> -->
                    <div class="col-sm-10">
                        <input type="tel" inputmode="numeric" name="emobile" class="form-control" placeholder="Emergency Mobile" id="emobile">
                        <span id="em_error-message" style="color: red; display: none;">Invalid phone number</span>
                    </div>
                </div>
                @endif

                @if(in_array('RELATIONSHIP',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Relationship with Emergency Contact <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" name="relationship" class="form-control"
                            placeholder="Relationship with Emergency Contact">
                    </div>
                </div>
                @endif

                @if(in_array('EMAIL',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Email <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="email" name="email" class="form-control"
                            placeholder="example@gmail.com">
                    </div>
                </div>
                @endif

                @if(in_array('MARITAL',$fields))
                <div class="row mb-3">
                    <label for="" class="col-sm-2 col-form-label">Marital Status <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="marital" id="married"
                                value="Married">
                            <label class="form-check-label" for="married">Married</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="marital" id="unmarried"
                                value="Unmarried">
                            <label class="form-check-label" for="unmarried">Unmarried</label>
                        </div>
                    </div>
                </div>
                @endif

                @if(in_array('EDUCATION',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Education <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" name="education" class="form-control"
                            placeholder="Education">
                    </div>
                </div>
                @endif
                

                @if(in_array('OCCUPATION',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Occupation <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" name="occupation" class="form-control"
                            placeholder="Occupation">
                    </div>
                </div>
                @endif

                @if(in_array('ASN',$fields))
                <!-- Associations -->
                <div class="row mb-3">
                    <label for="association" class="col-sm-2 col-form-label">Association <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <select class="form-control" id="association" name="association">
                            <option value="">Select Association</option>
                            <option value="Gurubhakts">Gurubhakts</option>
                            <option value="Other Guests">Other Guests</option>
                            <option value="Agency">Agency</option>
                        </select>
                    </div>
                </div>
                @endif

                @if(in_array('MM',$fields))
                <!-- Radio Buttons Section (Hidden Initially) -->
                <div class="row mb-3 hidden" id="radio-buttons-section">
                    <label class="col-sm-2 col-form-label">Member of Which Mission <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="row">
                            @if(!empty($gurubhakth))
                            @foreach($gurubhakth as $key => $v)
                            <div class="col-12 col-sm-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="member" id="member_{{ $key }}"
                                        value="{{ $v }}">
                                    <label class="form-check-label" for="member_{{ $key }}">{{ $v }}</label>
                                </div>
                            </div>
                            @endforeach
                            <div class="col-12 col-sm-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="member" id="optionOther"
                                        value="Other">
                                    <label class="form-check-label" id="otherLabel" for="optionOther">
                                        <span id="otherLabelText">Other</span>
                                        <input type="text" name="other_value" class="hidden editable" id="otherInput" value="">
                                    </label>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                @if(in_array('ASN',$fields))
                <!-- Agency -->
                <div class="row mb-3 hidden" id="agency-section">
                    <label class="col-sm-2 col-form-label">Agency Name <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" name="agency_name" class="form-control" placeholder="Agency Name">
                    </div>
                </div>
                <!-- End associations -->
                @endif

                @if(in_array('PV',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Purpose of your visit to Paramdham <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" name="visit_purpose" class="form-control"
                            placeholder="Purpose of your visit to Paramdham">
                    </div>
                </div>
                @endif

                @if(in_array('SD',$fields))
                <div class="row mb-3">
                    <label for="" class="col-sm-2 col-form-label">Accomodation Duration <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="duration" id="Short_Term"
                                value="Short Term">
                            <label class="form-check-label" for="Short_Term">Short Term</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="duration" id="Long_Stay"
                                value="Long Stay">
                            <label class="form-check-label" for="Long_Stay">Long Stay</label>
                        </div>
                    </div>
                </div>
                @endif

                @if(in_array('AR',$fields))
                <!-- Accomodation  -->
                <div class="row mb-3">
                    <label for="" class="col-sm-2 col-form-label">Accomodation <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="accomodation" id="required_"
                                value="Required">
                            <label class="form-check-label" for="required_">Required</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="accomodation" id="Self_Arranged"
                                value="Self Arranged">
                            <label class="form-check-label" for="Self_Arranged">Self Arranged</label>
                        </div>
                    </div>
                </div>
                @endif

                @if(in_array('NPA',$fields))
                <!-- Self Arranged people -->
                <div class="row mb-3 hidden" id="self_arranged_people">
                    <label class="col-sm-2 col-form-label">Number of people Arriving<span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <select name="total_people_arrive" id="" class="form-control">
                        @for($i=0;$i<=10;$i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                        </select>
                    </div>
                </div>
                <!-- Accomodation Required -->
                <div class="row mb-3 hidden" id="required-section">
                    <label class="col-sm-2 col-form-label">Number of people accompanying you (not including yourself)<span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="number" min="0" inputmode="numeric" name="total_people" id="total_people"
                            class="form-control" placeholder="Number of people accompanying you (not including yourself)">
                        <p id="error" class="text-danger hidden">Input should not be greater than the maximum value: 4!
                        </p>
                    </div>
                </div>
                @endif

                @if(in_array('PDS',$fields))
                <div class="row mb-3 hidden" id="table-persons" style="background: #ddd;">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>&nbsp;</th>
                                    <th scope="col" style="width:400px;">Photo</th>
                                    <th scope="col" style="width:400px;">Name</th>
                                    <th scope="col" style="width:400px;">Age</th>
                                    <th scope="col" style="width:400px;">Gender</th>
                                    <th scope="col" style="width:400px;">Mobile #</th>
                                </tr>
                            </thead>
                            <tbody id="dynamicRows">

                            </tbody>
                        </table>
                    </div>
                    <div id="validationError" class="text-danger hidden">Please fill out all fields before submitting.</div>
                </div>
                <!-- End accomodation -->
                @endif


                @if(in_array('AD',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Arrival Date <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        @php
                            $minDateTime = date('Y-m-d\TH:i');
                            $maxDateTime = !empty($record->start_at) ? date('Y-m-d\TH:i', strtotime('-1 day', strtotime($record->start_at))) : '';
                        @endphp

                        <input type="datetime-local" 
                            name="arrival_date" 
                            class="form-control"
                            placeholder="Arrival Date to Paramdham" 
                            required 
                            id="arrivalDateInput"
                            @if($record->is_start_end == 1 && !empty($record->start_at))
                                max="{{ $maxDateTime }}"
                            @else
                                min="{{ $minDateTime }}"
                            @endif
                        >

                    </div>
                </div>
                @endif

                @if(in_array('DD',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Departure Date <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="datetime-local" name="departure_date" class="form-control"
                            placeholder="Departure Date from Paramdham" required id="departureDateInput"
                            @if($record->is_start_end == 1 && !empty($record->end_at))
                            min="{{ !empty($record->end_at)? $record->end_at : '' }}"
                            @else
                            min="{{ date('Y-m-d\TH:i') }}"
                            @endif 
                            >
                    </div>
                </div>
                @endif

                @if(in_array('PARTICIPATED',$fields))
                <div class="row mb-3">
                    <label for="" class="col-sm-2 col-form-label">Have you participated in any such shibir / program before <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="participated" id="participated_yes"
                                value="Yes">
                            <label class="form-check-label" for="participated_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="participated" id="participated_no"
                                value="No">
                            <label class="form-check-label" for="participated_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-3 hidden" id="required-participated">
                    <label class="col-sm-2 col-form-label">Where and in whose sanidhya <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" name="participated_val" class="form-control" placeholder="Where and in whose sanidhya">
                    </div>
                </div>
                @endif

                @if(in_array('EXPECTED',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">What do you expect from this shibir <span
                            class="text-danger"></span></label>
                    <div class="col-sm-10">
                        <input type="text" name="expected" class="form-control" placeholder="What do you expect from this shibir">
                    </div>
                </div>
                @endif

                @if(in_array('SPECIFIC_LEARN',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Is there any specific subject / topic that you wish to learn about <span
                            class="text-danger"></span></label>
                    <div class="col-sm-10">
                        <input type="text" name="specific_learn" class="form-control" placeholder="Is there any specific subject / topic that you wish to learn about">
                    </div>
                </div>
                @endif


                @if(in_array('STUDIED',$fields))
                <div class="row mb-3">
                    <label for="" class="col-sm-2 col-form-label">Have you studied anything related to Jainism? <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="studied" id="studied_yes"
                                value="Yes">
                            <label class="form-check-label" for="studied_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="studied" id="studied_no"
                                value="No">
                            <label class="form-check-label" for="studied_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-3 hidden" id="required-studied">
                    <label class="col-sm-2 col-form-label">If Yes, what have you studied? <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" name="studied_val" class="form-control" placeholder="what have you studied?">
                    </div>
                </div>
                @endif

                @if(in_array('PART_SADHANA',$fields))
                <div class="row mb-3">
                    <label for="" class="col-sm-2 col-form-label">Have you ever been a part of such sadhana before? <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="part_sadhana" id="part_sadhana_yes" value="Yes">
                            <label class="form-check-label" for="part_sadhana_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="part_sadhana" id="part_sadhana_no" value="No">
                            <label class="form-check-label" for="part_sadhana_no">No</label>
                        </div>
                    </div>
                </div>
                @endif

                @if(in_array('GOAL_SADHANA',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">What is your goal behind joining the 11 days Bhaav Saiyam Sadhana? <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" name="goal_sadhana" class="form-control" placeholder="What is your goal behind joining the 11 days Bhaav Saiyam Sadhana?">
                    </div>
                </div>
                @endif

                @if(in_array('DESIGNATION',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Designation at sankul? <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="row">
                            @if(!empty($designations))
                            @foreach($designations as $key => $v)
                            <div class="col-12 col-sm-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="designation" id="designation_{{ $key }}"
                                        value="{{ $v->name }}">
                                    <label class="form-check-label" for="designation_{{ $key }}">{{ $v->name }}</label>
                                </div>
                            </div>
                            @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                @if(in_array('ZONE_CENTER',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Zone & Center <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <select name="zone_center" class="form-control" id="">
                            <option value="" disabled selected>Select</option>
                            @foreach($zones as $zone => $centers)
                                <option disabled style="font-weight: bold;color: #333;background-color: #f0f0f0;">{{ $zone }}</option>
                                @foreach($centers as $center)
                                    <option value="{{ $zone }}|{{ $center->center }}">{{ $center->center }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                </div>
                @endif

                @if(in_array('SANIDHYA_BEFORE',$fields))
                <div class="row mb-3">
                    <label for="" class="col-sm-2 col-form-label">Have you Attended Parvadhiraj Paryushan in Param Gurudev's Sanidhya Before? <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sanidhya_before" id="sanidhya_yes"
                                value="Yes">
                            <label class="form-check-label" for="sanidhya_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sanidhya_before" id="sanidhya_no"
                                value="No">
                            <label class="form-check-label" for="sanidhya_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-3 hidden" id="required-sanidhya-before">
                    <label class="col-sm-2 col-form-label">If Yes, which year? <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" inputmode="numeric" maxlength="4" name="sanidhya_before_val" class="form-control" placeholder="which year?">
                    </div>
                </div>
                @endif

                @if(in_array('SANGH_NAME',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Name of you sangh <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" name="sangh_name" class="form-control" placeholder="Sangh Name">
                    </div>
                </div>
                @endif

                @if(in_array('TAP_SADHANA',$fields))
                <div class="row mb-3" id="tap-sadhana">
                    <label class="col-sm-2 col-form-label">Tap Sadhana <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="row">
                            @if(!empty($tapsadhana))
                            @foreach($tapsadhana as $key => $v)
                            <div class="col-12 col-sm-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tap_sadhana" id="tap_sadhana_{{ $key }}"
                                        value="{{ $v->name }}">
                                    <label class="form-check-label" for="tap_sadhana_{{ $key }}">{{ $v->name }}</label>
                                </div>
                            </div>
                            @endforeach
                            <div class="col-12 col-sm-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tap_sadhana" id="optionOther-tap-sadhana"
                                        value="Other">
                                    <label class="form-check-label" for="optionOther-tap-sadhana">
                                        <span id="otherLabelText-tap-sadhana">Other</span>
                                        <input type="text" name="tap_sadhana_value" class="hidden editable" id="otherInput-tap-sadhana" value="">
                                    </label>
                                </div>
                            </div>
                            @endif

                        </div>
                    </div>
                </div>
                @endif


                @if(in_array('SEVA_TYPES', $fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">In which Seva would you like to participate?<span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="row">
                            @if(!empty($sevak))
                                @foreach($sevak as $key => $v)
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="seva_types[]" id="seva_types_{{ $key }}" value="{{ $v->name }}">
                                        <label class="form-check-label" for="seva_types_{{ $key }}">{{ $v->name }}</label>
                                    </div>
                                </div>
                                @endforeach
                                <div class="col-12 col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="optionOther-seva">
                                        <label class="form-check-label" for="optionOther-seva">
                                            <span id="otherLabelText-seva">Others</span>
                                        </label>
                                        <input type="text" name="seva_types[]" class="form-control mt-2 d-none" id="otherInput-seva" placeholder="Enter other seva">
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                @if(in_array('SEVA_SKILLS',$fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Do you have specific Skills or experience that would assist you in seva? <span
                            class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" name="seva_skills" class="form-control"
                            placeholder="Do you have specific Skills or experience that would assist you in seva?">
                    </div>
                </div>
                @endif

                @if(in_array('SEVA_WHY', $fields))
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">
                        Why do you want to participate in this seva? <span class="text-danger">*</span>
                    </label>
                    <div class="col-sm-10">
                        <textarea name="seva_why" class="form-control" rows="4" placeholder="Why do you want to participate in this seva?"></textarea>
                    </div>
                </div>
                @endif




                @if(in_array('NOTES',$fields))
                <hr>
                <div class="form-input-wide">
                    <div class="form-html" data-component="text" tabindex="0">
                        <p><span style="text-decoration: underline; font-size: 12pt;"><strong>Important information:</strong></span></p>
                        {!! !empty($record->notes)? $record->notes : '' !!}
                    </div>
                </div>

                <hr>
                <div class="form-check termsConditions-wrapper mb-3">
                    <input type="checkbox" class="form-check-input" id="userInput" name="checkbox" required>
                    <label class="form-check-label" for="userInput">
                        I Agree To Dos/Don’ts/Rules/Guidelines
                    </label>
                    <span class="text-danger"> * </span>
                </div>
                @endif

                <hr>

                <!-- Errors -->
                <div id="errorMessages"></div>

                <div class="text-center pt-4">
                    <button type="submit" class="btn btn-secondary w-50" id="submitBtn">Submit</button>
                </div>

                
            </form>

        </div>
    </div>

</div>

@endsection

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
<style>
.hidden {
    display: none;
}

.editable {
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    padding: 0.375rem 0.75rem;
    width: 100%;
}
</style>
@endsection


@section('scripts')

<!-- Include JS -->
<script src="{{ asset('assets/camera-capture.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

@if(in_array('MOBILE',$fields))
<script>
// Initialize intl-tel-input on the phone input field
const input = document.querySelector("#mobile");
const iti = window.intlTelInput(input, {
    alert("validations");
    initialCountry: "auto", // Auto-select country
    geoIpLookup: function(callback) {
        // Use ipinfo.io to get the user's IP-based country
        fetch('https://ipinfo.io/json')
            .then(response => response.json())
            .then(data => {
                const countryCode = data.country ? data.country.toLowerCase() :
                    'in'; // Fallback to 'us' if country not detected
                callback(countryCode);
            })
            .catch(() => callback("in")); // Fallback to 'us' on error
    },
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js", // Provides number formatting and validation
});

 // Phone number validation
 const errorMessage = document.getElementById("error-message");

input.addEventListener("blur", function () {
    if (iti.isValidNumber()) {
        // Valid phone number
        errorMessage.style.display = "none";
        // console.log("Valid phone number:", iti.getNumber());
    } else {
        // Invalid phone number
        errorMessage.style.display = "block";
        errorMessage.textContent = "Invalid phone number for " + iti.getSelectedCountryData().name;
        toggleSubmitButton();
    }
});

</script>
@endif

@if(in_array('EMOBILE',$fields))
<script>
// Initialize intl-tel-input on the phone input field
const em_input = document.querySelector("#emobile");
const em_iti = window.intlTelInput(em_input, {
    initialCountry: "auto", // Auto-select country
    geoIpLookup: function(callback) {
        // Use ipinfo.io to get the user's IP-based country
        fetch('https://ipinfo.io/json')
            .then(response => response.json())
            .then(data => {
                const countryCode = data.country ? data.country.toLowerCase() :
                    'in'; // Fallback to 'us' if country not detected
                callback(countryCode);
            })
            .catch(() => callback("in")); // Fallback to 'us' on error
    },
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js", // Provides number formatting and validation
});

 // Phone number validation
 const em_errorMessage = document.getElementById("em_error-message");

em_input.addEventListener("blur", function () {
    if (em_iti.isValidNumber()) {
        // Valid phone number
        em_errorMessage.style.display = "none";
        // console.log("Valid phone number:", iti.getNumber());
    } else {
        // Invalid phone number
        em_errorMessage.style.display = "block";
        em_errorMessage.textContent = "Invalid phone number for " + em_iti.getSelectedCountryData().name;
        toggleSubmitButton();
    }
});

</script>
@endif

@if(in_array('MOBILE_DLAW',$fields))
<script>
    // Initialize intl-tel-input on the phone input field
    const dlaw_input = document.querySelector("#mobile_dlaw");
    const dlaw_iti = window.intlTelInput(dlaw_input, {
        initialCountry: "auto", // Auto-select country
        geoIpLookup: function(callback) {
            // Use ipinfo.io to get the user's IP-based country
            fetch('https://ipinfo.io/json')
                .then(response => response.json())
                .then(data => {
                    const countryCode = data.country ? data.country.toLowerCase() :
                        'in'; // Fallback to 'us' if country not detected
                    callback(countryCode);
                })
                .catch(() => callback("in")); // Fallback to 'us' on error
        },
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js", // Provides number formatting and validation
    });

    // Phone number validation
    const dlaw_errorMessage = document.getElementById("dlaw_error-message");

    dlaw_input.addEventListener("blur", function () {
        if (dlaw_iti.isValidNumber()) {
            // Valid phone number
            dlaw_errorMessage.style.display = "none";
            // console.log("Valid phone number:", iti.getNumber());
        } else {
            // Invalid phone number
            dlaw_errorMessage.style.display = "block";
            dlaw_errorMessage.textContent = "Invalid phone number for " + dlaw_iti.getSelectedCountryData().name;
            toggleSubmitButton();
        }
    });

</script>
@endif

@if(in_array('MOBILE_DLAW',$fields))
<script>
    // Initialize intl-tel-input on the phone input field
    const inlaw_input = document.querySelector("#mobile_inlaw");
    const inlaw_iti = window.intlTelInput(inlaw_input, {
        initialCountry: "auto", // Auto-select country
        geoIpLookup: function(callback) {
            // Use ipinfo.io to get the user's IP-based country
            fetch('https://ipinfo.io/json')
                .then(response => response.json())
                .then(data => {
                    const countryCode = data.country ? data.country.toLowerCase() :
                        'in'; // Fallback to 'us' if country not detected
                    callback(countryCode);
                })
                .catch(() => callback("in")); // Fallback to 'us' on error
        },
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js", // Provides number formatting and validation
    });

    // Phone number validation
    const inlaw_errorMessage = document.getElementById("inlaw_error-message");

    inlaw_input.addEventListener("blur", function () {
        if (inlaw_iti.isValidNumber()) {
            // Valid phone number
            inlaw_errorMessage.style.display = "none";
            // console.log("Valid phone number:", iti.getNumber());
        } else {
            // Invalid phone number
            inlaw_errorMessage.style.display = "block";
            inlaw_errorMessage.textContent = "Invalid phone number for " + inlaw_iti.getSelectedCountryData().name;
            toggleSubmitButton();
        }
    });

</script>
@endif


@if(in_array('AD',$fields))
<!-- arrival date -->
<script>
    // Disable the departure date input by default
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('departureDateInput').disabled = true;
    });
    document.getElementById('arrivalDateInput').addEventListener('change', function() {
        var arrivalDate = this.value;
        var departureDateInput = document.getElementById('departureDateInput');
        
        // // Set the minimum value of the departure date to the selected arrival date
        // if (arrivalDate) {
        //     departureDateInput.min = arrivalDate;
        // }

        // Disable or enable the departure date input based on the arrival date value
        if (arrivalDate) {
            departureDateInput.disabled = false;
            @if($record->is_start_end == 1 && !empty($record->end_at))
            departureDateInput.min = {{ $record->end_at }};
            @else 
            departureDateInput.min = arrivalDate; // Set the minimum value of departure date
            @endif
        } else {
            departureDateInput.disabled = true; // Disable departure date input
            departureDateInput.value = ''; // Clear any previously selected value
        }

    });
</script>
@endif

@if(in_array('ASN',$fields))
<!-- Associations -->
<script>
// Get DOM elements
const associationSelect = document.getElementById("association");
const radioButtonsSection = document.getElementById("radio-buttons-section");
const agencySection = document.getElementById("agency-section");
const otherLabelText = document.getElementById("otherLabelText");
const otherInput = document.getElementById("otherInput");
const optionOtherRadio = document.getElementById("optionOther");

// Listen for changes in the dropdown
associationSelect.addEventListener("change", function() {
    const selectedValue = associationSelect.value;

    if (selectedValue === "Gurubhakts") {
        // Show radio buttons when "Gurubhakts" is selected
        radioButtonsSection.classList.remove("hidden");
    } else {
        // Hide radio buttons and other input if any other option is selected
        radioButtonsSection.classList.add("hidden");
        otherInput.classList.add("hidden");
        otherLabelText.textContent = "Other"; // Reset label text
    }

    if (selectedValue === 'Agency') {
        agencySection.classList.remove("hidden");
    } else {
        agencySection.classList.add("hidden");
    }

});

// Listen for changes in radio buttons
radioButtonsSection.addEventListener("change", function(e) {
    if (e.target.id === "optionOther") {
        // Show the text input if "Other" radio is selected and hide the static label
        otherLabelText.classList.add("hidden");
        otherInput.classList.remove("hidden");
        otherInput.focus(); // Automatically focus on the input field for editing
    } else {
        // Hide the text input if another radio button is selected and show the static label
        otherLabelText.classList.remove("hidden");
        otherInput.classList.add("hidden");
        otherLabelText.textContent = "Other"; // Reset label to "Other"
    }
});

// Update the "Other" label as the user types
otherInput.addEventListener("input", function() {
    otherLabelText.textContent = otherInput.value;
});


// other seva
document.getElementById('optionOther-seva').addEventListener('change', function() {
    const input = document.getElementById('otherInput-seva');
    if (this.checked) {
        input.classList.remove('d-none');
        input.required = true;
        input.disabled = false;
    } else {
        input.classList.add('d-none');
        input.value = '';
        input.required = false;
        input.disabled = true;
    }
});

</script>
@endif


@if(in_array('TAP_SADHANA',$fields))
<script>
// Get DOM elements
const optionOtherRadioTapSadhana = document.getElementById("tap-sadhana");
const otherLabelTextTapSadhana = document.getElementById("otherLabelText-tap-sadhana");
const otherInputTapSadhana = document.getElementById("otherInput-tap-sadhana");


// Listen for changes in radio buttons
optionOtherRadioTapSadhana.addEventListener("change", function(e) {
    if (e.target.id === "optionOther-tap-sadhana") {
        otherLabelTextTapSadhana.classList.add("hidden");
        otherInputTapSadhana.classList.remove("hidden");
        otherInputTapSadhana.focus(); 
    } else {
        otherLabelTextTapSadhana.classList.remove("hidden");
        otherInputTapSadhana.classList.add("hidden");
        otherLabelTextTapSadhana.textContent = "Other"; 
    }
});

// Update the "Other" label as the user types
otherInputTapSadhana.addEventListener("input", function() {
    otherLabelTextTapSadhana.textContent = otherInputTapSadhana.value;
});
</script>
@endif


@if(in_array('AR',$fields))
<!-- Accomodation selection -->
<script>
const accomodationRequired = document.getElementsByName("accomodation");
const requiredSection = document.getElementById("required-section");
const requiredSelf = document.getElementById("self_arranged_people");

for (const radio of accomodationRequired) {
    radio.addEventListener("change", function() {
        const selectedValue = this.value; // Get the value of the checked radio button
        // console.log(selectedValue);

        if (selectedValue === "Required") {
            requiredSection.classList.remove("hidden");
            document.getElementById("table-persons").classList.remove('hidden');

            // Self
            requiredSelf.classList.add("hidden");

        } else {
            requiredSection.classList.add("hidden");

            // self
            requiredSelf.classList.remove("hidden");


            // Table remove
            // document.getElementById("total_people").value = '';
            // document.getElementById('dynamicRows').innerHTML = "";
            document.getElementById("table-persons").classList.add('hidden');
        }
    });
}
</script>
@endif




@if(in_array('PDS',$fields))
<!-- Table -->
<script>
const totalPeople = document.getElementById("total_people");
const tables = document.getElementById("table-persons");
const tableBody = document.getElementById('dynamicRows');

const error = document.getElementById("error");

totalPeople.addEventListener("keyup", function() {
    const totals = parseInt(totalPeople.value) || 0;
    // console.log(totals);

    if (totals > 4) {
        error.classList.remove("hidden");
        return;
    } else {
        error.classList.add("hidden");
    }

    tableBody.innerHTML = '';

    if (totals > 0) {

        for (let i = 0; i < totals; i++) {
            const row = `
                        <tr>
                        <th scope="row">P${i + 1}</th>
                        <td><input type="file" class="form-control" name="pphoto[${i}]" accept=".jpg, .jpeg, .png, image/jpeg, image/png" ></td>
                        <td><input type="text" class="form-control" name="pname[${i}]" ></td>
                        <td><input type="text" inputmode="number"  pattern="\\d+" title="Only numbers are allowed"  class="form-control" name="page[${i}]" maxlength="2" ></td>
                        <td>
                            <select class="form-select" name="pgender[${i}]">
                            <option value="" selected>Please select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            </select>
                        </td>
                        <td><input type="text"  title="Only numbers are allowed" class="form-control" name="pmobile[${i}]" inputmode="tel"></td>
                        </tr>
                    `;
            tableBody.innerHTML += row;
        }

        tables.classList.remove("hidden");
    } else {
        tables.classList.add("hidden");
    }


});
</script>
@endif

@if(in_array('PARTICIPATED',$fields))
<script>
const participant = document.getElementsByName("participated");
const requiredParticipant = document.getElementById("required-participated");

for (const radio of participant) {
    radio.addEventListener("change", function() {
        const selectedValue = this.value;
        if (selectedValue === "Yes") {
            requiredParticipant.classList.remove("hidden");
        } else {
            requiredParticipant.classList.add("hidden");
        }
    });
}
</script>
@endif

@if(in_array('STUDIED',$fields))
<script>
const studied = document.getElementsByName("studied");
const requiredStudied = document.getElementById("required-studied");

for (const radio of studied) {
    radio.addEventListener("change", function() {
        const selectedValue = this.value;
        if (selectedValue === "Yes") {
            requiredStudied.classList.remove("hidden");
        } else {
            requiredStudied.classList.add("hidden");
        }
    });
}
</script>
@endif

@if(in_array('SANIDHYA_BEFORE',$fields))
<script>
const sanidhya = document.getElementsByName("sanidhya_before");
const requiredSanidhya = document.getElementById("required-sanidhya-before");

for (const radio of sanidhya) {
    radio.addEventListener("change", function() {
        const selectedValue = this.value;
        if (selectedValue === "Yes") {
            requiredSanidhya.classList.remove("hidden");
        } else {
            requiredSanidhya.classList.add("hidden");
        }
    });
}
</script>
@endif



<!-- Validate -->
<script>

function postHeight(){
  var height=$('body').outerHeight();
  parent.postMessage("resize::"+height,"*");
  console.log("Height = "+height);
}

$(document).ready(function() {

    setInterval(postHeight,1000);

    // Custom rule to disallow all zeros
    $.validator.addMethod("notAllZeros", function (value, element) {
        return this.optional(element) || !/^0{10}$/.test(value);
    }, "Mobile number cannot be all zeros.");

    $.validator.addMethod("alphanumeric", function (value, element) {
        return this.optional(element) || /^[a-zA-Z0-9]+$/.test(value);
    }, "Please enter only letters and numbers.");

    // Validate dynamic mobile number
    document.querySelector('#myForm').addEventListener('input', function (event) {
        if (event.target.name && event.target.name.startsWith('pmobile')) {
            const value = event.target.value;
            const errorElementId = `${event.target.name}-error`;

            // Regex for Indian and international numbers
            const regex = /^(?:\+91\s?[6-9]\d{9}|[6-9]\d{9}|\+\d{1,3}\s?(?!0{3})\d{4,14})$/;

            // Remove any existing error messages
            let errorElement = document.getElementById(errorElementId);
            if (errorElement) {
                errorElement.remove();
            }

            // Validate input and show an error message if necessary
            let errorMessage = '';
            if (/^0{3,}/.test(value)) {
                errorMessage = 'Mobile number cannot start with more than two consecutive zeros.';
            } else if (!regex.test(value)) {
                errorMessage = 'Enter a valid mobile number (Indian(9876543210) or International(+1234567890)).';
            }

            // If there's an error, display it
            if (errorMessage) {
                event.target.classList.add('is-invalid'); // Add a CSS class for styling
                errorElement = document.createElement('div');
                errorElement.id = errorElementId;
                errorElement.className = 'invalid-feedback'; // Bootstrap class or custom CSS
                errorElement.innerText = errorMessage;
                event.target.parentNode.appendChild(errorElement); // Insert error below the input field
            } else {
                event.target.classList.remove('is-invalid'); // Remove error styling
            }
        }
    });



    $("#myForm").validate({
        // Default: jQuery validate ignores all hidden fields
        // We override this only for `photo_capture`
        ignore: function(index, element) {
            return $(element).attr("name") !== "photo_capture" && $(element).is(":hidden");
        },
        rules: {
            photo: {
                required: @if(in_array('PHOTO',$fields)) true @else false @endif,
                extension: "jpg,jpeg,png"
            },
            photo_capture: {
                required: @if(in_array('PHOTO_CAPTURE',$fields)) true @else false @endif,
            },
            fname: {
                required: @if(in_array('FN', $fields)) true @else false @endif,
            },
            lname: {
                required: @if(in_array('LN', $fields)) true @else false @endif,
            },
            gender: {
                required: @if(in_array('GENDER', $fields)) true @else false @endif,
            },
            age: {
                required: @if(in_array('AGE', $fields)) true @else false @endif,
                number: true,
                min: 1,
                max: 99
            },
            address: {
                required: @if(in_array('ADDRS', $fields)) true @else false @endif,
            },
            city: {
                required: @if(in_array('ADDRS', $fields)) true @else false @endif,
            },
            state: {
                required: @if(in_array('ADDRS', $fields)) false @else false @endif,
            },
            zipcode: {
                required: @if(in_array('ADDRS', $fields)) false @else false @endif,
                // digits: true
                alphanumeric:true
            },
            mobile: {
                required: @if(in_array('MOBILE', $fields)) true @else false @endif,
                digits: true,
                notAllZeros: true,
                minlength: 10,
                maxlength: 15
            },
            emobile: {
                required: @if(in_array('EMOBILE', $fields)) true @else false @endif,
                digits: true,
                notAllZeros: true,
                minlength: 10,
                maxlength: 15
            },
            relationship: { 
                required: @if(in_array('RELATIONSHIP', $fields)) true @else false @endif
            },
            email: { 
                required: @if(in_array('EMAIL', $fields)) true @else false @endif
            },
            marital: { 
                required: @if(in_array('MARITAL', $fields)) true @else false @endif
            },
            education: { 
                required: @if(in_array('EDUCATION', $fields)) true @else false @endif
            },
            occupation: { 
                required: @if(in_array('OCCUPATION', $fields)) true @else false @endif
            },
            association: { 
                required: @if(in_array('ASN', $fields)) true @else false @endif
            },
            visit_purpose: {
                required: @if(in_array('PV', $fields)) true @else false @endif
            },
            duration: { 
                required: @if(in_array('SD', $fields)) true @else false @endif
            },
            accomodation: {
                required: @if(in_array('AR', $fields)) true @else false @endif
            },
            participated: {
                required: @if(in_array('PARTICIPATED', $fields)) true @else false @endif
            },
            expected: {
                required: @if(in_array('EXPECTED', $fields)) false @else false @endif
            },
            specific_learn: {
                required: @if(in_array('SPECIFIC_LEARN', $fields)) false @else false @endif
            },
            reg_type: {
                required: @if(in_array('REGFOR', $fields)) true @else false @endif
            },
            studied: {
                required: @if(in_array('STUDIED', $fields)) true @else false @endif
            },
            part_sadhana: {
                required: @if(in_array('PART_SADHANA', $fields)) true @else false @endif
            },
            goal_sadhana: {
                required: @if(in_array('GOAL_SADHANA', $fields)) true @else false @endif
            },
            designation: {
                required: @if(in_array('DESIGNATION', $fields)) true @else false @endif
            },
            zone_center: {
                required: @if(in_array('ZONE_CENTER', $fields)) true @else false @endif
            },
            sanidhya_before: {
                required: @if(in_array('SANIDHYA_BEFORE', $fields)) true @else false @endif
            },
            sangh_name: {
                required: @if(in_array('SANGH_NAME', $fields)) true @else false @endif
            },
            tap_sadhana: {
                required: @if(in_array('TAP_SADHANA', $fields)) true @else false @endif
            },
            arrival_date: { 
                required: @if(in_array('AD', $fields)) true @else false @endif
            },
            departure_date: { 
                required: @if(in_array('DD', $fields)) true @else false @endif
            },
            checkbox: {
                required: @if(in_array('NOTES', $fields)) true @else false @endif
            },
            name_dlaw: {
                required: @if(in_array('NAME_DLAW', $fields)) true @else false @endif,
            },
            name_inlaw: {
                required: @if(in_array('NAME_INLAW', $fields)) true @else false @endif,
            },
            photo_dlaw: {
                required: @if(in_array('PHOTO_DLAW',$fields)) true @else false @endif,
                extension: "jpg,jpeg,png"
            },
            photo_inlaw: {
                required: @if(in_array('PHOTO_INLAW',$fields)) true @else false @endif,
                extension: "jpg,jpeg,png"
            },
            mobile_dlaw: {
                required: @if(in_array('MOBILE_DLAW', $fields)) true @else false @endif,
                digits: true,
                notAllZeros: true,
                minlength: 10,
                maxlength: 15
            },
            mobile_inlaw: {
                required: @if(in_array('MOBILE_INLAW', $fields)) true @else false @endif,
                digits: true,
                notAllZeros: true,
                minlength: 10,
                maxlength: 15
            },
            age_dlaw: {
                required: @if(in_array('AGE_DLAW', $fields)) true @else false @endif,
                number: true,
                min: 1,
                max: 99
            },
            age_mlaw: {
                required: @if(in_array('AGE_MLAW', $fields)) true @else false @endif,
                number: true,
                min: 1,
                max: 99
            },
            'seva_types[]': {
                required: @if(in_array('SEVA_TYPES', $fields)) true @else false @endif
            },
            seva_skills: {
                required: @if(in_array('SEVA_SKILLS', $fields)) true @else false @endif
            },
            seva_why: {
                required: @if(in_array('SEVA_WHY', $fields)) true @else false @endif
            },
        },
        messages: {
            photo: {
                required: "Please upload a photograph.",
                extension: "Only jpg, jpeg, png, and gif formats are allowed."
            },
            photo_capture: {
                required: "Please upload a photograph.",
            },
            fname: "Please enter your first name.",
            lname: "Please enter your last name.",
            gender: "Please select your gender.",
            age: {
                required: "Please enter your age.",
                number: "Age must be a number.",
                min: "Age must be at least 1.",
                max: "Age must not exceed 99."
            },
            address: "Please enter your address.",
            city: "Please enter your city.",
            state: "Please enter your state.",
            zipcode: {
                required: "Please enter your postal/zip code.",
                alphanumeric: "Zipcode must be alphanumeric.",
                // digits: "Postal/Zip code must be digits."
            },
            mobile: {
                required: "Please enter your mobile number.",
                digits: "Mobile number must be digits.",
                notAllZeros: "Mobile number cannot be zeros.",
                minlength: "Mobile number must be at least 10 digits.",
                maxlength: "Mobile number must not exceed 15 digits."
            },
            emobile: {
                required: "Please enter your mobile number.",
                digits: "Mobile number must be digits.",
                notAllZeros: "Mobile number cannot be zeros.",
                minlength: "Mobile number must be at least 10 digits.",
                maxlength: "Mobile number must not exceed 15 digits."
            },
            relationship: "Please enter relationship.",
            email: "Please enter valid email id.",
            marital: "Please select marital status.",
            education: "Please enter education",
            occupation: "Please enter occupation.",
            association: "Please select an association.",
            visit_purpose: "Please specify your visit purpose.",
            duration: "Please select a duration.",
            accomodation: "Please select accommodation type.",
            arrival_date: "Please enter your arrival date.",
            departure_date: "Please enter your departure date.",
            participated: "Please select yes/no.",
            expected: "This field is required",
            specific_learn: "This field is required",
            reg_type: "This field is required",
            studied: "This field is required",
            part_sadhana: "This field is required",
            goal_sadhana: "This field is required",
            designation: "This field is required",
            zone_center: "This field is required",
            sanidhya_before: "This field is required",
            sangh_name: "This field is required",
            tap_sadhana: "This field is required",
            checkbox: "You must agree to the terms and conditions.",
            name_dlaw: "Please enter Daughter-in-law name.",
            name_inlaw: "Please enter Mother-in-law name.",
            photo_dlaw: {
                required: "Please upload a photograph.",
                extension: "Only jpg, jpeg, png, and gif formats are allowed."
            },
            photo_inlaw: {
                required: "Please upload a photograph.",
                extension: "Only jpg, jpeg, png, and gif formats are allowed."
            },
            mobile_dlaw: {
                required: "Please enter your mobile number.",
                digits: "Mobile number must be digits.",
                notAllZeros: "Mobile number cannot be zeros.",
                minlength: "Mobile number must be at least 10 digits.",
                maxlength: "Mobile number must not exceed 15 digits."
            },
            mobile_inlaw: {
                required: "Please enter your mobile number.",
                digits: "Mobile number must be digits.",
                notAllZeros: "Mobile number cannot be zeros.",
                minlength: "Mobile number must be at least 10 digits.",
                maxlength: "Mobile number must not exceed 15 digits."
            },
            age_dlaw: {
                required: "Please enter age.",
                number: "Age must be a number.",
                min: "Age must be at least 1.",
                max: "Age must not exceed 99."
            },
            age_mlaw: {
                required: "Please enter age.",
                number: "Age must be a number.",
                min: "Age must be at least 1.",
                max: "Age must not exceed 99."
            },
            'seva_types[]': {
                required: "Please select at least one Seva type."
            },
            seva_skills: "This field is required",
            seva_why: "This field is required",
        },
        errorClass: "text-danger",
        validClass: "valid",
        errorPlacement: function (error, element) {
            if (element.attr("name") === "photo_capture") {
                error.insertAfter("#photo-capture-capture-btn"); // show below capture button
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function(element, errorClass, validClass) {
            $(element).addClass(errorClass).removeClass(validClass);

            if ($(element).attr("name") === "photo_capture") {
                $("#photo-capture-capture-btn").addClass(errorClass).removeClass(validClass);
            } 
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).removeClass(errorClass).addClass(validClass);

            if ($(element).attr("name") === "photo_capture") {
                $("#photo-capture-capture-btn").removeClass(errorClass).addClass(validClass);
            }
        },

        submitHandler: function(form, event) {
            // Prevent the default form submission
            event.preventDefault();

            // Clear any previous error messages
            $("#errorMessages").empty();


            // If dynamic field error
            let isValid = true;
            const validationError = document.getElementById("validationError");
            if(validationError){
                // Hide validation error initially
                validationError.classList.add("hidden");
            }

            @if(in_array('PDS',$fields))
            // Loop through each row and validate inputs
            const tableBodys = document.getElementById('dynamicRows');
            const rows = tableBodys.querySelectorAll('tr');
            rows.forEach((row) => {
                const inputs = row.querySelectorAll('input, select');

                inputs.forEach(input => {
                    if (input.value === "" || input.value === null) {
                        input.classList.add("is-invalid");
                        isValid = false;
                    } else {
                        input.classList.remove("is-invalid");
                    }
                });
            });
            // end
            @endif

            // If any field is invalid, prevent form submission and show validation error
            if (!isValid) {
                validationError.classList.remove("hidden");
                $("#errorMessages").html('Please fill out all fields before submitting.').addClass("alert alert-danger");
                event.preventDefault(); // Prevent form submission
                return;
            }

            // console.log(new FormData(form));

            var $submitBtn = $("#submitBtn");
            
            // Change button text and disable it
            $submitBtn.text("Submitting...").attr("disabled", true);

            // Use AJAX to submit the form
            $.ajax({
                url: $(form).attr('action'), // Use the form's action attribute
                type: $(form).attr('method'), // Use the form's method attribute
                data: new FormData(form), // Send form data
                contentType: false, // Prevent jQuery from overriding content type
                processData: false, // Prevent jQuery from processing data
                success: function(response) {

                    // Handle the response from the server
                    // console.log("Form submitted successfully:", response);

                    // Re-enable the button and reset the text after success
                    $submitBtn.text("Submit").attr("disabled", false);

                    if(response['status'] == 1){
                        // alert("Form submitted successfully!");   
                        // swal({
                        //     title: "",
                        //     text: "Form Submitted successfully!",
                        //     icon: "success",
                        //     timer: 3000,
                        //     buttons: false
                        // })
                        // // Reset the form
                        // // form.reset();
                        // setTimeout(() => {
                        //     window.location.reload();
                        // }, 3000);

                        swal({
                            title: "",
                            text: "Form Submitted successfully!",
                            icon: "success",
                            button: "OK"
                        }).then(() => {
                            // window.location.reload(); // Reloads the page when OK is clicked
                            window.location.href = "https://parasdham.org/chaturmas-2025/";
                        });

                    } 

                    // Duplicate check
                    if(response['status'] === 2){
                        swal({
                            icon:'warning',
                            text: response['message'],
                            type: 'Warning!',
                            timer: 5000,
                            buttons: false
                        });
                        return;
                    }

                    // if errors
                    if (response['status'] === 0) {
                        // Display validation errors
                        var errors = response['errors'];
                        var errorHtml = '<ul>';
                        $.each(errors, function(field, messages) {
                            $.each(messages, function(index, message) {
                                errorHtml += '<li>' + message + '</li>';
                            });
                        });
                        errorHtml += '</ul>';
                        $("#errorMessages").html(errorHtml).addClass("alert alert-danger");
                        
                        // Re-enable the button and reset text
                        $submitBtn.text("Submit").attr("disabled", false);
                    }

                },
                error: function(xhr, status, error) {
                    // Handle any errors
                    console.error("Form submission error:", error);
                    // alert("An error occurred while submitting the form.");
                    swal({
                        icon:'warning',
                        text: "An error occurred while submitting the form, try again",
                        type: 'Warning!',
                        timer: 2000,
                        buttons: false
                    })
                    // Re-enable the button and reset the text after error
                    $submitBtn.text("Submit").attr("disabled", false);
                }
            });
        }

    });

});
</script>
<script>
    function toggleSubmitButton() {
        const submitBtn = document.querySelector("#submitBtn"); // adjust button ID
        const errors = document.querySelectorAll(".phone-error");
        let hasError = false;

        errors.forEach(err => {
            if (err.style.display === "block") {
                hasError = true;
            }
        });

        submitBtn.disabled = hasError;
    }
</script>

@endsection