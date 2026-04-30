<div class="gown-card" onclick="toggleGownDetails(this)">
    <img src="{{ $gown->image_url }}" alt="{{ $gown->name }}" style="width: 100px; height: 100px; object-fit: cover;">
    <h3>{{ $gown->name }}</h3>
    <div class="gown-details" style="display: none; margin-top: 10px;">
        <p><strong>Size:</strong> {{ $gown->size }}</p>
        <p><strong>Price:</strong> ${{ number_format($gown->price, 2) }}</p>
    </div>
</div>

<script>
function toggleGownDetails(card) {
    var details = card.querySelector('.gown-details');
    if (details.style.display === 'none') {
        details.style.display = 'block';
    } else {
        details.style.display = 'none';
    }
}
</script>
