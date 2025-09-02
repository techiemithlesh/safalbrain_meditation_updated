@extends('admin.layouts.master')

@section('title')
    <title>Create/Edit Banner 4 Content</title>
@endsection

@section('content')
    <div class="container-fluid">
        <h1 class="mb-4">{{ $banner ? 'Edit Banner' : 'Create Banner' }}</h1>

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
                <form action="{{ route('admin.banner4.store') }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="bg_color" class="form-label">Background Color</label>
                            <input type="text" class="form-control" name="bg_color" id="bg_color" value="{{ $banner ? $banner->bg_color : '#0097B2' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="box_color" class="form-label">Box Color</label>
                            <input type="text" class="form-control" name="box_color" id="box_color" value="{{ $banner ? $banner->box_color : '#ffffff' }}" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="no_of_days" class="form-label">Number of Days</label>
                            <select class="form-select" name="no_of_days" id="no_of_days" required>
                                @for ($i = 1; $i <= 7; $i++)
                                    <option value="{{ $i }}" {{ $banner && $banner->no_of_days == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div id="descriptions">
                        @for ($i = 0; $i < 7; $i++)
                            <div class="row mb-3 description-box" id="description-box-{{ $i }}">
                                <div class="col-12">
                                    <label for="descriptions[{{ $i }}]" class="form-label">Day {{ $i + 1 }} Description</label>
                                    <textarea class="form-control description" name="descriptions[{{ $i }}]" rows="3" id >{{ $descriptions->where('day_number', $i + 1)->first()->description ?? old('descriptions.'.$i) }}</textarea>
                                </div>
                            </div>
                        @endfor
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const noOfDaysInput = document.getElementById('no_of_days');
            const descriptionsDiv = document.getElementById('descriptions');

            function updateDescriptionBoxes() {
                const noOfDays = parseInt(noOfDaysInput.value, 10);
                const descriptionBoxes = descriptionsDiv.querySelectorAll('.description-box');

                descriptionBoxes.forEach((box, index) => {
                    if (index < noOfDays) {
                        box.style.display = 'block';
                    } else {
                        box.style.display = 'none';
                    }
                });
            }

            noOfDaysInput.addEventListener('change', updateDescriptionBoxes);

            updateDescriptionBoxes();
        });
        
        
        // CODE EDITOR
       // Initialize ClassicEditor for each description textarea
        document.addEventListener('DOMContentLoaded', function () {
            const descriptionTextareas = document.querySelectorAll('.description');
            descriptionTextareas.forEach((textarea) => {
                ClassicEditor.create(textarea)
                    .catch(error => {
                        console.error(error);
                    });
            });
        });
    </script>
@endsection
