@extends('layouts.app', ['title' => 'Gowns'])

@section('content')
<section class="panel admin-panel">
    <div class="admin-header-row">
        <h2 class="section-title">Manage Gowns</h2>
        <a class="btn-primary small" href="{{ route('admin.gowns.create') }}">+ Add New Gown</a>
    </div>

    <table class="table admin-table">
        <thead>
            <tr>
                <th>GOWN</th>
                <th>CATEGORY</th>
                <th>SIZE/COLOR</th>
                <th>PRICE/DAY</th>
                <th>STOCK</th>
                <th>STATUS</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($gowns as $gown)
                <tr>
                    <td>
                        <div class="gown-cell">
                            <img src="{{ $gown->image_url ?: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=240&q=80' }}" alt="{{ $gown->name }}">
                            <span>{{ $gown->name }}</span>
                        </div>
                    </td>
                    <td>{{ $gown->category?->category_name }}</td>
                    <td>{{ $gown->size }} / {{ $gown->color }}</td>
                    <td class="txt-primary">&#8369;{{ number_format($gown->rental_price, 0) }}</td>
                    <td>{{ $gown->stock }}/{{ $gown->stock }}</td>
                    <td><span class="status-chip success">{{ $gown->availability_status ? 'available' : 'unavailable' }}</span></td>
                    <td class="actions icon-actions">
                        <a href="{{ route('admin.gowns.edit', $gown) }}" class="icon-link">&#9998;</a>
                        <form action="{{ route('admin.gowns.destroy', $gown) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="icon-link danger" type="submit">&#128465;</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $gowns->links() }}
</section>
@endsection
