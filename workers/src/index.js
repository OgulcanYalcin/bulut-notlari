// Cloudflare Workers sürümü
// Laravel'deki app/Http/Controllers/Api/IpucuController.php dosyasının JavaScript karşılığı.
// HTML, CSS ve JS dosyaları "public" klasöründen statik olarak sunulur;
// /api/* istekleri ise bu Worker kodu tarafından cevaplanır.
import ipuclari from './ipuclari.json';

function json(veri, durum = 200) {
  return new Response(JSON.stringify(veri), {
    status: durum,
    headers: { 'content-type': 'application/json; charset=utf-8' },
  });
}

export default {
  async fetch(request, env) {
    const url = new URL(request.url);
    const yol = url.pathname.replace(/\/+$/, '');

    // GET /api/ipuclari  (isteğe bağlı ?konu=AWS)
    if (yol === '/api/ipuclari') {
      const konu = url.searchParams.get('konu');
      const liste = konu
        ? ipuclari.filter((i) => i.konu.toLocaleLowerCase('tr') === konu.toLocaleLowerCase('tr'))
        : ipuclari;
      return json({ adet: liste.length, veri: liste });
    }

    // GET /api/ipuclari/rastgele
    if (yol === '/api/ipuclari/rastgele') {
      return json(ipuclari[Math.floor(Math.random() * ipuclari.length)]);
    }

    // GET /api/ipuclari/{id}
    const eslesme = yol.match(/^\/api\/ipuclari\/(\d+)$/);
    if (eslesme) {
      const ipucu = ipuclari.find((i) => i.id === Number(eslesme[1]));
      return ipucu ? json(ipucu) : json({ hata: 'İpucu bulunamadı' }, 404);
    }

    // GET /api/durum
    if (yol === '/api/durum') {
      return json({
        durum: 'çalışıyor',
        platform: 'Cloudflare Workers',
        calisma_ortami: 'JavaScript (V8 isolate)',
        konum: request.cf?.colo ?? 'bilinmiyor',
        zaman: new Date().toISOString(),
      });
    }

    if (yol.startsWith('/api')) {
      return json({ hata: 'Uç nokta bulunamadı' }, 404);
    }

    // Diğer tüm istekler: statik dosyalar (index.html, hakkinda.html, css, js)
    return env.ASSETS.fetch(request);
  },
};
