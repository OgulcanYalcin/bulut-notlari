<?php $__env->startSection('baslik', 'Hakkında'); ?>

<?php $__env->startSection('icerik'); ?>
<div class="icerik">
    <h1>Proje hakkında</h1>
    <p>Bu site, Laravel ile geliştirilmiş basit bir web projesidir. Amacı bootcamp boyunca öğrendiğim
       bulut kavramlarını tek bir yerde toplamak ve aynı uygulamayı iki farklı bulut ortamında yayınlamaktır.</p>

    <h2>Sayfalar ve uç noktalar</h2>
    <table>
        <tr><th>Adres</th><th>Açıklama</th></tr>
        <tr><td><code>/</code></td><td>Ana sayfa: rastgele ipucu ve tüm notlar</td></tr>
        <tr><td><code>/hakkinda</code></td><td>Bu sayfa</td></tr>
        <tr><td><code>/api/ipuclari</code></td><td>Tüm ipuçları (JSON). <code>?konu=AWS</code> ile filtrelenebilir</td></tr>
        <tr><td><code>/api/ipuclari/rastgele</code></td><td>Rastgele bir ipucu (JSON)</td></tr>
        <tr><td><code>/api/ipuclari/{id}</code></td><td>Tek bir ipucu (JSON)</td></tr>
        <tr><td><code>/api/durum</code></td><td>Uygulamanın hangi platformda çalıştığı (JSON)</td></tr>
    </table>

    <h2>Yayın ortamları</h2>
    <ul>
        <li><strong>Google Cloud Compute Engine:</strong> Ubuntu sanal sunucu üzerinde Nginx + PHP-FPM ile çalışan Laravel uygulaması.</li>
        <li><strong>Cloudflare Workers:</strong> Aynı arayüzün statik dosya olarak sunulduğu ve API'nin JavaScript ile yeniden yazıldığı sürüm.</li>
    </ul>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ogul_\Downloads\ödev3\resources\views/hakkinda.blade.php ENDPATH**/ ?>