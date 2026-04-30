@extends('layouts.app', ['title' => 'Edit Gown'])

@section('content')
<div class="panel narrow">
    <h2 class="section-title">Edit Gown</h2>
    <form method="POST" action="{{ route('admin.gowns.update', $gown) }}" class="form-grid" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Name</label><input type="text" name="name" value="{{ $gown->name }}" required>
        <label>Description</label><input type="text" name="description" value="{{ $gown->description }}">
        <label>Size</label><input type="text" name="size" value="{{ $gown->size }}" required>
        <label>Color</label><input type="text" name="color" value="{{ $gown->color }}" required>
        <label>Rental Price</label><input type="number" step="0.01" name="rental_price" value="{{ $gown->rental_price }}" required>
        <label>Stock</label><input type="number" name="stock" min="0" value="{{ $gown->stock }}" required>
        <label>Availability</label>
        <select name="availability_status" required>
            <option value="1" @selected($gown->availability_status)>Available</option>
            <option value="0" @selected(!$gown->availability_status)>Unavailable</option>
        </select>
        <label>Image Upload</label><input id="image-upload" type="file" name="image" accept="image/*">
        <label>Image Preview</label>
        <img id="image-preview" src="{{ $gown->image_url }}" alt="Selected image preview" style="max-width: 220px; border-radius: 8px; {{ $gown->image_url ? '' : 'display: none;' }}">
        <label>Category</label>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->category_id }}" @selected($gown->category_id === $category->category_id)>{{ $category->category_name }}</option>
            @endforeach
        </select>
        <label>Supplier</label>
        <select name="supplier_id" required>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->supplier_id }}" @selected($gown->supplier_id === $supplier->supplier_id)>{{ $supplier->name }}</option>
            @endforeach
        </select>
        <button class="btn-primary" type="submit">Update</button>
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
                preview.src = '{{ $gown->image_url }}';
                preview.style.display = preview.src ? 'block' : 'none';
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        });
    })();
</script>
@endsection
