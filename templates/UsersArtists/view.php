<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UsersArtist $usersArtist
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Users Artist'), ['action' => 'edit', $usersArtist->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Users Artist'), ['action' => 'delete', $usersArtist->id], ['confirm' => __('Are you sure you want to delete # {0}?', $usersArtist->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Users Artists'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Users Artist'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usersArtists view content">
            <h3><?= h($usersArtist->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $usersArtist->hasValue('user') ? $this->Html->link($usersArtist->user->email, ['controller' => 'Users', 'action' => 'view', $usersArtist->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Artist') ?></th>
                    <td><?= $usersArtist->hasValue('artist') ? $this->Html->link($usersArtist->artist->name, ['controller' => 'Artists', 'action' => 'view', $usersArtist->artist->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($usersArtist->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>