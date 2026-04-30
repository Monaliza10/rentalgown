@extends('layouts.app', ['title' => 'Create Supplier'])

@section('content')
<div class="panel narrow">
    <h2 class="section-title">Create Supplier</h2>
    <form method="POST" action="{{ route('admin.suppliers.store') }}" class="form-grid">
        @csrf
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Contact Email</label>
        <input type="email" name="contact_email">

        <label>Phone</label>
        <input type="text" name="phone">

        <label>Address</label>
        <input type="text" name="address">

        <button class="btn-primary" type="submit">Save</button>
    </form>
</div>
@endsection
