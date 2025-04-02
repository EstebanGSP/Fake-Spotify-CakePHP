<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Artist> $artists
 */
?>
<div class="artists index content">
    <?php
    $identity = $this->request->getAttribute('identity');
    $user = $identity?->getOriginalData();
    $roles = is_array($user->roles ?? null) ? $user->roles : [$user->roles ?? ''];

    if (in_array('admin', $roles)) {
        echo $this->Html->link(__('New Artist'), ['action' => 'add'], ['class' => 'button float-right']);
    } else {
        echo $this->Html->link(__('Demander un ajout d’artiste'), ['controller' => 'Asks', 'action' => 'add'], ['class' => 'button float-right']);
    }
    ?>
    <h3><?= __('Artists') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('picture') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $favoritesTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Favorites');
                foreach ($artists as $artist):
                    $isFavorite = $favoritesTable->exists([
                        'user_id' => $user->id,
                        'target_type' => 'artists',
                        'target_id' => $artist->id
                    ]);
                ?>
                <tr>
                    <td><?= $this->Number->format($artist->id) ?></td>
                    <td><?= h($artist->name) ?></td>
                    <td><?= h($artist->picture) ?></td>
                    <td><?= h($artist->created) ?></td>
                    <td><?= h($artist->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $artist->id]) ?>

                        <?php if (!in_array('admin', $roles)): ?>
                            <?= $this->Form->postLink(
                                $isFavorite ? '❤️' : '💔',
                                ['controller' => 'Favorites', 'action' => 'toggle', 'artists', $artist->id],
                                [
                                    'class' => 'favorite-btn ' . ($isFavorite ? 'liked' : 'unliked'),
                                    'escape' => false,
                                    'title' => $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris'
                                ]
                            ) ?>
                        <?php endif; ?>

                        <?php if (in_array('admin', $roles)): ?>
                            | <?= $this->Html->link(__('Edit'), ['action' => 'edit', $artist->id]) ?>
                            | <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $artist->id], [
                                'confirm' => __('Are you sure you want to delete # {0}?', $artist->id),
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
