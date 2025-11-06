document.addEventListener('DOMContentLoaded', () => {
    // Tombol toggle harus memiliki ID ini di Navbar atau Header Anda
    const sidebarToggle = document.getElementById('sidebarToggle'); 
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');

    if (sidebarToggle && sidebar && mainContent) {
        sidebarToggle.addEventListener('click', () => {
            // Menambahkan atau menghapus kelas 'collapsed' pada sidebar
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('sidebar-collapsed');

            // Opsional: Simpan status di Local Storage
            if (sidebar.classList.contains('collapsed')) {
                localStorage.setItem('sidebarStatus', 'collapsed');
            } else {
                localStorage.removeItem('sidebarStatus');
            }
        });

        // Memuat status sidebar dari local storage saat halaman dimuat
        if (localStorage.getItem('sidebarStatus') === 'collapsed') {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('sidebar-collapsed');
        }
    }
});