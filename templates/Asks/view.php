<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Ask $ask
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?php
                $identity = $this->request->getAttribute('identity');
                $user = $identity->getOriginalData();
                $roles = is_array($user->roles) ? $user->roles : [$user->roles];

                if (in_array('admin', $roles)) {
                    echo $this->Html->link(__('Modifier'), ['action' => 'edit', $ask->id], ['class' => 'side-nav-item']);
                    echo $this->Form->postLink(__('Supprimer'), ['action' => 'delete', $ask->id], [
                        'confirm' => __('Êtes-vous sûr de vouloir supprimer cette demande ?'),
                        'class' => 'side-nav-item'
                    ]);
                }
            ?>
            <?= $this->Html->link(__('Liste des demandes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="asks view content">
            <h3><?= h('Détail de la demande') ?></h3>
            <table>
                <tr>
                    <th><?= __('Utilisateur') ?></th>
                    <td><?= $ask->has('user') ? h($ask->user->email) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Type') ?></th>
                    <td><?= $ask->target_type === 'artists' ? 'Artiste' : 'Album' ?></td>
                </tr>
                <tr>
                    <th><?= __('Message') ?></th>
                    <td><?= h($ask->message) ?></td>
                </tr>
                <tr>
                    <th><?= __('Statut') ?></th>
                    <td>
                        <?php
                            $statusLabels = [
                                'pending' => 'En attente',
                                'validated' => 'Validé',
                                'rejected' => 'Rejeté'
                            ];
                            echo $statusLabels[$ask->status] ?? ucfirst($ask->status);
                        ?>
                    </td>
                </tr>
                <tr>
                    <th><?= __('Créé le') ?></th>
                    <td><?= h($ask->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Mis à jour le') ?></th>
                    <td><?= h($ask->modified) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
