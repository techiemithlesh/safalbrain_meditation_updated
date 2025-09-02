@extends('admin.layouts.master')

@section('title')
    <title>Edit Banner 3</title>
@endsection

@section('content')
    <div class="container-fluid">
        <h1 class="mb-4">Edit Banner 3</h1>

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

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.banner3.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="thumbnail" class="form-label">Thumbnail</label>
                        <input type="file" class="form-control" id="thumbnail" name="thumbnail">
                        @if ($banner->thumbnail)
                            <img src="{{ asset($banner->thumbnail) }}" class="mt-2" style="max-width: 200px;" />
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ $banner->description }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" {{ $banner->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="disable" {{ $banner->status == 'disable' ? 'selected' : '' }}>Disable</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        ClassicEditor.create(document.querySelector('#description'), )
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
