@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Upload Raw Data File</h1>

    <p><strong>Note:</strong> We only use your file for on-the-fly processing.
        It is deleted automatically right after processing. We do not store your data.
    </p>

    @if (session('status'))
        <div class="alert alert-success mt-3">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('upload.handle') }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf
        <div class="form-group">
            <label for="data_file">Choose file (CSV or Excel):</label>
            <input type="file" name="data_file" id="data_file" class="form-control-file" required>
        </div>

        <button type="submit" class="btn btn-primary mt-2">Upload & Process</button>
    </form>
</div>
@endsection
