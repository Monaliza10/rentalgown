@extends('layouts.app', ['title' => 'Create Gown'])

@section('content')
<div class="panel narrow">
    <h2 class="section-title">Create Gown</h2>
    <form method="POST" action="{{ route('admin.gowns.store') }}" class="form-grid" enctype="multipart/form-data">
        @csrf
        <label>Name</label><input type="text" name="name" required>
        <label>Description</label><input type="text" name="description">
        <label>Size</label><input type="text" name="size" required>
        <label>Color</label><input type="text" name="color" required>
        <label>Rental Price</label><input type="number" step="0.01" name="rental_price" required>
        <label>Stock</label><input type="number" name="stock" min="0" value="1" required>
        <label>Availability</label>
        <select name="availability_status" required>
            <option value="1">Available</option>
            <option value="0">Unavailable</option>
        </select>
        <label>Image Upload</label><input id="image-upload" type="file" name="image" accept="image/*">
        <label>Image Preview</label>
        <img id="image-preview" alt="Selected image preview" style="max-width: 220px; border-radius: 8px; display: none;">
        <label>Category</label>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
            @endforeach
        </select>
        <label>Supplier</label>
        <select name="supplier_id" required>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->supplier_id }}">{{ $supplier->name }}</option>
            @endforeach
        </select>
        <button class="btn-primary" type="submit">Save</button>
    </form>
</div>

<script>
    (function () {
        const input = document.getElementById('image-upload');
        const preview = document.getElementById('image-preview');

        if (!input || !preview) {
            return;
        }

        input.addEventListener('change', function (event) {
            const file = event.target.files && event.target.files[0];

            if (!file) {
                preview.removeAttribute('src');
                preview.style.display = 'none';
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        });
    })();
</script>
@endsection
