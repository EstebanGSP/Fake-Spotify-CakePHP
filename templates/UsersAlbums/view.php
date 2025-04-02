<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UsersAlbum $usersAlbum
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Users Album'), ['action' => 'edit', $usersAlbum->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Users Album'), ['action' => 'delete', $usersAlbum->id], ['confirm' => __('Are you sure you want to delete # {0}?', $usersAlbum->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Users Albums'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Users Album'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usersAlbums view content">
            <h3><?= h($usersAlbum->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $usersAlbum->hasValue('user') ? $this->Html->link($usersAlbum->user->email, ['controller' => 'Users', 'action' => 'view', $usersAlbum->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Album') ?></th>
                    <td><?= $usersAlbum->hasValue('album') ? $this->Html->link($usersAlbum->album->name, ['controller' => 'Albums', 'action' => 'view', $usersAlbum->album->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($usersAlbum->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>