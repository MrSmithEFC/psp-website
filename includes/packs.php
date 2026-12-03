<div class="packs">
  <?php foreach ($config['token_packs'] as $i => $p): $last = $i === count($config['token_packs']) - 1; ?>
    <div class="pack<?= $last ? ' best' : '' ?>">
      <p class="label"><?= $p['tokens'] ?> token<?= $p['tokens'] > 1 ? 's' : '' ?></p>
      <p class="price"><?= e($p['price']) ?></p>
      <?php if ($p['each']): ?><p class="each"><?= e($p['each']) ?></p><?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
