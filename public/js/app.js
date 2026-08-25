/**
 * Ambil lokasi GPS saat ini via browser Geolocation API.
 * btn: element tombol; latId/lngId/accId: id input target; boxId: id elemen info.
 */
function spGetLocation(btn, latId, lngId, accId, boxId) {
    if (!navigator.geolocation) {
        alert('Browser Anda tidak mendukung Geolocation.');
        return;
    }
    const original = btn ? btn.innerHTML : '';
    if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengambil...'; }

    navigator.geolocation.getCurrentPosition(
        function (pos) {
            const lat = pos.coords.latitude.toFixed(7);
            const lng = pos.coords.longitude.toFixed(7);
            const acc = Math.round(pos.coords.accuracy);
            if (latId) document.getElementById(latId).value = lat;
            if (lngId) document.getElementById(lngId).value = lng;
            if (accId) document.getElementById(accId).value = acc;
            if (boxId) {
                document.getElementById(boxId).innerHTML =
                    '<i class="bi bi-geo-alt-fill text-success"></i> <strong>' + lat + ', ' + lng + '</strong> (akurasi ±' + acc + 'm)';
            }
            if (btn) { btn.disabled = false; btn.innerHTML = original; btn.classList.remove('btn-outline-primary'); btn.classList.add('btn-success'); }
        },
        function (err) {
            alert('Gagal mengambil lokasi: ' + err.message + '. Pastikan izin lokasi diaktifkan.');
            if (btn) { btn.disabled = false; btn.innerHTML = original; }
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
}

/* Sidebar toggle mobile */
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            if (backdrop) backdrop.classList.toggle('show');
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', function () {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        });
    }

    // Auto-hide alert
    document.querySelectorAll('.alert-dismissible').forEach(function (el) {
        setTimeout(function () {
            try { bootstrap.Alert.getOrCreateInstance(el).close(); } catch (e) {}
        }, 6000);
    });

    // Konfirmasi hapus
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.dataset.confirm || 'Yakin ingin melanjutkan?')) {
                e.preventDefault();
            }
        });
    });
});

/* Image preview on file input */
function spPreviewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0] && preview) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

/* Format tanggal Indonesia singkat */
function spFormatDate(iso) {
    const d = new Date(iso);
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
}
