@extends('layouts.app', ['title' => 'Create Category'])

@section('content')
<div class="panel narrow">
    <h2 class="section-title">Create Category</h2>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="form-grid">
        @csrf
        <label>Category Name</label>
        <input type="text" name="category_name" required>
        <button class="btn-primary" type="submit">Save</button>
    </form>
</div>
@endsection
