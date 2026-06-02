<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Delete Confirmation') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="deleteConfirmQuestion"></div>
                <div id="deleteConfirmDatetime" class="mt-2 text-muted small" style="display:none">
                    <i class="las la-clock me-1"></i><span id="deleteConfirmDatetimeValue"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="button" class="btn btn-danger" id="deleteConfirmBtn">{{ __('Delete') }}</button>
            </div>
        </div>
    </div>
</div>
<form id="deleteConfirmForm" method="POST" style="display:none">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.confirmationBtn');
            if (!btn) { return; }
            e.preventDefault();

            document.getElementById('deleteConfirmQuestion').textContent = btn.dataset.question ?? '{{ __('Are you sure?') }}';

            const datetimeEl = document.getElementById('deleteConfirmDatetime');
            if (btn.dataset.datetime) {
                document.getElementById('deleteConfirmDatetimeValue').textContent = btn.dataset.datetime;
                datetimeEl.style.display = '';
            } else {
                datetimeEl.style.display = 'none';
            }

            document.getElementById('deleteConfirmBtn').onclick = function () {
                const form = document.getElementById('deleteConfirmForm');
                form.action = btn.dataset.action;
                form.submit();
            };

            modal.show();
        });
    });
</script>
@endpush
