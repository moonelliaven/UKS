
window.tambahObat = function () {
    const container = document.getElementById('detail-obat');
    const template = document.getElementById('template-obat');
    const tombolTambah = container.querySelector('.btn-tambah-obat');

    const item = template.content.cloneNode(true);

    container.insertBefore(item, tombolTambah);
};

window.ubahJumlah = function (button, perubahan) {
    const input = button.parentElement.querySelector('input');
    const jumlah = parseInt(input.value) || 1;

    input.value = Math.max(1, jumlah + perubahan);
};

window.hapusObat = function (button) {
    button.closest('.obat-item').remove();
};
