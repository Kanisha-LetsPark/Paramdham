@extends('layout.app')

@section('styles')

<style>
    .panel-flat {
        background-color: #fff;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        padding: 2.5rem;
    }

    /* Header and back button */
    .page-header {
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 1.5rem;
        margin-bottom: 2.5rem;
    }

    /* === IMPROVED BUTTON STYLES === */
    .btn-secondary {
        /* Ghost Button Style */
        color: #495057;
        background-color: transparent;
        border: 1px solid #ced4da;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: background-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-secondary:hover {
        color: #fff;
        background-color: #495057;
        border-color: #495057;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .btn-secondary:focus {
        outline: none;
        box-shadow: 0 0 0 0.25rem rgba(108, 117, 125, 0.25);
    }
    /* === END OF IMPROVED BUTTON STYLES === */

    /* Profile image and info column */
    .profile-info-column {
        padding-right: 2rem;
        border-right: 1px solid #e9ecef;
    }

    .profile-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid #fff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin: 0 auto 1.5rem auto;
        display: block;
    }

    .profile-details {
        text-align: center;
    }

    .profile-details h4 {
        margin-bottom: 0.5rem;
    }

    .profile-details p {
        color: #6c757d;
        font-size: 1rem;
    }

    /* Accordion styles */
    .accordion-item {
        border-radius: 12px;
        border: 1px solid #d4d4d4;
        margin-bottom: 1rem;
        overflow: hidden;
    }

    .accordion-button {
        font-weight: 600;
        color: #495057;
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background-color: #fff;
        border: none;
        box-shadow: none;
        transition: all 0.3s ease;
        border-radius: 10px;
    }

    /* Icon within the button */
    .accordion-button i {
        margin-right: 12px;
        font-size: 1.25rem;
        color: #007bff;
        transition: color 0.3s ease;
    }



    /* Collapsed state (initial state) */
    .accordion-button.collapsed {
        color: #495057;
        background-color: #f8f9fa;
    }
    
    .accordion-button.collapsed i {
        color: #007bff;
    }

    /* Expanded state (when active) */
    .accordion-button:not(.collapsed) {
        color: #0056b3;
        background-color: #e9f0fe;
        border-bottom: 1px solid #d4d4d4;
    }

    .accordion-button:not(.collapsed) i {
        color: #0056b3;
    }

    .accordion-body {
        padding: 1.5rem;
    }

    .accordion-header{
        padding:10px;
    }

    /* Table styles */
    .table-responsive {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        overflow: hidden;
    }

    .table thead th {
        background-color: #e9ecef;
        font-weight: 600;
        color: #495057;
    }
    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 20px;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <!-- <div class="d-flex justify-content-between align-items-center page-header">
        <h3>{{ $guest->name }} <span class="text-muted">(Reg ID: {{ $guest->reg_id }})</span></h3>
        <a href="{{ route('archive.index') }}" class="btn btn-secondary">&larr; Back to Archive</a>
    </div> -->

    <div class="header-container">
        <div>
            <h3>{{ $guest->name }} <span class="text-muted">(Reg ID: {{ $guest->reg_id }})</span></h3>
        </div>
        <div>
            <a href="{{ route('archive.index') }}" class="btn btn-secondary">&larr; Back to Archive</a>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="row">
            <div class="col-md-3 profile-info-column d-flex flex-column align-items-center">
                <img src="{{ $guest->photo ? asset('register/photo/'.$guest->photo) : asset('images/default.png') }}" class="profile-img" alt="Profile Image">
                <div class="profile-details text-center">
                    <h4>{{ $guest->fname }} {{ $guest->lname }}</h4>
                    <p class="text-muted">{{ $guest->designation ?? '-' }}</p>
                </div>
            </div>

            <div class="col-md-9">
                <div class="accordion" id="profileAccordion">
                    @php
                        $sections = [
                            'personal_info' => ['title' => 'Personal Info', 'fields' => [
                                'Gender' => $guest->gender, 'Age' => $guest->age, 'Marital Status' => $guest->marital, 'Occupation' => $guest->occupation
                            ]],
                            'contact_info' => ['title' => 'Contact Info', 'fields' => [
                                'Mobile' => $guest->mobile, 'Email' => $guest->email, 'Address' => ($guest->address ?? '-') . ' ' . ($guest->address1 ?? '') . ', ' . ($guest->city ?? '-') . ', ' . ($guest->state ?? '-') . ' - ' . ($guest->zipcode ?? '-')
                            ]],
                            'family_info' => ['title' => 'Family Info', 'fields' => [
                                'Father-in-law' => ($guest->name_dlaw ?? '-') . ($guest->mobile_dlaw ? ' (' . $guest->mobile_dlaw . ')' : ''),
                                'Mother-in-law' => ($guest->name_inlaw ?? '-') . ($guest->mobile_inlaw ? ' (' . $guest->mobile_inlaw . ')' : '')
                            ]],
                            'education_background' => ['title' => 'Education & Background', 'fields' => [
                                'Education' => $guest->education, 'Studied' => $guest->studied, 'Part Sadhana' => $guest->part_sadhana, 'Goal Sadhana' => $guest->goal_sadhana
                            ]],
                            'travel_info' => ['title' => 'Travel & Visit Info', 'fields' => [
                                'Arrival' => $guest->arrival_date, 'Departure' => $guest->departure_date, 'Travel Mode' => $guest->travel_mode, 'Visit Purpose' => $guest->visit_purpose, 'Total People' => $guest->total_people
                            ]]
                        ];
                    @endphp

                    @foreach($sections as $id => $data)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-{{ $id }}">
                                <button class="accordion-button @if(!$loop->first) collapsed @endif" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $id }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                                    {{ $data['title'] }}
                                </button>
                            </h2>
                            <div id="collapse-{{ $id }}" class="accordion-collapse collapse @if($loop->first) show @endif" aria-labelledby="heading-{{ $id }}" data-bs-parent="#profileAccordion">
                                <div class="accordion-body">
                                    @foreach($data['fields'] as $label => $value)
                                        <p><strong>{{ $label }}:</strong> {{ $value ?? '-' }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
         <div class="mt-5">
        <h5 class="mb-3">Archived Event History</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Event Code</th>
                        <th>Arrival</th>
                        <th>Departure</th>
                        <th>Status</th>
                        <th>Backed Up At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                        <tr>
                            <td>{{ $event->event_name }}</td>
                            <td>{{ $event->event_short_code }}</td>
                            <td>{{ $event->arrival }}</td>
                            <td>{{ $event->departure }}</td>
                            <td>{{ $event->status }}</td>
                            <td>{{ $event->backedup_at }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    </div>
   
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection