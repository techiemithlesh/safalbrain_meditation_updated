@extends('admin.layouts.master')

@section('title')
    <title>Payment List</title>
@endsection

@section('content')
    <div class="container-fluid">
        <h1 class="mb-4">Registration List</h1>

        <div class="table-responsive">
            @if ($paymentRegistration->isEmpty())
                <div class="alert alert-info" role="alert">
                    No payments REGISTRATION available to show.
                </div>
            @else
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>S NO</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>City</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paymentRegistration as $index => $payment)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $payment->name }}</td>
                                <td>{{ $payment->email }}</td>
                                <td>{{ $payment->phone }}</td>
                                <td>{{ $payment->city }}</td>
                                <td>{{ $payment->created_at }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-end mt-3">
                    @if ($paymentRegistration->previousPageUrl())
                        <a href="{{ $paymentRegistration->previousPageUrl() }}" class="mx-2 btn btn-primary">&laquo; Previous</a>
                    @endif
                    @if ($paymentRegistration->nextPageUrl())
                        <a href="{{ $paymentRegistration->nextPageUrl() }}" class="mx-2 btn btn-primary">Next &raquo;</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
