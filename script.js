function toggleCSS() {
    const cssLink = document.getElementById('main-css');
    const btn = document.getElementById('toggle-css-btn');

    if (!cssLink || !btn) {
        return;
    }

    if (cssLink.disabled) {
        cssLink.disabled = false;
        btn.innerText = 'Matikan CSS';
    } else {
        cssLink.disabled = true;
        btn.innerText = 'Nyalakan CSS';
    }
}

function formatRp(angka) {
    return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
}

function hitungKasir() {
    const select = document.getElementById('layanan_id');
    if (!select) {
        return;
    }

    const option = select.options[select.selectedIndex];
    const tarif = Number(option ? option.getAttribute('data-tarif') : 0) || 0;
    const satuan = option ? (option.getAttribute('data-satuan') || 'Hari') : 'Hari';
    const durasi = Math.max(1, Number(document.getElementById('durasi').value) || 1);
    const diskon = Math.max(0, Number(document.getElementById('diskon').value) || 0);
    const dibayar = Math.max(0, Number(document.getElementById('uang_dibayar').value) || 0);

    const subtotal = tarif * durasi;
    const total = Math.max(0, subtotal - diskon);
    const kembalian = Math.max(0, dibayar - total);

    document.getElementById('label-satuan').innerText = satuan;
    document.getElementById('tampil-tarif').innerText = formatRp(tarif);
    document.getElementById('tampil-subtotal').innerText = formatRp(subtotal);
    document.getElementById('tampil-total').innerText = formatRp(total);
    document.getElementById('tampil-kembalian').innerText = formatRp(kembalian);
}
