<div class="star-rating" style="display:flex;gap:4px;flex-direction:row-reverse;justify-content:flex-end">
    @for($i = 5; $i >= 1; $i--)
    <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" class="star-input"
        style="display:none" {{ isset($selected) && $selected == $i ? 'checked' : '' }}>
    <label for="star{{ $i }}" style="cursor:pointer;font-size:28px;color:#e2e8f0;transition:color .15s" class="star-label">
        <i class="fas fa-star"></i>
    </label>
    @endfor
</div>
<div id="ratingText" style="font-size:12px;color:var(--text-muted);margin-top:4px">
    @if(isset($selected) && $selected > 0)
        {{ ['','Sangat Buruk','Buruk','Cukup','Bagus','Sangat Bagus'][$selected] }}
    @else
        Pilih rating
    @endif
</div>

@push('scripts')
<script>
(function() {
    const labels = ['','Sangat Buruk','Buruk','Cukup','Bagus','Sangat Bagus'];
    const stars  = document.querySelectorAll('.star-label');
    const inputs = document.querySelectorAll('.star-input');
    const text   = document.getElementById('ratingText');

    function updateStars(val) {
        stars.forEach((s, idx) => {
            // stars are reversed (5 to 1), idx 0 = star5
            const starVal = 5 - idx;
            s.style.color = starVal <= val ? '#fbbf24' : '#e2e8f0';
        });
        text.textContent = labels[val] || 'Pilih rating';
    }

    inputs.forEach(input => {
        input.addEventListener('change', () => updateStars(parseInt(input.value)));
    });

    // Init
    const checked = document.querySelector('.star-input:checked');
    if (checked) updateStars(parseInt(checked.value));
})();
</script>
@endpush
