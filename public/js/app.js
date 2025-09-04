document.addEventListener("DOMContentLoaded", function () {
    const link = document.querySelector("a");

    link.addEventListener("mouseover", function () {
        link.textContent = "Balik ke Halaman Utama";
    });

    link.addEventListener("mouseout", function () {
        link.textContent = "Kembali ke Beranda";
    });
});
