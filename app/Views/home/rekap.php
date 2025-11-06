<div class="col-lg-3">
    <div class="card h-100">
        <div class="card-body">
            <h6 class="card-title">Rekap Absensi Hari Ini</h6>

            <div class="d-flex mb-3">
                <select class="form-select form-select-sm me-2" id="filter-bulan">
                    <?php 
                        $bulanList = [
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ];
                        $bulanSekarang = (int)date('m');
                        foreach ($bulanList as $num => $nama) {
                            $selected = ($num === $bulanSekarang) ? 'selected' : '';
                            echo "<option value='$num' $selected>$nama</option>";
                        }
                    ?>
                </select>

                <select class="form-select form-select-sm" id="filter-tahun">
                    <?php 
                        $tahunSekarang = date('Y');
                        for ($t = $tahunSekarang - 1; $t <= $tahunSekarang + 1; $t++) {
                            $selected = ($t == $tahunSekarang) ? 'selected' : '';
                            echo "<option value='$t' $selected>$t</option>";
                        }
                    ?>
                </select>
            </div>

            <div id="rekap-list" style="max-height:360px; overflow:auto;">
                <!-- Default: show calendar and instruction. Personal rekap appears only after QR scan -->
                <div id="calendar-container" class="text-center py-3"></div>
                <p id="rekap-instruction" class="text-center text-muted small mt-2">Scan QR untuk melihat rekap bulanan pegawai.</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Foto -->
<div class="modal fade" id="modalFotoPreview" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Bukti Foto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img id="modalPhotoImage" src="" alt="Foto Bukti" class="img-fluid" style="max-height:60vh; object-fit:contain;" />
      </div>
    </div>
  </div>
</div>

<script>
    // Escape HTML to prevent XSS
    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/[&"'<>]/g, s => ({
            '&':'&amp;', '"':'&quot;', "'":'&#39;', '<':'&lt;', '>':'&gt;'
        }[s]));
    }

    // Render Rekap List atau Kalender
    function renderRekap(items = []) {
        const container = document.getElementById('rekap-list');
        if (!container) return;

        // If no items, show calendar (default behavior)
        if (!items || items.length === 0) {
            container.innerHTML = '<div id="calendar-container" class="text-center py-3"></div>' +
                                  '<p id="rekap-instruction" class="text-center text-muted small mt-2">Scan QR untuk melihat rekap bulanan pegawai.</p>';
            renderCalendar();
            return;
        }

        const marks = new Set();
        let html = '';

        items.forEach(a => {
            if (a.tanggal) {
                const d = new Date(a.tanggal);
                if (!isNaN(d)) marks.add(d.getDate());
            } else {
                marks.add(new Date().getDate());
            }

            const cls = a.status === 'Masuk' ? 'bg-success bg-opacity-10' :
                        a.status === 'Pulang' ? 'bg-warning bg-opacity-10' : 'bg-light';
            const textCls = a.status === 'Masuk' ? 'text-success' : 'text-warning';

            html += `
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom ${cls}">
                    <div>
                        <div class="fw-semibold">${escapeHtml(a.nama)}</div>
                        <div class="small text-muted">
                            <span class="fw-bold ${textCls}">${escapeHtml(a.status)}</span> | ${escapeHtml(a.waktu || '')}
                        </div>
                    </div>
                    <div class="small text-primary">
                        ${a.foto ? `<a href="#" class="btn-view-photo small" data-photo="${escapeHtml(a.foto)}">Lihat</a>` : 'Detail'}
                    </div>
                </div>
            `;
        });

        container.innerHTML = html + '<div id="calendar-container" class="mt-3 text-center"></div>';
        renderCalendar([...marks]);
    }

    // Render Kalender Kecil
    function renderCalendar(marks = []) {
        const container = document.getElementById('calendar-container');
        if (!container) return;

        const today = new Date();
        const year = today.getFullYear();
        const month = today.getMonth();
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const startWeekDay = firstDay.getDay();
        const daysInMonth = lastDay.getDate();
        const weekDays = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

        let html = `
            <div class="small mb-2 fw-semibold">
                ${firstDay.toLocaleString('id-ID', {month: 'long'})} ${year}
            </div>
            <table class="table table-sm table-borderless mb-0">
                <thead><tr>${weekDays.map(w => `<th class="text-center small text-muted">${w}</th>`).join('')}</tr></thead>
                <tbody><tr>
        `;

        // Kosong sebelum tanggal 1
        html += '<td></td>'.repeat(startWeekDay);

        for (let d = 1; d <= daysInMonth; d++) {
            const dayIndex = (startWeekDay + d - 1);
            const isToday = (d === today.getDate());
            const isMarked = marks.includes(d);

            let badge;
            if (isToday) badge = `<span class="badge bg-primary rounded-pill">${d}</span>`;
            else if (isMarked) badge = `<span class="badge bg-success bg-opacity-50">${d}</span>`;
            else badge = `<span class="text-muted">${d}</span>`;

            html += `<td class="p-0 text-center align-middle">${badge}</td>`;

            if ((dayIndex + 1) % 7 === 0 && d !== daysInMonth) html += '</tr><tr>';
        }

        // Kosong sisa akhir minggu
        const lastWeekFill = (7 - ((startWeekDay + daysInMonth) % 7)) % 7;
        html += '<td></td>'.repeat(lastWeekFill);

        html += '</tr></tbody></table>';
        container.innerHTML = html;
    }

    // Memuat data rekap via AJAX
    async function loadRekap() {
        // If a personal QR is scanned, load that person's monthly rekap
        if (window.currentPersonalQr) {
            const bulan = document.getElementById('filter-bulan').value;
            const tahun = document.getElementById('filter-tahun').value;
            await loadPersonalRekap(window.currentPersonalQr, bulan, tahun);
            // hide instruction when personal rekap shown
            const instr = document.getElementById('rekap-instruction'); if (instr) instr.style.display = 'none';
            return;
        }

        // No QR scanned: show calendar only
        document.getElementById('rekap-list').innerHTML = '<div id="calendar-container" class="text-center py-3"></div>' +
                                                            '<p id="rekap-instruction" class="text-center text-muted small mt-2">Scan QR untuk melihat rekap bulanan pegawai.</p>';
        renderCalendar();
    }

    // Open photo preview modal
    function openPhotoModal(photoPath) {
        if (!photoPath) return;
        const img = document.getElementById('modalPhotoImage');
        img.src = photoPath.startsWith('http') ? photoPath : (BASE_URL + photoPath.replace(/^\//, ''));
        const modalEl = document.getElementById('modalFotoPreview');
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }

    // Delegate clicks for .btn-view-photo
    document.addEventListener('click', function(e) {
        const t = e.target.closest('.btn-view-photo');
        if (!t) return;
        e.preventDefault();
        const p = t.getAttribute('data-photo');
        openPhotoModal(p);
    });

    // Event listeners
    document.addEventListener('DOMContentLoaded', loadRekap);

    function handleFilterChange() {
        const bulan = document.getElementById('filter-bulan').value;
        const tahun = document.getElementById('filter-tahun').value;
        if (window.currentPersonalQr && typeof window.loadPersonalRekap === 'function') {
            // ensure numbers
            const m = parseInt(bulan, 10) || (new Date()).getMonth() + 1;
            const y = parseInt(tahun, 10) || (new Date()).getFullYear();
            window.loadPersonalRekap(window.currentPersonalQr, m, y);
        } else {
            loadRekap();
        }
    }

    document.getElementById('filter-bulan').addEventListener('change', handleFilterChange);
    document.getElementById('filter-tahun').addEventListener('change', handleFilterChange);
</script>
