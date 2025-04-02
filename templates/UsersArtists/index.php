<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\UsersArtist> $usersArtists
 */
?>
<div class="usersArtists index content">
    <?= $this->Html->link(__('New Users Artist'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Users Artists') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('user_id') ?></th>
                    <th><?= $this->Paginator->sort('artist_id') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usersArtists as $usersArtist): ?>
                <tr>
                    <td><?= $this->Number->format($usersArtist->id) ?></td>
                    <td><?= $usersArtist->hasValue('user') ? $this->Html->link($usersArtist->user->email, ['controller' => 'Users', 'action' => 'view', $usersArtist->user->id]) : '' ?></td>
                    <td><?= $usersArtist->hasValue('artist') ? $this->Html->link($usersArtist->artist->name, ['controller' => 'Artists', 'action' => 'view', $usersArtist->artist->id]) : '' ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $usersArtist->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $usersArtist->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $usersArtist->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $usersArtist->id),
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