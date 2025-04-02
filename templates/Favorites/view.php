<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Favorite $favorite
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?php
                $identity = $this->request->getAttribute('identity');
                $user = $identity?->getOriginalData();
                $roles = is_array($user->roles ?? null) ? $user->roles : [$user->roles ?? ''];

                if (in_array('admin', $roles)) {
                    echo $this->Html->link(__('Edit Favorite'), ['action' => 'edit', $favorite->id], ['class' => 'side-nav-item']);
                    echo $this->Form->postLink(__('Delete Favorite'), ['action' => 'delete', $favorite->id], [
                        'confirm' => __('Are you sure you want to delete # {0}?', $favorite->id),
                        'class' => 'side-nav-item'
                    ]);
                }
            ?>
            <?= $this->Html->link(__('List Favorites'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>

    <div class="column column-80">
        <div class="favorites view content">
            <h3><?= h(ucfirst($favorite->target_type)) ?> favori</h3>
            <table>
                <tr>
                    <th><?= __('Utilisateur') ?></th>
                    <td><?= $favorite->has('user') ? h($favorite->user->email) : '—' ?></td>
                </tr>
                <tr>
                    <th><?= __('Type de favori') ?></th>
                    <td><?= $favorite->target_type === 'artists' ? 'Artiste' : 'Album' ?></td>
                </tr>
                <tr>
                    <th><?= __('Cible') ?></th>
                    <td>
                        <?php
                        // Dynamique : lien vers la fiche de l'artiste ou de l'album
                        if ($favorite->target_type === 'artists') {
                            echo $this->Html->link('Voir l’artiste', ['controller' => 'Artists', 'action' => 'view', $favorite->target_id]);
                        } elseif ($favorite->target_type === 'albums') {
                            echo $this->Html->link('Voir l’album', ['controller' => 'Albums', 'action' => 'view', $favorite->target_id]);
                        } else {
                            echo '—';
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <th><?= __('Ajouté le') ?></th>
                    <td><?= h($favorite->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Mis à jour le') ?></th>
                    <td><?= h($favorite->modified) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
