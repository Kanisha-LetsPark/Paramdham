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
            <a href="{{ route('spot_reg_event') }}" class="btn btn-md btn-warning">Back</a>
        </div>
    </div>

    <div class="panel-body">


        <div class="text-center">
            <p style="color: #bd4b31;">{{ !empty($record->header_name)? $record->header_name : '' }} </p>
            <img class="d-block mx-auto mb-4" src="{{ !empty($record->header_logo)? asset('events/'.$record->header_logo) : '' }}" alt="Logo"
                style="width:30%;height:auto;">
            <p style="text-align: center;">
                <span style="font-family: courier new, courier, monospace;">
                    <span style="font-size: 24pt; color: #d08270;"><strong> {{ !empty($record->header_subtext)? $record->header_subtext : '' }}  </strong></span>
                </span>
            </p>
        </div>
        <hr>

        <div class="row">

            <div class="col-md-12 col-lg-12 col-12">

                <form id="myForm"  action="{{ route('spot_reg_store') }}" autocomplete="off" enctype="multipart/form-data" method="post">

                    @csrf

                    <input type="hidden" name="event_id" value="{{ !empty($record->event_id)? $record->event_id : '' }}">

                    <div class="row form-group">
                        <label for="reference" class="col-sm-2 col-form-label">Reference </label>
                        <div class="col-sm-10">
                            <input type="text"  name="reference" class="form-control"
                                placeholder="Reference" id="reference">
                        </div>
                    </div>


                    @if(in_array('PHOTO', $fields))
                    <div class="row form-group">
                        <label for="photo" class="col-sm-2 col-form-label">Photograph</label>
                        <div class="col-sm-10">


                            <div id="photo-capture-btn">
                                <button type="button" class="btn btn-sm btn-primary" onclick="openCamera('photo')">Capture Photo</button>
                            </div>

                            <div id="photo-preview-container" style="display: none;" class="mt-2">
                                <img id="photo-preview" class="img-thumbnail mb-2" style="max-width: 200px;">
                                <br>
                                <button type="button" class="label label-danger" onclick="removeCaptured('photo')">Remove</button>
                            </div>

                            <input type="hidden" name="photo" id="photo">
                            
                        </div>
                    </div>
                    @endif




                    @if(in_array('FN',$fields) || in_array('LN',$fields))
                    <div class="row form-group">
                        <label for="fname" class="col-sm-2 col-form-label">Name </label>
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

                    @if(in_array('GENDER',$fields))
                    <div class="row form-group">
                        <label for="" class="col-sm-2 col-form-label">Gender </label>
                        <div class="col-sm-10">
                            <label class="radio-inline"><input type="radio" class="styled" name="gender" value="Male" >Male</span> </label>
                            <label class="radio-inline"><input type="radio" class="styled" name="gender" value="Female" >Female</span> </label>
                        </div>
                    </div>
                    @endif


                    @if(in_array('AGE',$fields))
                    <div class="row form-group">
                        <label for="age" class="col-sm-2 col-form-label">Age </label>
                        <div class="col-sm-10">
                            <input type="text" inputmode="numeric" maxlength="2" name="age" class="form-control"
                                placeholder="Age" id="age">
                        </div>
                    </div>
                    @endif

                    @if(in_array('ADDRS',$fields))
                    <div class="row form-group">
                        <label for="address" class="col-sm-2 col-form-label">Address </label>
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
                    <div class="row form-group">
                        <label for="mobile" class="col-sm-2 col-form-label">Mobile </label>
                        <div class="col-sm-10">
                            <input type="tel" inputmode="numeric" name="mobile" class="form-control" placeholder="Mobile"
                                id="mobile">
                        </div>
                    </div>
                    @endif

                    @if(in_array('ASN',$fields))
                    <!-- Associations -->
                    <div class="row form-group">
                        <label for="association" class="col-sm-2 col-form-label">Association </label>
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
                    <div class="row form-group hidden" id="radio-buttons-section">
                        <label class="col-sm-2 col-form-label">Member of Which Mission </label>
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
                    <div class="row form-group hidden" id="agency-section">
                        <label class="col-sm-2 col-form-label">Agency Name </label>
                        <div class="col-sm-10">
                            <input type="text" name="agency_name" class="form-control" placeholder="Agency Name">
                        </div>
                    </div>
                    <!-- End associations -->
                    @endif

                    @if(in_array('PV',$fields))
                    <div class="row form-group">
                        <label class="col-sm-2 col-form-label">Purpose of your visit to Paramdham </label>
                        <div class="col-sm-10">
                            <input type="text" name="visit_purpose" class="form-control"
                                placeholder="Purpose of your visit to Paramdham">
                        </div>
                    </div>
                    @endif

                    @if(in_array('SD',$fields))
                    <div class="row form-group">
                        <label for="" class="col-sm-2 col-form-label">Accomodation Duration </label>
                        <div class="col-sm-10">
                            <label class="radio-inline"><input type="radio" class="styled" name="duration" value="Short Term" >Short Term</span> </label>
                            <label class="radio-inline"><input type="radio" class="styled" name="duration" value="Long Stay" >Long Stay</span> </label>
                        </div>
                    </div>
                    @endif

                    @if(in_array('AR',$fields))
                    <!-- Accomodation  -->
                    <div class="row form-group">
                        <label for="" class="col-sm-2 col-form-label">Accomodation </label>
                        <div class="col-sm-10">
                            <label class="radio-inline"><input type="radio" class="styled" name="accomodation" value="Required" >Required</span> </label>
                            <label class="radio-inline"><input type="radio" class="styled" name="accomodation" value="Self Arranged" >Self Arranged</span> </label>
                        </div>
                    </div>
                    @endif

                    @if(in_array('NPA',$fields))
                    <!-- Accomadation required -->
                    <div class="row form-group hidden" id="required-section">
                        <label class="col-sm-2 col-form-label">Number of People Accompanying You</label>
                        <div class="col-sm-10">
                            <input type="number" min="0" inputmode="numeric" name="total_people" id="total_people"
                                class="form-control" placeholder="Number of People Accompanying You">
                            <p id="error" class="text-danger hidden">Input should not be greater than the maximum value: 4!
                            </p>
                        </div>
                    </div>
                    @endif

                    @if(in_array('PDS',$fields))
                    <div class="row form-group hidden" id="table-persons" style="background: #fff;border:1px solid grey;">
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
                    <div class="row form-group">
                        <label class="col-sm-2 col-form-label">Arrival Date to Paramdham </label>
                        <div class="col-sm-10">
                            <input type="datetime-local" name="arrival_date" class="form-control"
                                placeholder="Arrival Date to Paramdham" required id="arrivalDateInput"
                                min="{{ date('Y-m-d\TH:i') }}">
                        </div>
                    </div>
                    @endif

                    @if(in_array('DD',$fields))
                    <div class="row form-group">
                        <label class="col-sm-2 col-form-label">Departure Date from Paramdham </label>
                        <div class="col-sm-10">
                            <input type="datetime-local" name="departure_date" class="form-control"
                                placeholder="Departure Date from Paramdham" required id="departureDateInput"
                                min="{{ date('Y-m-d\TH:i') }}">
                        </div>
                    </div>
                    @endif

                    <div class="row form-group">
                        <label for="comments" class="col-sm-2 col-form-label">Comments </label>
                        <div class="col-sm-10">
                            <input type="text"  name="comments" class="form-control"
                                placeholder="Comments" id="comments">
                        </div>
                    </div>

                    @if(in_array('NOTES',$fields))
                    <hr>
                    <div class="form-input-wide">
                        <div class="form-html" data-component="text" tabindex="0">
                            <p><span style="text-decoration: underline; font-size: 12pt;"><strong>Important information:</strong></span></p>
                            {!! !empty($record->notes)? $record->notes : '' !!}
                        </div>
                    </div>

                    <hr>
                    <div class="form-check termsConditions-wrapper form-group">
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
                        <button type="submit" class="btn btn-success" style="width:50%;" id="submitBtn">Submit</button>
                    </div>

                    
                </form>

            </div>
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

