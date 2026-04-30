@extends('layouts.app', ['title' => 'Suppliers'])

@section('content')
<div class="panel">
    <div class="summary-row">
        <h2 class="section-title">Suppliers</h2>
        <a class="btn-primary small" href="{{ route('admin.suppliers.create') }}">Add Supplier</a>
    </div>

    <table class="table">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody>
            @foreach($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->supplier_id }}</td>
                    <td>{{ $supplier->name }}</td>
                    <td>{{ $supplier->contact_email }}</td>
                    <td>{{ $supplier->phone }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="btn-outline small">Edit</a>
                        <form action="{{ route('admin.suppliers.destroy', $supplier) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="link-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $suppliers->links() }}
</div>
@endsection
