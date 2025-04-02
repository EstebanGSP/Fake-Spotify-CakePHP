<?php
/**
 * @var \App\View\AppView $this
 */
$cakeDescription = 'CakePHP: the rapid development php framework';
$identity = $this->request->getAttribute('identity');
$user = $identity?->getOriginalData();
$roles = is_array($user->roles ?? null) ? $user->roles : [$user->roles ?? ''];
?>
<!DOCTYPE html>
<html>
<head>
<style>
    .favorite-btn {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 1.2em;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .favorite-btn:hover {
        transform: scale(1.2);
        color: red;
    }

    .favorite-btn.liked {
        color: red;
    }

    .favorite-btn.unliked {
        color: #888;
    }
</style>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <nav class="top-nav">
        <div class="top-nav-title">
            <a href="<?= $this->Url->build('/') ?>"><span>Cake</span>PHP</a>
        </div>
        <div class="top-nav-links">
            <?= $this->Html->link('Artistes', ['controller' => 'Artists', 'action' => 'index']) ?>
            <?= $this->Html->link('Albums', ['controller' => 'Albums', 'action' => 'index']) ?>
            <?= $this->Html->link('Dashboard', ['controller' => 'Users', 'action' => 'dashboard']) ?>

            <?php if (in_array('admin', $roles)) : ?>
                <?= $this->Html->link('Demandes', ['controller' => 'Asks', 'action' => 'index']) ?>
            <?php endif; ?>

            <span style="float:right;">
                <?php if ($this->request->getAttribute('identity')): ?>
                    <strong>Bonjour <?= h($this->request->getAttribute('identity')->pseudo) ?></strong> |
                    <?= $this->Html->link('Déconnexion', ['controller' => 'Users', 'action' => 'logout']) ?>
                <?php else: ?>
                    <?= $this->Html->link('Connexion', ['controller' => 'Users', 'action' => 'login']) ?>
                    <?= $this->Html->link('Inscription', ['controller' => 'Users', 'action' => 'register']) ?>
                <?php endif; ?>
            </span>
        </div>
    </nav>
    <main class="main">
        <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>
