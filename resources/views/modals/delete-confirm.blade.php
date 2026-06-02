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
    $(function () {
        const modal = new bootstrap.Modal($('#deleteConfirmModal')[0]);

        $(document).on('click', '.confirmationBtn', function (e) {
            e.preventDefault();
            const $btn = $(this);

            $('#deleteConfirmQuestion').text($btn.data('question') || '{{ __('Are you sure?') }}');

            const datetime = $btn.data('datetime');
            if (datetime) {
                $('#deleteConfirmDatetimeValue').text(datetime);
                $('#deleteConfirmDatetime').show();
            } else {
                $('#deleteConfirmDatetime').hide();
            }

            $('#deleteConfirmBtn').off('click').on('click', function () {
                $('#deleteConfirmForm').attr('action', $btn.data('action')).submit();
            });

            modal.show();
        });
    });
</script>
@endpush
