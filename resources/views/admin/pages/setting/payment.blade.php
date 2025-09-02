@extends('admin.layouts.master')

@section('title')
    <title>Payment Setting</title>
@endsection

@section('content')
<div class="container">
    <h1>Payment Setting</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('payment.setting.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="payment_enabled">Enable Payment</label>
            <select name="payment_enabled" id="payment_enabled" class="form-control">
                <option value="1" {{ $setting && $setting->is_payment_enable ? 'selected' : '' }}>Enabled</option>
                <option value="0" {{ $setting && !$setting->is_payment_enable ? 'selected' : '' }}>Disabled</option>
            </select>
        </div>

        <button class="btn btn-primary">Update Payment Setting</button>
    </form>
</div>
@endsection
