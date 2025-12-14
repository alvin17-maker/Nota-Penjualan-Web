function konfirmasi() {
    return confirm("Yakin ingin menghapus data?");
}

document.addEventListener("DOMContentLoaded", function () {
    const kode = document.getElementById("kode");
    const nama = document.getElementById("nama_barang");
    const harga = document.getElementById("harga");
    const banyak = document.getElementById("banyak");
    const jumlah = document.getElementById("jumlah");
    const total = document.getElementById("total");

    // Ambil data produk dari kode
    kode.addEventListener("blur", function () {
        fetch("get_produk.php?kode=" + kode.value)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    nama.value = data.nama_produk;
                    harga.value = data.harga;
                    hitung(); // langsung hitung kalau banyak sudah diisi
                } else {
                    nama.value = "";
                    harga.value = "";
                    jumlah.value = "";
                    total.value = "";
                    alert("Produk tidak ditemukan!");
                }
            });
    });

    // Hitung otomatis jumlah & total
    function hitung() {
        const qty = parseInt(banyak.value) || 0;
        const price = parseInt(harga.value) || 0;
        const subtotal = qty * price;
        jumlah.value = subtotal;
        total.value = subtotal;
    }

    banyak.addEventListener("input", hitung);
});