<script src="{{ asset('register/assets/dist/jquery.validate.min.js') }}"></script>
<script src="{{ asset('register/assets/dist/additional-methods.min.js') }}"></script>



@if(in_array('AD',$fields))
<!-- arrival date -->
<!-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        var arrivalDateInput = document.getElementById('arrivalDateInput');
        var departureDateInput = document.getElementById('departureDateInput');

        if (arrivalDateInput && departureDateInput) {
            arrivalDateInput.addEventListener('change', function() {
                var arrivalDate = this.value;
                
                // Set the minimum value of the departure date to the selected arrival date
                if (arrivalDate) {
                    departureDateInput.min = arrivalDate;
                }
            });
        }
    });
</script> -->
<script>
    // Disable the departure date input by default
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('departureDateInput').disabled = true;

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
                departureDateInput.min = arrivalDate; // Set the minimum value of departure date
            } else {
                departureDateInput.disabled = true; // Disable departure date input
                departureDateInput.value = ''; // Clear any previously selected value
            }

        });

    });

</script>
@endif

@if(in_array('ASN',$fields))
<!-- Associations -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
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
    });
</script>
@endif

@if(in_array('AR',$fields))
<!-- Accomodation selection -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const accomodationRequired = document.getElementsByName("accomodation");
        const requiredSection = document.getElementById("required-section");

        for (const radio of accomodationRequired) {
            radio.addEventListener("change", function() {
                const selectedValue = this.value; // Get the value of the checked radio button
                // console.log(selectedValue);

                if (selectedValue === "Required") {
                    requiredSection.classList.remove("hidden");
                    document.getElementById("table-persons").classList.remove('hidden');
                } else {
                    requiredSection.classList.add("hidden");

                    // Table remove
                    // document.getElementById("total_people").value = '';
                    // document.getElementById('dynamicRows').innerHTML = "";
                    document.getElementById("table-persons").classList.add('hidden');
                }
            });
        }
    });
