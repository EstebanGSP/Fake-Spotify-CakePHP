<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UsersAlbum $usersAlbum
 * @var string[]|\Cake\Collection\CollectionInterface $users
 * @var string[]|\Cake\Collection\CollectionInterface $albums
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $usersAlbum->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $usersAlbum->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Users Albums'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usersAlbums form content">
            <?= $this->Form->create($usersAlbum) ?>
            <fieldset>
                <legend><?= __('Edit Users Album') ?></legend>
                <?php
                    echo $this->Form->control('user_id', ['options' => $users]);
                    echo $this->Form->control('album_id', ['options' => $albums]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
