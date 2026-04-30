@extends('layouts.app', ['title' => 'Browse Gowns'])

@section('content')
<div class="panel">
    <form method="GET" action="{{ route('customer.browse') }}" class="filters">
        <input type="text" name="search" placeholder="Search gowns..." value="{{ request('search') }}">

        <select name="category_id">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->category_id }}" @selected((string) request('category_id') === (string) $category->category_id)>
                    {{ $category->category_name }}
                </option>
            @endforeach
        </select>

        <select name="size">
            <option value="">All Sizes</option>
            @foreach($sizes as $size)
                <option value="{{ $size }}" @selected(request('size') === $size)>{{ $size }}</option>
            @endforeach
        </select>

        <button class="btn-outline" type="submit">Apply Filters</button>
    </form>
</div>

<div class="cards-grid">
    @forelse($gowns as $gown)
        <article class="gown-card toggle-gown-details">
            <div class="gown-media">
                <img
                    class="js-card-image"
                    src="{{ $gown->image_url ?: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=900&q=80' }}"
                    alt="{{ $gown->name }}"
                    loading="lazy"
                    decoding="async"
                >
            </div>
            <div class="gown-body">
                <h3>{{ $gown->name }}</h3>
                <div class="card-actions">
                    <button type="button" class="btn-outline btn-small" onclick="toggleGownDetails(this)">View</button>
                    <form action="{{ route('customer.cart.add', $gown->gown_id) }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-primary btn-small">Add to Cart</button>
                    </form>
                </div>
                <div class="gown-details" style="display: none;">
                    <div class="description">{{ $gown->description ?? 'No description available.' }}</div>
                    <div class="meta-row">
                        <div><small>Size</small><strong>{{ $gown->size }}</strong></div>
                        <div><small>Color</small><strong>{{ $gown->color }}</strong></div>
                        <div><small>Available</small><strong>{{ $gown->availability_status ? 'Yes' : 'No' }}</strong></div>
                    </div>
                    <div class="price">&#8369;{{ number_format($gown->rental_price, 0) }}/day</div>
                    <div class="card-actions" style="margin-top:10px; gap:8px; display:flex; justify-content:flex-start; align-items:center;">
                        <form action="{{ route('customer.cart.add', $gown->gown_id) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn-primary btn-small">Rent</button>
                        </form>
                    </div>
                </div>
            </div>
        </article>
    @empty
        <div class="panel">No gowns match your filters yet.</div>
    @endforelse
</div>

<div class="pagination-wrap">
    {{ $gowns->links() }}
</div>

@push('scripts')
<script>
function toggleGownDetails(btn) {
    var currentCard = btn.closest('.gown-card');
    var currentDetails = currentCard.querySelector('.gown-details');

    document.querySelectorAll('.gown-card').forEach(function(card) {
        var details = card.querySelector('.gown-details');
        var viewButton = card.querySelector('button.btn-outline');
        if (card !== currentCard && details) {
            details.style.display = 'none';
            if (viewButton) {
                viewButton.textContent = 'View';
            }
        }
    });

    if (currentDetails.style.display === 'none' || currentDetails.style.display === '') {
        currentDetails.style.display = 'block';
        btn.textContent = 'Hide';
    } else {
        currentDetails.style.display = 'none';
        btn.textContent = 'View';
    }
}
</script>
@endpush
@endsection
