<?php if (isset($validation) && $validation->hasError($field)): ?>
    <div class="invalid-feedback d-block"><?= esc($validation->getError($field)) ?></div>
<?php endif ?>
