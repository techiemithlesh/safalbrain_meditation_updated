@extends('admin.layouts.master')

@section('title')
    <title>Admin - Update Banner</title>
@endsection

@section('content')
    <div class="container">
        <h1>Update Banner</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.banner1.update', $hero_banner->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="bg_color">Background Color</label>
                <input type="color" id="bg_color" name="bg_color" class="form-control"
                    value="{{ $hero_banner->bg_color ?? '' }}">
            </div>
            <div class="form-group">
                <label for="image_path">Image Icon</label>
                <input type="file" id="image_path" name="image_path" class="form-control">
                @if ($hero_banner->image_path)
                    <img src="{{ asset($hero_banner->image_path) }}" alt="Image Icon" style="max-width: 100px; margin-top: 10px;">
                @endif
            </div>
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" class="form-control"
                    value="{{ $hero_banner->title ?? '' }}">
            </div>
            <div class="form-group">
                <label for="subtitle">Subtitle</label>
                <input type="text" id="subtitle" name="subtitle" class="form-control"
                    value="{{ $hero_banner->subtitle ?? '' }}">
            </div>
            <div class="form-group">
                <label for="container_color">Box Color</label>
                <input type="color" id="container_color" name="container_color"
                    value="{{ $hero_banner->container_color ?? '' }}" class="form-control" />
            </div>
            <div class="form-group">
                <label for="content">Content</label>
                <textarea id="content" name="content" class="form-control">{{ $hero_banner->content ?? '' }}</textarea>
            </div>
            <div class="form-group">
                <label for="sub_content">Sub Content</label>
                <input type="text" id="sub_content" name="sub_content" class="form-control"
                    value="{{ $hero_banner->sub_content ?? '' }}">
            </div>

            <div class="form-group">
                <label for="sub_content_color">Sub Content Text Color</label>
                <input type="color" id="sub_content_color" name="sub_content_color" class="form-control"
                    value="{{ $hero_banner->sub_content_color ?? '' }}">
            </div>

            <div class="form-group">
                <label for="hero_image_path">Hero Image SIZE (408 X 612)</label>
                <input type="file" id="hero_image_path" name="hero_image_path" class="form-control">
                @if ($hero_banner->hero_image_path)
                    <img src="{{ asset($hero_banner->hero_image_path) }}" alt="Hero Image" style="max-width: 100px; margin-top: 10px;">
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Update Banner</button>
        </form>
    </div>
@endsection
