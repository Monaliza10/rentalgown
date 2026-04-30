@extends('layouts.app', ['title' => 'Edit Category'])

@section('content')
<div class="panel narrow">
    <h2 class="section-title">Edit Category</h2>
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="form-grid">
        @csrf
        @method('PUT')
        <label>Category Name</label>
        <input type="text" name="category_name" value="{{ $category->category_name }}" required>
        <button class="btn-primary" type="submit">Update</button>
    </form>
</div>
@endsection
