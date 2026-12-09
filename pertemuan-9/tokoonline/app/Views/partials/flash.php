<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif ?>
<?php if ($errors = session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <strong>Data belum valid:</strong>
        <ul class="mb-0">
            <?php foreach ((array) $errors as $message): ?>
                <li><?= esc($message) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif ?>
