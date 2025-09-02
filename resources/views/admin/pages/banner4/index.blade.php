@extends('admin.layouts.master')

@section('title')
    <title>Banner 4 List</title>
@endsection

@section('content')
    <div class="container">
        <h1>Banner 4 List</h1>
        <a href="{{ route('banner4.create') }}" class="btn btn-primary mb-2">Add New Banner</a>

        @if ($banners->isEmpty())
            <div class="alert alert-info">No banners found.</div>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Background Color</th>
                        <th>Box Color</th>
                        <th>No of Days</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($banners as $banner)
                        <tr>
                            <td>{{ $banner->id }}</td>
                            <td>{{ $banner->bg_color }}</td>
                            <td>{{ $banner->box_color }}</td>
                            <td>{{ $banner->no_of_days }}</td>
                            <td>
                                <a href="{{ route('banner4.edit', $banner->id) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('banner4.destroy', $banner->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                                <a href="{{ route('banner4.descriptions.index', $banner->id) }}" class="btn btn-secondary">Descriptions</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $banners->links() }}
        @endif
    </div>
@endsection
