@extends('admin.layouts.master')

@section('title')
    <title>Create/Edit Banner 5 Content</title>
@endsection

@section('content')
    <div class="container">
        <h1>Edit Banner 5</h1>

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

        <form action="{{ route('admin.banner7.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="bg_color">Background Color</label>
                        <input type="color" name="bg_color" id="bg_color" value="{{ old('bg_color', $banner->bg_color) }}" class="form-control">
                    </div>
                </div>

                <div class="col-md-3">

                <div class="form-group">
                    <label for="box_bg_color">Box Background Color</label>
                    <input type="color" name="box_bg_color" id="box_bg_color" value="{{ old('box_bg_color', $banner->box_bg_color) }}" class="form-control">
                </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label for="box_txt_color">Box Text Color</label>
                        <input type="color" name="box_txt_color" id="box_txt_color" value="{{ old('box_txt_color', $banner->box_txt_color) }}" class="form-control">
                    </div>
                </div>

               <div class="col-md-3">
                <div class="form-group">
                    <label for="desc_txt_color">Description Text Color</label>
                    <input type="color" name="desc_txt_color" id="desc_txt_color" value="{{ $banner->desc_txt_color }}" class="form-control">
                </div>
               </div>


            </div>



            <div class="form-group">
                <label for="desc1">Description 1</label>
                <textarea name="desc1" id="desc1" class="form-control">{{ $banner->desc1 }}</textarea>
            </div>

            <div class="form-group">
                <label for="desc2">Description 2</label>
                <textarea name="desc2" id="desc2" class="form-control">{{ $banner->desc2 }}</textarea>
            </div>

            <div class="form-group">
                <label for="desc3">Description 3</label>
                <textarea name="desc3" id="desc3" class="form-control">{{ $banner->desc3 }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>

    <script>
        ClassicEditor.create(document.querySelector('#desc1'))
            .catch(error => {
                console.error(error);
            });

            ClassicEditor.create(document.querySelector('#desc2'))
            .catch(error => {
                console.error(error);
            });

            ClassicEditor.create(document.querySelector('#desc3'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
