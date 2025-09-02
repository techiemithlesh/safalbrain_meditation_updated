@extends('admin.layouts.master')

@section('title')
     <title>Update Whatsapp Setting</title>
@endsection

@section('content')
    <div class="container">
        <h1>Update Whatsapp Setting</h1>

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
    
     @if ($whatsappLink)
            <form action="{{ route('whatsapp.setting.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="price">Whatsapp Group Link</label>
                    <input type="url" name="whatsapp_link" id="price" class="form-control" value="{{ $whatsappLink }}">
                </div>

                <button class="btn btn-primary">Update Whatsapp </button>
            </form>
        @else
            <p>No settings found.</p>
        @endif
    
    </div>
@endsection