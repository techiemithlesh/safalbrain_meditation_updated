@extends('admin.layouts.master')

@section('title')
    <title>Create/Edit Banner 6 Content</title>
@endsection

@section('content')
    <div class="container">
        <h1>Edit Banner 6</h1>

        @if(session('success'))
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

        <form action="{{ route('admin.banner6.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="thumbnail">Thumbnail</label>
                <input type="file" name="thumbnail" id="thumbnail" class="form-control">
            </div>

            @if ($banner->thumbnail)
                <div class="form-group">
                    <img src="{{ asset($banner->thumbnail) }}" alt="Banner Thumbnail" style="max-width: 100%; height: 100px;">
                </div>
            @endif

            <div class="form-group">
                <label for="main_heading">Main Heading</label>
                <input type="text" name="main_heading" id="main_heading" value="{{ old('main_heading', $banner->main_heading) }}" class="form-control">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control">{{ old('description', $banner->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/34.1.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#description'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
