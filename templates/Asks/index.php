<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Ask> $asks
 */
?>

<div class="asks index content">
    <h3><?= __('Asks') ?></h3>
    <?= $this->Html->link(__('Nouvelle demande'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= __('Utilisateur') ?></th>
                    <th><?= __('Type') ?></th>
                    <th><?= __('Message') ?></th>
                    <th><?= __('Statut') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($asks as $ask): ?>
                <tr>
                    <td><?= $ask->id ?></td>
                    <td><?= h($ask->user->email ?? '—') ?></td>
                    <td><?= $ask->target_type === 'artists' ? 'Artiste' : 'Album' ?></td>
                    <td style="color: #333; max-width: 250px; word-break: break-word;">
                        <?= h($ask->message) ?>
                    </td>
                    <td>
                        <?php
                            $label = [
                                'pending' => 'En attente',
                                'validated' => 'Validé',
                                'rejected' => 'Rejeté',
                            ][$ask->status] ?? ucfirst($ask->status);

                            $color = match ($ask->status) {
                                'pending' => 'orange',
                                'validated' => 'green',
                                'rejected' => 'red',
                                default => 'gray',
                            };
                        ?>
                        <strong style="color:<?= $color ?>"><?= h($label) ?></strong>
                    </td>
                    <td><?= h($ask->created) ?></td>
                    <td><?= h($ask->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link('Voir', ['action' => 'view', $ask->id]) ?>
                        <?php
                            $identity = $this->request->getAttribute('identity');
                            $roles = $identity ? (array)$identity->roles : [];

                            if (in_array('admin', $roles)) {
                                echo ' | ' . $this->Html->link('Modifier', ['action' => 'edit', $ask->id]);
                                echo ' | ' . $this->Form->postLink(
                                    'Supprimer',
                                    ['action' => 'delete', $ask->id],
                                    ['confirm' => 'Êtes-vous sûr de vouloir supprimer cette demande ?']
                                );
                            }
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('First')) ?>
            <?= $this->Paginator->prev('< ' . __('Previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('Next') . ' >') ?>
            <?= $this->Paginator->last(__('Last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} sur {{pages}}, affichant {{current}} enregistrement(s) sur {{count}}')) ?></p>
    </div>
</div>
