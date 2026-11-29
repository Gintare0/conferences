import 'bootstrap';
import flatpickr from 'flatpickr';
import { Lithuanian } from 'flatpickr/dist/l10n/lt.js';
import 'flatpickr/dist/flatpickr.min.css';

document.addEventListener('DOMContentLoaded', () => {
    // Date picker for conference forms
    flatpickr('.js-datepicker', {
        dateFormat: 'Y-m-d',
        locale: Lithuanian,
    });

    // Time picker for conference forms
    flatpickr('.js-timepicker', {
        enableTime: true,
        noCalendar: true,
        dateFormat: 'H:i',
        time_24hr: true,
    });
});
