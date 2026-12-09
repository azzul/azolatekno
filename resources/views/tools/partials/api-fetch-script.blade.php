<script>
// Helper bersama untuk tools yang memanggil endpoint /tools/api/* (POST + CSRF).
// escapeHtml WAJIB dipakai setiap kali menaruh data dari server (yang berasal dari
// website pihak ketiga) ke dalam innerHTML, supaya tidak jadi celah XSS.
function azTool_escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str).replace(/[&<>"']/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
}

async function azTool_postJson(url, payload) {
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const res = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token,
        },
        body: JSON.stringify(payload),
    });
    if (res.status === 429) {
        throw new Error('Terlalu banyak percobaan. Tunggu sekitar satu menit lalu coba lagi.');
    }
    let data;
    try {
        data = await res.json();
    } catch (e) {
        throw new Error('Respons server tidak valid.');
    }
    if (!res.ok || data.ok === false) {
        throw new Error(data.error || 'Terjadi kesalahan, coba lagi.');
    }
    return data;
}
</script>