</script>
@endif


@if(in_array('PDS',$fields))
<!-- Table -->
<script>

    document.addEventListener('DOMContentLoaded', function() {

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
                                <td><input type="text" class="form-control" name="pname[${i}]" placeholder="Name" ></td>
                                <td><input type="number" min="1" inputmode="number" placeholder="Age" class="form-control" name="page[${i}]" ></td>
                                <td>
                                    <select class="form-select" name="pgender[${i}]">
                                    <option value="" selected>Please select</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    </select>
                                </td>
                                <td><input type="text"  title="Only numbers are allowed" class="form-control" name="pmobile[${i}]" placeholder="Phone Number" inputmode="tel"></td>
                                </tr>
                            `;
                    tableBody.innerHTML += row;
                }

                tables.classList.remove("hidden");
            } else {
                tables.classList.add("hidden");
            }
        });

    });

</script>
@endif

<!-- Validate -->
<script>
$(document).ready(function() {

    // Custom rule to disallow all zeros
    $.validator.addMethod("notAllZeros", function (value, element) {
        return this.optional(element) || !/^0{10}$/.test(value);
    }, "Mobile number cannot be all zeros.");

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
                errorElement.className = 'text-danger'; // Bootstrap class or custom CSS
                errorElement.innerText = errorMessage;
                event.target.parentNode.appendChild(errorElement); // Insert error below the input field
            } else {
                event.target.classList.remove('is-invalid'); // Remove error styling
            }
        }
    });

    $("#myForm").validate({
        rules: {
            photo: {
                required: @if(in_array('PHOTO',$fields)) false @else false @endif,
                extension: "jpg,jpeg,png"
            },
            fname: {
                required: @if(in_array('FN', $fields)) false @else false @endif,
            },
            lname: {
                required: @if(in_array('LN', $fields)) false @else false @endif,
            },
            gender: {
                required: @if(in_array('GENDER', $fields)) false @else false @endif,
            },
            age: {
                required: @if(in_array('AGE', $fields)) false @else false @endif,
                number: true,
                min: 1,
                max: 99
            },
            address: {
                required: @if(in_array('ADDRS', $fields)) false @else false @endif,
            },
            city: {
                required: @if(in_array('ADDRS', $fields)) false @else false @endif,
            },
            state: {
                required: @if(in_array('ADDRS', $fields)) false @else false @endif,
            },
            zipcode: {
                required: @if(in_array('ADDRS', $fields)) false @else false @endif,
                digits: true
            },
            mobile: {
                required: @if(in_array('MOBILE', $fields)) false @else false @endif,
                digits: true,
                notAllZeros: true,
                minlength: 10,
                maxlength: 15
            },
            association: { 
                required: @if(in_array('ASN', $fields)) false @else false @endif
            },
            visit_purpose: {
                required: @if(in_array('PV', $fields)) false @else false @endif
            },
            duration: { 
                required: @if(in_array('SD', $fields)) false @else false @endif
            },
            accomodation: {
                required: @if(in_array('AR', $fields)) false @else false @endif
            },
            arrival_date: { 
                required: @if(in_array('AD', $fields)) false @else false @endif
            },
            departure_date: { 
                required: @if(in_array('DD', $fields)) false @else false @endif
            },
            checkbox: {
                required: @if(in_array('NOTES', $fields)) false @else false @endif
            }
        },
        messages: {
            photo: {
                required: "Please upload a photograph.",
                extension: "Only jpg, jpeg, png, and gif formats are allowed."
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
                digits: "Postal/Zip code must be digits."
            },
            mobile: {
                required: "Please enter your mobile number.",
                digits: "Mobile number must be digits.",
                minlength: "Mobile number must be at least 10 digits.",
                maxlength: "Mobile number must not exceed 15 digits."
            },
            association: "Please select an association.",
            visit_purpose: "Please specify your visit purpose.",
            duration: "Please select a duration.",
            accomodation: "Please select accommodation type.",
            arrival_date: "Please enter your arrival date.",
            departure_date: "Please enter your departure date.",
            checkbox: "You must agree to the terms and conditions."
        },
        errorClass: "text-danger",
        validClass: "valid",
        highlight: function(element, errorClass, validClass) {
            $(element).addClass(errorClass).removeClass(validClass);
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).removeClass(errorClass).addClass(validClass);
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
                        alert("Form submitted successfully!");   
                        // Reset the form
                        // form.reset();
                        window.location.reload();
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
                    alert("An error occurred while submitting the form.");
                    // Re-enable the button and reset the text after error
                    $submitBtn.text("Submit").attr("disabled", false);
                }
            });
        }

    });

});
</script>


@endsection