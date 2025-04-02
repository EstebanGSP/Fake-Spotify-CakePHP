<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Album> $albums
 */
?>
<div class="albums index content">
    <?php
    $identity = $this->request->getAttribute('identity');
    $user = $identity?->getOriginalData();
    $roles = is_array($user->roles ?? null) ? $user->roles : [$user->roles ?? ''];

    if (in_array('admin', $roles)) {
        echo $this->Html->link(__('New Album'), ['action' => 'add'], ['class' => 'button float-right']);
    } else {
        echo $this->Html->link(__('Demander un ajout d’album'), ['controller' => 'Asks', 'action' => 'add'], ['class' => 'button float-right']);
    }
    ?>
    <h3><?= __('Albums') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('artist_id') ?></th>
                    <th><?= $this->Paginator->sort('picture') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $favoritesTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Favorites');
                foreach ($albums as $album):
                    $isFavorite = $favoritesTable->exists([
                        'user_id' => $user->id,
                        'target_type' => 'albums',
                        'target_id' => $album->id
                    ]);
                ?>
                <tr>
                    <td><?= $this->Number->format($album->id) ?></td>
                    <td><?= h($album->name) ?></td>
                    <td><?= $album->hasValue('artist') ? $this->Html->link($album->artist->name, ['controller' => 'Artists', 'action' => 'view', $album->artist->id]) : '' ?></td>
                    <td><?= h($album->picture) ?></td>
                    <td><?= h($album->created) ?></td>
                    <td><?= h($album->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $album->id]) ?>

                        <?php if (!in_array('admin', $roles)): ?>
                            <?= $this->Form->postLink(
                                $isFavorite ? '❤️' : '💔',
                                ['controller' => 'Favorites', 'action' => 'toggle', 'albums', $album->id],
                                [
                                    'class' => 'favorite-btn ' . ($isFavorite ? 'liked' : 'unliked'),
                                    'escape' => false,
                                    'title' => $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris'
                                ]
                            ) ?>
                        <?php endif; ?>

                        <?php if (in_array('admin', $roles)): ?>
                            | <?= $this->Html->link(__('Edit'), ['action' => 'edit', $album->id]) ?>
                            | <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $album->id], [
                                'confirm' => __('Are you sure you want to delete # {0}?', $album->id)
                            ]) ?>
                        <?php endif; ?>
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
