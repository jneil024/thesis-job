@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Category</h2>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div>
            <label>Category Name:</label>
            <input type="text" name="name" value="{{ old('name') }}">
            @error('name')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>
        <button type="submit">Save</button>
    </form>
</div>
@endsection
