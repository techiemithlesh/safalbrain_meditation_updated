@extends('admin.layouts.master')

@section('title')
    <title>Banner 3</title>
@endsection

@section('content')
    <div class="container-fluid">
        <h1 class="mb-4">Banner 3</h1>

        <div class="table-responsive">
            @if ($banners->isEmpty())
                <div class="alert alert-info" role="alert">
                    No Banner details available to show.
                </div>
            @else
                 <div class="my-4">
                    <a class="btn btn-primary" href="{{ route('admin.banner3.create') }}">Create</a>
                 </div>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>S NO</th>
                            <th>Thumbnail</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($banners as $index => $banner)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($banner->thumbnail)
                                       <img src="{{ asset($banner->thumbnail) }}" width="100px" height="100px" />
                                    @endif
                                </td>
                                <td>{!! $banner->description !!}</td>

                                <td>{{ $banner->status }}</td>
                                <td style="display: flex">
                                    <a class="btn btn-primary mx-2" href="{{ route('admin.banner3.edit', $banner->id) }}">Edit</a>
                                    <form action="{{ route('admin.banner3.delete', $banner->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-end mt-3">
                    @if ($banners->previousPageUrl())
                        <a href="{{ $banner->previousPageUrl() }}" class="mx-2 btn btn-primary">&laquo; Previous</a>
                    @endif
                    @if ($banners->nextPageUrl())
                        <a href="{{ $banner->nextPageUrl() }}" class="mx-2 btn btn-primary">Next &raquo;</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
