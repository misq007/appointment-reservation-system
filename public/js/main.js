$(function () {
    $('.datetime-picker').each(function () {
        flatpickr(this, {
            enableTime: true,
            dateFormat: 'Y-m-d\\TH:i',
            altInput: true,
            altFormat: 'd/m/Y H:i',
            time_24hr: true,
            minDate: $(this).data('min-date') || null,
            altInputClass: this.className,
        });
    });
});
