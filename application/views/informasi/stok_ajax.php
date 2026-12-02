<div class="row">
    <div class="col">
        <h5>Premium : <?= $stokpremium ?> Ekor</h5>
    </div>
    <div class="col">
        <h5> Medium : <?= $stokmedium ?> Ekor</h5>
    </div>
</div>

<div class="row">
    <div class="col">
       <h5> Ekonomis : <?= $stokekonomis ?> Ekor </h5> 
    </div>
    <div class="col">
        <h5>Sapi Bali : <?= $stokbalis ?> Ekor</h5>
    </div>
</div>

<!-- Sapi Jenis -->
<div class="row mt-1">
    <div class="col">
       <h3>Sapi Jenis</h3> 
    </div>
</div>

<?php foreach ($sapi_jenis as $chunk): ?>
<div class="row mt-1">
    <?php foreach ($chunk as $jenis): ?>
        <div class="col-3">
            <?= $jenis['bobot'] ?>Kg : <?= $jenis['jumlah'] ?> Ekor
        </div>
    <?php endforeach; ?>
</div>
<?php endforeach; ?>

<!-- Sapi Bali -->
<div class="row mt-3">
    <div class="col">
       <h3>Sapi Bali</h3> 
    </div>
</div>

<?php foreach ($sapi_bali as $chunk): ?>
<div class="row mt-1">
    <?php foreach ($chunk as $bali): ?>
        <div class="col-3">
            <?= $bali['bobot'] ?>Kg : <?= $bali['jumlah'] ?> Ekor
        </div>
    <?php endforeach; ?>
</div>
<?php endforeach; ?>
