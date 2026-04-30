@extends('layouts.app', ['title' => 'Edit Supplier'])

@section('content')
<div class="panel narrow">
    <h2 class="section-title">Edit Supplier</h2>
    <form method="POST" action="{{ route('admin.suppliers.update', $supplier) }}" class="form-grid">
        @csrf
        @method('PUT')
        <label>Name</label>
        <input type="text" name="name" value="{{ $supplier->name }}" required>

        <label>Contact Email</label>
        <input type="email" name="contact_email" value="{{ $supplier->contact_email }}">

        <label>Phone</label>
        <input type="text" name="phone" value="{{ $supplier->phone }}">

        <label>Address</label>
        <input type="text" name="address" value="{{ $supplier->address }}">

        <button class="btn-primary" type="submit">Update</button>
    </form>
</div>
@endsection
