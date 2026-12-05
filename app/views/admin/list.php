<div class="bar">
  <p class="hint"><?= count($items) ?> en total</p>
  <a class="btn" href="<?= admin_url($mod['key'] . '/nuevo') ?>">+ Nuevo <?= e($mod['singular']) ?></a>
</div>
<?php if (!$items): ?>
  <p class="empty">Aún no hay nada aquí. Crea el primero con el botón de arriba.</p>
<?php else: ?>
<div class="table-wrap">
<table>
  <thead><tr><?php foreach ($mod['list'] as $label): ?><th><?= e($label) ?></th><?php endforeach; ?><th class="actions-col">Acciones</th></tr></thead>
  <tbody>
  <?php foreach ($items as $it): ?>
    <tr>
      <?php foreach ($mod['list'] as $col => $label): $v = $it[$col] ?? ''; ?>
        <td data-label="<?= e($label) ?>">
          <?php if (in_array($col, ['image', 'photo', 'logo', 'isotype'], true)): ?>
            <?php if ($v): ?><img class="thumb<?= in_array($col, ['logo', 'isotype'], true) ? ' logo' : '' ?>" src="<?= e(upload_url($v)) ?>" alt="Miniatura"><?php else: ?><span class="thumb none"><?= icon('image', 18) ?></span><?php endif; ?>
          <?php elseif (in_array($col, ['active', 'in_carousel', 'in_badge'], true)): ?>
            <span class="tag <?= $v ? 'yes' : 'no' ?>"><?= $v ? 'Sí' : 'No' ?></span>
          <?php elseif ($col === 'published_at'): ?>
            <?= e(date('d/m/Y', strtotime((string)$v))) ?>
          <?php elseif ($col === 'title' || $col === 'name'): ?>
            <a class="strong" href="<?= admin_url($mod['key'] . '/' . $it['id'] . '/editar') ?>"><?= e($v) ?></a>
          <?php else: ?>
            <?= e(excerpt((string)$v, 70)) ?>
          <?php endif; ?>
        </td>
      <?php endforeach; ?>
      <td class="actions">
        <a href="<?= admin_url($mod['key'] . '/' . $it['id'] . '/editar') ?>">Editar</a>
        <?php if (!empty($mod['public']) && !empty($it['slug'])): ?><a href="<?= url($mod['public'] . '/' . $it['slug']) ?>" target="_blank" rel="noopener">Ver</a><?php endif; ?>
        <form method="post" action="<?= admin_url($mod['key'] . '/' . $it['id'] . '/eliminar') ?>" data-confirm="¿Eliminar “<?= e($it['title'] ?? $it['name'] ?? '') ?>”? No se puede deshacer."><?= csrf_field() ?><button type="submit" class="danger">Eliminar</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
