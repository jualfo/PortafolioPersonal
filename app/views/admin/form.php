<p class="back"><a href="<?= admin_url($mod['key']) ?>">← Volver a <?= e(mb_strtolower($mod['label'])) ?></a></p>
<?php if ($errors): ?><div class="alert error" role="alert"><?php foreach ($errors as $er): ?><p><?= e($er) ?></p><?php endforeach; ?></div><?php endif; ?>
<form class="panel form" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <?php foreach ($mod['fields'] as $f):
      [$name, $label, $type] = $f; $req = $f[3] ?? false; $help = $f[4] ?? ''; $v = $item[$name] ?? ''; $fid = 'f_' . $name; ?>
    <div class="field field-<?= e($type) ?>">
      <?php if ($type === 'checkbox'): ?>
        <label class="check"><input type="checkbox" id="<?= $fid ?>" name="<?= e($name) ?>" value="1"<?= $v ? ' checked' : '' ?>> <?= e($label) ?></label>
      <?php else: ?>
        <label for="<?= $fid ?>"><?= e($label) ?><?= $req ? ' <span class="req">*</span>' : '' ?></label>
        <?php if ($type === 'textarea' || $type === 'rich'): ?>
          <textarea id="<?= $fid ?>" name="<?= e($name) ?>" rows="<?= $type === 'rich' ? 14 : 5 ?>"<?= $req ? ' required' : '' ?>><?= e($v) ?></textarea>
          <?php if ($type === 'rich'): ?><p class="help">Separa los párrafos con una línea en blanco. <code>## Título</code> para subtítulos, <code>- texto</code> para listas y <code>**texto**</code> para negrita.</p><?php endif; ?>
        <?php elseif ($type === 'select'): ?>
          <select id="<?= $fid ?>" name="<?= e($name) ?>"><?php foreach (($f[5])() as $k => $lbl): ?><option value="<?= e($k) ?>"<?= (string)$k === (string)$v ? ' selected' : '' ?>><?= e($lbl) ?></option><?php endforeach; ?></select>
        <?php elseif ($type === 'image'): ?>
          <div class="img-field">
            <img id="pv_<?= e($name) ?>" class="preview" alt="Vista previa de la imagen" src="<?= $v ? e(upload_url($v)) : '' ?>"<?= $v ? '' : ' hidden' ?>>
            <div>
              <input type="file" id="<?= $fid ?>" name="<?= e($name) ?>" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml" data-preview="pv_<?= e($name) ?>">
              <?php if ($v): ?><label class="check small"><input type="checkbox" name="<?= e($name) ?>_remove" value="1"> Quitar imagen actual</label><?php endif; ?>
            </div>
          </div>
        <?php else: ?>
          <input id="<?= $fid ?>" name="<?= e($name) ?>" value="<?= e($v) ?>" type="<?= ['number' => 'number', 'date' => 'date'][$type] ?? 'text' ?>"<?= $type === 'url' ? ' inputmode="url" placeholder="https://"' : '' ?><?= $req ? ' required' : '' ?><?= $name === 'rating' ? ' min="1" max="5"' : '' ?>>
        <?php endif; ?>
      <?php endif; ?>
      <?php if ($help): ?><p class="help"><?= e($help) ?></p><?php endif; ?>
    </div>
  <?php endforeach; ?>
  <div class="form-actions">
    <button class="btn" type="submit">Guardar</button>
    <a class="btn ghost" href="<?= admin_url($mod['key']) ?>">Cancelar</a>
    <?php if ($id && !empty($mod['public']) && !empty($item['slug'])): ?><a class="link" href="<?= url($mod['public'] . '/' . $item['slug']) ?>" target="_blank" rel="noopener">Ver en la web ↗</a><?php endif; ?>
  </div>
</form>
