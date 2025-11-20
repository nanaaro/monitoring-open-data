document.addEventListener("DOMContentLoaded", function () {
    const form    = document.getElementById("filterForm");
    const label   = document.getElementById("calendarLabel");
    const input   = document.getElementById("datepicker");
    const wrapper = document.getElementById("calendarWrapper");
    const btn     = document.getElementById("btnCalendar");

    if (!form || !input) return;

    const opts = {
        mode: "range",
        dateFormat: "F Y",
        onChange(selectedDates, dateStr) {
            if (dateStr && label) label.textContent = dateStr;
        },
        onClose(selectedDates, dateStr) {
            if (dateStr && form) form.submit();
        },
        appendTo: wrapper || undefined
    };

    // Pakai monthSelect kalau tersedia, kalau tidak tersedia tetap jalan tanpa plugin
    if (window.monthSelectPlugin) {
        opts.plugins = [new monthSelectPlugin({
            shorthand: true,
            dateFormat: "F Y",
            altFormat: "F Y"
        })];
    }

    const fp = flatpickr(input, opts);

    // Buka kalender saat wrapper atau tombol di-klik (mana yang ada)
    const openTrigger = btn || wrapper;
    if (openTrigger) {
        openTrigger.addEventListener("click", function () {
            fp.open();
        });
    } else {
        // fallback terakhir: fokus ke input akan buka kalender
        input.addEventListener("focus", () => fp.open());
    }
});
