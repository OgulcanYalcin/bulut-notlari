// Bu dosya hem Laravel (GCP) hem Workers sürümünde aynen kullanılır.
// Sayfa, verileri /api uç noktalarından çeker; arka planda kim cevap verirse versin arayüz aynıdır.
async function rastgeleIpucu() {
  const kutu = document.getElementById('ipucu');
  if (!kutu) return;
  kutu.innerHTML = 'Yükleniyor...';
  try {
    const r = await fetch('/api/ipuclari/rastgele');
    const i = await r.json();
    kutu.innerHTML = `<small>${i.konu}</small><h3 style="margin:4px 0">${i.baslik}</h3><div>${i.metin}</div>`;
  } catch (e) {
    kutu.textContent = 'İpucu alınamadı.';
  }
}

async function ipucuListesi() {
  const alan = document.getElementById('liste');
  if (!alan) return;
  const r = await fetch('/api/ipuclari');
  const { veri } = await r.json();
  alan.innerHTML = veri.map(i =>
    `<div class="kart"><span class="etiket">${i.konu}</span><h3>${i.baslik}</h3><p>${i.metin}</p></div>`
  ).join('');
}

document.addEventListener('DOMContentLoaded', () => {
  rastgeleIpucu();
  ipucuListesi();
  const b = document.getElementById('yeni-ipucu');
  if (b) b.addEventListener('click', rastgeleIpucu);
});
