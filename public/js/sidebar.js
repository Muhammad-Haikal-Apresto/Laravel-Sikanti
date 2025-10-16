function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const textItems = document.querySelectorAll(".sidebar-text");
    const chevronIcons = document.querySelectorAll(".chevron-icon");

    // Toggle ukuran sidebar
    sidebar.classList.toggle("w-64");
    sidebar.classList.toggle("w-16");

    // Toggle visibilitas teks menu
    textItems.forEach((item) => {
        if (sidebar.classList.contains("w-16")) {
            // Sembunyikan teks saat sidebar diperkecil
            item.classList.add("hidden");
        } else {
            // Tampilkan teks saat sidebar diperbesar
            item.classList.remove("hidden");
        }
    });

    // Menyembunyikan dropdown jika sidebar diperkecil
    if (sidebar.classList.contains("w-16")) {
        const dropdowns = document.querySelectorAll(".dropdown-menu");
        dropdowns.forEach((dropdown) => dropdown.classList.add("hidden"));
    }

    // Menyembunyikan dan menampilkan ikon chevron saat sidebar berubah ukuran
    chevronIcons.forEach((icon) => {
        if (sidebar.classList.contains("w-16")) {
            icon.classList.add("hidden");
        } else {
            icon.classList.remove("hidden");
        }
    });
}

// Fungsi untuk mengatur status dropdown dan chevron
function toggleDropdown(id) {
    const dropdown = document.getElementById(id);
    const icon = document.getElementById("icon-" + id);
    const sidebar = document.getElementById("sidebar");

    // Jika sidebar kecil, perbesar dulu
    if (sidebar.classList.contains("w-16")) {
        sidebar.classList.remove("w-16");
        sidebar.classList.add("w-64");

        // Tampilkan teks menu
        const textItems = document.querySelectorAll(".sidebar-text");
        textItems.forEach((item) => item.classList.remove("hidden"));

        // Tampilkan ikon chevron
        const chevronIcons = document.querySelectorAll(".chevron-icon");
        chevronIcons.forEach((icon) => icon.classList.remove("hidden"));
    }

    // Toggle dropdown dan ikon panah
    dropdown.classList.toggle("hidden");
    icon.classList.toggle("rotate-180");
}

// Menambahkan event listener untuk memastikan status chevron saat halaman pertama dimuat
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const chevronIcons = document.querySelectorAll(".chevron-icon");

    // Pastikan chevron icon hanya terlihat saat sidebar diperbesar
    if (sidebar.classList.contains("w-64")) {
        chevronIcons.forEach((icon) => icon.classList.remove("hidden"));
    } else {
        chevronIcons.forEach((icon) => icon.classList.add("hidden"));
    }
});

function toggleUserDropdown() {
    const dropdown = document.getElementById("userDropdown");

    // Toggle visibilitas dropdown
    dropdown.classList.toggle("hidden");

    // Menambahkan z-index tinggi agar dropdown muncul di atas elemen lain
    dropdown.classList.toggle("z-50");
}

// Klik di luar dropdown untuk menutupnya
document.addEventListener("click", function (event) {
    const dropdown = document.getElementById("userDropdown");
    const button = document.querySelector(
        'button[onclick="toggleUserDropdown()"]'
    );

    if (!button.contains(event.target) && !dropdown.contains(event.target)) {
        dropdown.classList.add("hidden"); // Sembunyikan dropdown jika klik di luar
    }
});
