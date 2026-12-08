<?php
// components/receipt-paper.php — one receipt, seven paper looks (assets/css/receipts.css).
// Set $rc before including:
//   style  classic|parlor|smiley|notebook|thermal|taped|scoop (pro_helper vx_receipt_styles)
//   brand  ['name','logo','address','phone'] or null for Vendl's own receipt
//   items  [['qty','name','note'?,'price']]   lines [[label, value]]   total float
//   meta   [[label, value]]   status label   seal   ref   id (optional element id)
$rcE = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$rcN = fn($v) => '₦' . number_format((float)$v, fmod((float)$v, 1) ? 2 : 0);
$rcStyle = preg_replace('/[^a-z]/', '', (string)($rc['style'] ?? 'classic')) ?: 'classic';
$rcBrand = $rc['brand'] ?? null;
$rcName = $rcBrand['name'] ?? 'Vendl';
$rcLogo = $rcBrand ? (!empty($rcBrand['logo']) ? (function_exists('vx_media_url') ? vx_media_url($rcBrand['logo']) : $rcBrand['logo']) : '') : asset('assets/img/vendl-logo-dark.png');
$rcWhere = $rcBrand ? trim(($rcBrand['address'] ?? '') . (!empty($rcBrand['phone']) ? ' · ' . $rcBrand['phone'] : ''), ' ·') : 'Akure, Nigeria · vendl.ng';
// Decorative barcode drawn from the reference (the reference itself is printed under it).
$rcBars = ''; $x = 0;
foreach (str_split(strtoupper((string)($rc['ref'] ?? 'VENDL'))) as $ch) {
    $n = ord($ch);
    for ($k = 0; $k < 4; $k++) { $w = 1 + (($n >> ($k * 2)) & 3); if ($k % 2 === 0) $rcBars .= '<rect x="' . $x . '" width="' . $w . '" height="40"/>'; $x += $w; }
    $x += 1;
}
$rcSmile = '<svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="21" fill="none" stroke="currentColor" stroke-width="2.6"/><circle cx="17" cy="19" r="2.6" fill="currentColor"/><circle cx="31" cy="19" r="2.6" fill="currentColor"/><path d="M13 27c3 7 19 7 22 0" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>';
?>
<article class="rcp rcp--<?= $rcE($rcStyle) ?>"<?= !empty($rc['id']) ? ' id="' . $rcE($rc['id']) . '"' : '' ?> aria-label="Receipt from <?= $rcE($rcName) ?>">
  <span class="rcp-pin" aria-hidden="true"><svg viewBox="0 0 120 40"><path d="M8 26 C 2 20, 6 10, 16 12 L 112 30" fill="none" stroke="#9aa3ad" stroke-width="3" stroke-linecap="round"/><path d="M16 18 L 106 34" fill="none" stroke="#c6ccd3" stroke-width="3" stroke-linecap="round"/><rect x="96" y="24" width="20" height="12" rx="3" transform="rotate(10 106 30)" fill="#8b939c"/></svg></span>
  <span class="rcp-tape" aria-hidden="true"></span>

  <header class="rcp-head">
    <?php if ($rcLogo): ?><img class="rcp-logo" src="<?= $rcE($rcLogo) ?>" alt="<?= $rcE($rcName) ?>"><?php else: ?><span class="rcp-brandword"><?= $rcE($rcName) ?></span><?php endif; ?>
    <span class="rcp-smile" aria-hidden="true"><?= $rcSmile ?></span>
    <h2 class="rcp-title">Receipt<span class="rcp-heart" aria-hidden="true"><svg viewBox="0 0 24 22"><path d="M12 21C5 15.5 1 12 1 7.2 1 3.8 3.6 1.3 6.8 1.3c2.1 0 4 1.1 5.2 2.9 1.2-1.8 3.1-2.9 5.2-2.9 3.2 0 5.8 2.5 5.8 5.9C23 12 19 15.5 12 21z" fill="currentColor"/></svg></span></h2>
    <p class="rcp-sub"><?= $rcBrand && $rcLogo ? '<b>' . $rcE($rcName) . '</b> · ' : '' ?><?= $rcE($rcWhere) ?></p>
    <?php if (!empty($rc['status'])): ?><span class="rcp-status"><?= $rcE($rc['status']) ?></span><?php endif; ?>
  </header>

  <div class="rcp-cols" aria-hidden="true"><span>Qty</span><span>Item</span><span>Price</span></div>
  <ol class="rcp-items">
    <?php foreach (($rc['items'] ?? []) as $i => $it): ?>
      <li><span class="q"><?= (int)($it['qty'] ?? 1) ?><i>x</i></span><span class="n"><em><?= sprintf('%02d', $i + 1) ?></em><b><?= $rcE($it['name']) ?></b><?php if (!empty($it['note'])): ?><small><?= $rcE($it['note']) ?></small><?php endif; ?></span><span class="p"><?= $rcN($it['price']) ?></span></li>
    <?php endforeach; ?>
  </ol>

  <dl class="rcp-sum">
    <?php foreach (($rc['lines'] ?? []) as [$k, $v]): ?><div><dt><?= $rcE($k) ?></dt><dd><?= $rcE($v) ?></dd></div><?php endforeach; ?>
    <div class="tot"><dt>Total</dt><dd><?= $rcN($rc['total'] ?? 0) ?></dd></div>
  </dl>

  <div class="rcp-note"><span class="rcp-note-tape" aria-hidden="true"></span><b>Note:</b> <span>Thank you for buying from <?= $rcE($rcName) ?>!</span><span class="rcp-smile2" aria-hidden="true"><?= $rcSmile ?></span></div>

  <dl class="rcp-meta">
    <?php foreach (($rc['meta'] ?? []) as [$k, $v]): ?><div><dt><?= $rcE($k) ?></dt><dd><?= $rcE($v) ?></dd></div><?php endforeach; ?>
  </dl>

  <div class="rcp-bar" aria-hidden="true"><svg viewBox="0 0 <?= $x ?> 40" preserveAspectRatio="none"><?= $rcBars ?></svg><span><?= $rcE(strtoupper($rcName . ' - ' . ($rc['ref'] ?? ''))) ?></span></div>

  <footer class="rcp-foot">
    <?php if (!empty($rc['seal'])): ?><span class="rcp-seal">Verified · VNDL-<?= $rcE($rc['seal']) ?></span><?php endif; ?>
    <span class="rcp-thanks">Thank you!</span>
    <small><?= $rcBrand ? 'Paid safely through Vendl' : 'Official Vendl receipt' ?> · this receipt can’t be edited</small>
  </footer>
</article>
