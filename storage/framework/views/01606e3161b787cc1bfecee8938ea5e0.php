<?php $__env->startSection('baslik', 'Ana Sayfa'); ?>

<?php $__env->startSection('icerik'); ?>
<section class="hero">
    <h1>Bulut Notları</h1>
    <p>Tech Istanbul bulut bootcamp'inde öğrendiklerimi kısa notlar hâlinde topladığım küçük bir proje.
       Notlar bir JSON API üzerinden geliyor; aşağıdaki butonla rastgele bir not çekebilirsin.</p>
    <div class="ipucu-kutu" id="ipucu"></div>
    <button class="btn" id="yeni-ipucu">Yeni ipucu getir</button>
</section>

<h2>Tüm notlar</h2>
<div class="grid" id="liste"></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ogul_\Downloads\ödev3\resources\views/home.blade.php ENDPATH**/ ?>