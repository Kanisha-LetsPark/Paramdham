@extends('layout.app')

@section('title') {{ isset($title)? $title : '' }} @endsection

@section('page-header')
<div class="page-header page-header-default">
    <div class="breadcrumb-line">
        <ul class="breadcrumb">
            <li><a href="{{ route('events.index')}}"><i class="icon-home2 position-left"></i> {{ isset($title)? $title : '' }}</a></li>
            <li class="active">{{ $tags }}</li>
        </ul>
    </div>
</div>
@endsection

@section('content')



<div class="panel panel-flat">

    <div class="panel-heading">
        <h5 class="panel-title">{{ isset($title)? $title : '' }} {{ $tags }}</h5>
        <div class="heading-elements">
            <a href="{{ route('events.index') }}" class="btn btn-md btn-warning">Back</a>
        </div>
    </div>

    <div class="panel-body">

        <div class="row">
            <div class="col-sm-12">

                <form class="form-horizontal" action="{{ isset($record->id)? route('events.update',['event' => $record->id]) : route('events.store') }}" enctype="multipart/form-data" method="post">

                    @csrf

                    @if(isset($record->id))
                    @method('put')
                    @endif

                    <div class="form-group">
                        <label class="control-label col-lg-2">Event Name <span class="text-danger">*</span></label>
                        <div class="col-lg-10">
                            <input type="text" name="event_name" class="form-control" placeholder="Event Name" value="{{ isset($record->event_name)? $record->event_name : old('event_name') }}">
                            @error('event_name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">Event Short Code </label>
                        <div class="col-lg-10">
                            <input type="text" name="event_short_code" class="form-control" placeholder="Event Short Code" value="{{ isset($record->event_short_code)? $record->event_short_code : old('event_short_code') }}">
                            @error('event_short_code') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <!-- <div class="form-group row">
                        <label class="control-label col-lg-2">Start DateTime</label>
                        <div class="col-lg-3">
                            <input type="datetime-local" min="{{ date('Y-m-d\TH:i') }}" name="start_at" class="form-control" placeholder="Event Start" value="{{ isset($record->start_at)? $record->start_at : old('start_at') }}">
                            @error('start_at') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <label class="control-label col-lg-2">End DateTime</label>
                        <div class="col-lg-3">
                            <input type="datetime-local" min="{{ date('Y-m-d\TH:i') }}" name="end_at" class="form-control" placeholder="Event End" value="{{ isset($record->end_at)? $record->end_at : old('end_at') }}">
                            @error('end_at') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                         <div class="col-sm-2"> Enable/Disable: <input type="checkbox" name="is_start_end" value="1"  {{ (!empty($record->is_start_end) && $record->is_start_end == 1)? 'checked' : '' }} >  </div>
                    </div> -->

                    <div class="form-group row">
                        <label class="control-label col-lg-2">Start DateTime</label>
                        <div class="col-lg-3">
                            <input type="datetime-local" 
                                min="{{ date('Y-m-d\TH:i') }}" 
                                id="start_at"
                                name="start_at" 
                                class="form-control" 
                                placeholder="Event Start" 
                                value="{{ isset($record->start_at)? $record->start_at : old('start_at') }}"
                                {{ (!empty($record->is_start_end) && $record->is_start_end == 1) ? 'readonly' : '' }}>
                            @error('start_at') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <label class="control-label col-lg-2">End DateTime</label>
                        <div class="col-lg-3">
                            <input type="datetime-local" 
                                min="{{ date('Y-m-d\TH:i') }}" 
                                id="end_at"
                                name="end_at" 
                                class="form-control" 
                                placeholder="Event End" 
                                value="{{ isset($record->end_at)? $record->end_at : old('end_at') }}"
                                {{ (!empty($record->is_start_end) && $record->is_start_end == 1) ? 'readonly' : '' }}>
                            @error('end_at') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-sm-2">
                            Enable/Disable: 
                            <input type="checkbox" id="is_start_end" name="is_start_end" value="1"  
                                {{ (!empty($record->is_start_end) && $record->is_start_end == 1)? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="control-label col-lg-2">Event Start Date</label>
                        <div class="col-lg-3">
                            <input type="date" 
                                id="start_internal_date"
                                name="start_internal_date" 
                                class="form-control" 
                                placeholder="Start Internal Date" 
                                value="{{ isset($record->start_internal_date) ? $record->start_internal_date : old('start_internal_date') }}">
                            @error('start_internal_date') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <label class="control-label col-lg-2">Event End Date</label>
                        <div class="col-lg-3">
                            <input type="date" 
                                id="end_internal_date"
                                name="end_internal_date" 
                                class="form-control" 
                                placeholder="End Internal Date" 
                                value="{{ isset($record->end_internal_date) ? $record->end_internal_date : old('end_internal_date') }}">
                            @error('end_internal_date') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">Location <span class="text-danger">*</span></label>
                        <div class="col-lg-10">
                            <select name="location" id="" class="form-control">
                                <option value="">Location</option>
                                @if(!empty($location))
                                @foreach($location as $val)
                                <option value="{{ $val->id }}" {{ (!empty($record->location) && $record->location == $val->id)? 'selected' : '' }}>{{ $val->name }}</option>
                                @endforeach
                                @endif
                            </select>
                            @error('location') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                
                    <div class="form-group">
                        <label class="control-label col-lg-2">Form Fields <span class="text-danger">*</span></label>
                        <div class="col-lg-10">

                            <div class="row">
                                @foreach($fields as $val)
                                <div class="col-sm-3">
                                <label class="checkbox-inline">
                                    <input type="checkbox" name="fields[]" value="{{ $val->code }}"  {{ (isset($form_fields))? in_array($val->code, $form_fields) ? 'checked' : '' : '' }} > {{ $val->name }} 
                                </label>
                                </div>
                                @endforeach
                            </div>
                            @error('permission') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">Page Top Header Text</label>
                        <div class="col-lg-10">
                            <input type="text" name="header_name" class="form-control" placeholder="Page Top Header Text" value="{{ isset($record->header_name)? $record->header_name : old('header_name') }}">
                            @error('header_name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    
                    <div class="form-group row">
                        <label class="control-label col-lg-2">Page Header Logo (390 x 240 Pixel) <span class="text-danger">*</span></label>
                        <div class="col-lg-10">
                            <input type="file" name="header_logo" class="form-control" accept="image/png,image/jpg,image/jpeg">
                            @if(isset($record->header_logo))
                                <p>Current Header Logo: <br><img src="{{ asset('events/'.$record->header_logo) }}" alt="Header Logo" style="max-width: 200px; height: auto;"></p>
                            @endif
                            @error('header_logo')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>


                    <div class="form-group">
                        <label class="control-label col-lg-2">Page Sub Header Text After Logo</label>
                        <div class="col-lg-10">
                            <input type="text" name="header_subtext" class="form-control" placeholder="Page Sub Header Text" value="{{ isset($record->header_subtext)? $record->header_subtext : old('header_subtext') }}">
                            @error('header_subtext') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">Page Sub Header2</label>
                        <div class="col-lg-10">
                            <input type="text" name="header_subtext2" class="form-control" placeholder="Page Sub Header2 Text" value="{{ isset($record->header_subtext2)? $record->header_subtext2 : old('header_subtext2') }}">
                            @error('header_subtext2') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2">Page Sub Header3</label>
                        <div class="col-lg-10">
                            <input type="text" name="header_subtext3" class="form-control" placeholder="Page Sub Header3 Text" value="{{ isset($record->header_subtext3)? $record->header_subtext3 : old('header_subtext3') }}">
                            @error('header_subtext3') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="display-block text-semibold">Important information (Like dos/don’ts/Rules/Guidelines) <span class="text-danger">*</span></label>
                        <textarea name="notes" id="summernote" cols="30" rows="10" class="form-control" placeholder="Type...">{{ !empty($record->notes)? $record->notes : old('notes') }}</textarea>
                        @error('notes') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-sm btn-primary">{{ $tags }}</button>
                    </div>

                </form>
            </div>
        </div>
        

    </div>


</div>



@endsection



@section('styles')

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">

@endsection

@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script type="text/javascript">

    $(document).ready(function() {

        $('#summernote').summernote({
            placeholder: 'Hello stand alone ui',
            tabsize: 2,
            height: 120,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });


    });

    document.addEventListener("DOMContentLoaded", function () {
    const checkbox = document.getElementById("is_start_end");
    const startAt = document.getElementById("start_at");
    const endAt = document.getElementById("end_at");

    function toggleFields() {
            const readonly = checkbox.checked;
            startAt.readOnly = readonly;
            endAt.readOnly = readonly;
        }

        // Run on page load
        toggleFields();

        // Run on checkbox change
        checkbox.addEventListener("change", toggleFields);
    });


</script>

@endsection