@extends('admin.layouts.master')

@section('title')
    <title>Update Workshop</title>
@endsection

@section('content')
    <div class="container-fluid">
        <h1>Update Workshop</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <ul>
                    @foreach (session('error') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.update.workshop') }}" method="POST">
            @csrf
            <div class="grid-container" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
                <div class="form-group">
                    <label for="bg_color">Background Color</label>
                    <input type="color" id="bg_color" name="bg_color" class="form-control" value="{{ old('bg_color', $workshop->bg_color) }}">
                </div>
                <div class="form-group">
                    <label for="top_heading_bg_color">Top Heading Background Color</label>
                    <input type="color" id="top_heading_bg_color" name="top_heading_bg_color" class="form-control" value="{{ old('top_heading_bg_color', $workshop->top_heading_bg_color) }}">
                </div>
                <div class="form-group">
                    <label for="top_heading_txt_color">Top Heading Text Color</label>
                    <input type="color" id="top_heading_txt_color" name="top_heading_txt_color" class="form-control" value="{{ old('top_heading_txt_color', $workshop->top_heading_txt_color) }}">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <div class="form-group">
                    <label for="top_heading_txt">Top Heading Text</label>
                    <textarea id="top_heading_txt" name="top_heading_txt" class="form-control">{{ old('top_heading_txt', $workshop->top_heading_txt) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="top_sub_heading">Top Sub Heading</label>
                    <textarea id="top_sub_heading" name="top_sub_heading" class="form-control">{{ old('top_sub_heading', $workshop->top_sub_heading) }}</textarea>
                </div>
            </div>

            <div class="" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <div class="form-group">
                    <label for="workshop_start_date">Workshop Start Date</label>
                    <input type="date" id="workshop_start_date" name="workshop_start_date" class="form-control" value="{{ old('workshop_start_date', $workshop->workshop_start_date) }}">
                </div>
                <div class="form-group">
                    <label for="workshop_end_date">Workshop End Date</label>
                    <input type="date" id="workshop_end_date" name="workshop_end_date" class="form-control" value="{{ old('workshop_end_date', $workshop->workshop_end_date) }}">
                </div>
                <div class="form-group">
                    <label for="workshop_start_time">Workshop Start Time</label>
                    <input type="time" id="workshop_start_time" name="workshop_start_time" class="form-control" value="{{ old('workshop_start_time', \Carbon\Carbon::parse($workshop->workshop_start_time)->format('H:i')) }}">
                </div>
                <div class="form-group">
                    <label for="workshop_end_time">Workshop End Time</label>
                    <input type="time" id="workshop_end_time" name="workshop_end_time" class="form-control" value="{{ old('workshop_end_time', \Carbon\Carbon::parse($workshop->workshop_end_time)->format('H:i')) }}">
                </div>
            </div>


            <button type="submit" class="btn btn-primary">Update Workshop</button>
        </form>
    </div>
@endsection
