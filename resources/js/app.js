import 'bootstrap';
import Swal from 'sweetalert2';
import $ from 'jquery';
import DataTable from 'datatables.net-bs5';
import Chart from 'chart.js/auto';

window.Swal = Swal;
window.$ = window.jQuery = $;
window.DataTable = DataTable;
window.Chart = Chart;

// Dialog konfirmasi SweetAlert2 otomatis untuk form dengan class .form-confirm
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form.classList.contains('form-confirm') || form.dataset.confirmed === 'true') return;

    e.preventDefault();
    Swal.fire({
        title: form.dataset.title || 'Yakin?',
        text: form.dataset.text || 'Tindakan ini tidak bisa diurungkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: form.dataset.confirmText || 'Ya, Lanjutkan',
        cancelButtonText: 'Kembali',
        confirmButtonColor: '#A8322A',
        focusCancel: true,
    }).then((result) => {
        if (result.isConfirmed) {
            form.dataset.confirmed = 'true';
            form.submit();
        }
    });
});
