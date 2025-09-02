@extends('admin.layouts.master')

@section('title')
    <title>Edit Main Headings</title>
@endsection

@section('content')
    <div class="container-fluid">
        <h1 class="mb-4">Edit Main Headings</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('main_headings.update') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="main_heading1">Main Heading 1</label>
                <textarea id="main_heading1" name="main_heading1" class="form-control" required>{{ $headings['main_heading1']->value ?? '' }}</textarea>
            </div>
            <div class="form-group">
                <label for="main_heading2">Main Heading 2</label>
                <textarea id="main_heading2" name="main_heading2" class="form-control" required>{{ $headings['main_heading2']->value ?? '' }}</textarea>
            </div>
            <div class="form-group">
                <label for="main_heading3">Main Heading 3</label>
                <textarea id="main_heading3" name="main_heading3" class="form-control" required>{{ $headings['main_heading3']->value ?? '' }}</textarea>
            </div>
            <div class="form-group">
                <label for="main_heading4">Main Heading 4</label>
                <textarea id="main_heading4" name="main_heading4" class="form-control" required>{{ $headings['main_heading4']->value ?? '' }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            ClassicEditor.create(document.querySelector('#main_heading1'))
                .catch(error => {
                    console.error(error);
                });

            ClassicEditor.create(document.querySelector('#main_heading2'))
                .catch(error => {
                    console.error(error);
                });

            ClassicEditor.create(document.querySelector('#main_heading3'))
                .catch(error => {
                    console.error(error);
                });

            ClassicEditor.create(document.querySelector('#main_heading4'))
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
@endsection
