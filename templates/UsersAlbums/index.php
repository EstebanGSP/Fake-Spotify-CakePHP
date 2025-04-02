<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\UsersAlbum> $usersAlbums
 */
?>
<div class="usersAlbums index content">
    <?= $this->Html->link(__('New Users Album'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Users Albums') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('user_id') ?></th>
                    <th><?= $this->Paginator->sort('album_id') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usersAlbums as $usersAlbum): ?>
                <tr>
                    <td><?= $this->Number->format($usersAlbum->id) ?></td>
                    <td><?= $usersAlbum->hasValue('user') ? $this->Html->link($usersAlbum->user->email, ['controller' => 'Users', 'action' => 'view', $usersAlbum->user->id]) : '' ?></td>
                    <td><?= $usersAlbum->hasValue('album') ? $this->Html->link($usersAlbum->album->name, ['controller' => 'Albums', 'action' => 'view', $usersAlbum->album->id]) : '' ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $usersAlbum->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $usersAlbum->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $usersAlbum->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $usersAlbum->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>