<h1>Créer un compte</h1>

<?= $this->Form->create($user) ?>
<?= $this->Form->control('email') ?>
<?= $this->Form->control('password') ?>
<?= $this->Form->control('pseudo') ?>
<?= $this->Form->button('S\'inscrire') ?>
<?= $this->Form->end() ?>
