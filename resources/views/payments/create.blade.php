@extends('layout.app')

@section('title') {{ isset($title) ? $title : 'Add Payment' }} @endsection

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="panel panel-flat">

    <div class="panel-heading">
        <h5 class="panel-title">{{ isset($title) ? $title : 'Add Payment' }}</h5>
        <div class="heading-elements">
            <a href="{{ route('payments.index') }}" class="btn btn-md btn-warning">Back</a>
        </div>
    </div>

    <div class="panel-body">

        <form class="form-horizontal"
            action="{{ isset($payment->id) 
                        ? route('payments.update', ['payment' => $payment->id]) 
                        : route('payments.store') }}"
            method="post"
            enctype="multipart/form-data">
            @csrf
            @if(isset($payment->id))
                @method('put')
            @endif

            @php $isEdit = isset($payment->id); @endphp

            <!-- Event -->
            <div class="form-group">
                <label class="control-label col-lg-2">Select Event</label>
                <div class="col-lg-4">
                    <select name="event_id" class="form-control" {{ $isEdit ? 'disabled' : '' }} required>
                        <option value="">-- Choose Event --</option>
                        @foreach($events as $event)
                            <option value="{{ $event->event_id }}" 
                                {{ old('event_id', $payment->event_id ?? ($isEdit ? '' : 668534)) == $event->event_id ? 'selected' : '' }}>
                                {{ $event->event_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('event_id') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>

            <!-- Customer Name -->
            <div class="form-group">
                <label class="control-label col-lg-2">Customer Name</label>
                <div class="col-lg-4">
                   <input class="form-control" type="text" name="guest_name" 
                        value="{{ $customer->fname . ' ' . $customer->lname }}{{ isset($customer->reg_id) ? ' (' . $customer->reg_id . ')' : '' }}" 
                        readonly>
                    <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                </div>
            </div>

            <!-- Amount -->
            <div class="form-group">
                <label class="control-label col-lg-2">Amount</label>
                <div class="col-lg-4">
                    <input type="number" name="amount" class="form-control" 
                        value="{{ old('amount', $payment->amount ?? 1000) }}" 
                        {{ $isEdit ? 'readonly' : 'required' }}>
                </div>
            </div>

            <!-- Payment Date -->
            <div class="form-group">
                <label class="control-label col-lg-2">Payment Date</label>
                <div class="col-lg-4">
                    <input type="date" name="date_of_payment" class="form-control" 
                           value="{{ old('date_of_payment', $payment->date_of_payment ?? '') }}" {{ $isEdit ? 'readonly' : 'required' }}>
                </div>
            </div>

            <!-- Mode of Payment -->
            <div class="form-group">
                <label class="control-label col-lg-2">Mode of Payment</label>
                <div class="col-lg-4">
                    @foreach(['Cash','Bank Transfer','UPI','Card'] as $mode)
                        <label style="margin-right:15px;">
                            <input type="radio" name="mode_of_payment" value="{{ $mode }}" 
                                {{ old('mode_of_payment', $payment->mode_of_payment ?? 'Cash') == $mode ? 'checked' : '' }} required>
                            {{ $mode }}
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Attachment Upload -->
            <div class="form-group mb-3">
                <label class="col-lg-2 col-form-label">Attachment</label>
                <div class="col-lg-4">
                    <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf,.docx" class="form-control">
                    @error('attachment') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>

            <!-- View / Download Attachment -->
            @if(isset($payment) && $payment->attachment)
            <div class="form-group">
                <div class="col-lg-2"></div>
                <div class="col-lg-4">
                    <a href="{{ asset('storage/' . $payment->attachment) }}" 
                    class="btn btn-info btn-sm" 
                    target="_blank" 
                    download>
                        <i class="fas fa-download"></i> 
                    </a>
                </div>
            </div>
            @endif

            <!-- Status -->
            <div class="form-group">
                <label class="control-label col-lg-2">Status</label>
                <div class="col-lg-4">
                    <select name="status" class="form-control">
                        @foreach(['Completed','Pending','Refunded','Failed'] as $status)
                            <option value="{{ $status }}" {{ old('status', $payment->status ?? '') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Submit -->
            <div class="form-group text-right">
                <button type="submit" class="btn btn-sm btn-primary">
                    {{ $isEdit ? 'Update Payment' : 'Save Payment' }}
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
