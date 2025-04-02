<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Album $album
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?php
                $identity = $this->request->getAttribute('identity');
                $user = $identity?->getOriginalData();
                $roles = is_array($user->roles) ? $user->roles : [$user->roles];

                if (in_array('admin', $roles)) {
                    echo $this->Html->link(__('Edit Album'), ['action' => 'edit', $album->id], ['class' => 'side-nav-item']);
                    echo $this->Form->postLink(__('Delete Album'), ['action' => 'delete', $album->id], [
                        'confirm' => __('Are you sure you want to delete # {0}?', $album->id),
                        'class' => 'side-nav-item'
                    ]);
                    echo $this->Html->link(__('New Album'), ['action' => 'add'], ['class' => 'side-nav-item']);
                } else {
                    echo $this->Html->link(__('Demander un ajout d\'album'), ['controller' => 'Asks', 'action' => 'add'], ['class' => 'side-nav-item']);
                }

                echo $this->Html->link(__('List Albums'), ['action' => 'index'], ['class' => 'side-nav-item']);
            ?>
        </div>
    </aside>
    
    <div class="column column-80">
        <div class="albums view content">
            <h3><?= h($album->name) ?></h3>
            <?php
                $identity = $this->request->getAttribute('identity');
                $userId = $identity->getIdentifier();
                $alreadyFavorite = false;

                foreach ($album->favorites ?? [] as $fav) {
                    if ($fav->user_id === $userId && $fav->target_type === 'albums' && $fav->target_id == $album->id) {
                        $alreadyFavorite = true;
                        break;
                    }
                }
            ?>

            <div style="margin: 10px 0;">
                <?= $this->Form->postLink(
                    $alreadyFavorite ? '💔 Retirer des favoris' : '❤️ Ajouter aux favoris',
                    ['controller' => 'Favorites', 'action' => 'toggle', 'albums', $album->id],
                    ['class' => 'button']
                ) ?>
            </div>

            <table>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($album->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Artist') ?></th>
                    <td><?= $album->hasValue('artist') ? $this->Html->link($album->artist->name, ['controller' => 'Artists', 'action' => 'view', $album->artist->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Picture') ?></th>
                    <td>
                        <?php if (!empty($album->picture)): ?>
                            <img src="<?= $this->Url->image('albums/' . h($album->picture)) ?>" alt="<?= h($album->name) ?>" style="max-width:150px;">
                        <?php else: ?>
                            <em>Aucune image</em>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($album->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($album->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($album->modified) ?></td>
                </tr>
            </table>

            <div class="text">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($album->description)); ?>
                </blockquote>
            </div>

            <?php if (!empty($album->spotify_id)): ?>
                <div class="spotify-player" style="margin-top: 20px;">
                    <h4><?= __('Écouter sur Spotify') ?></h4>
                    <iframe style="border-radius:12px"
                        src="https://open.spotify.com/embed/album/<?= $album->spotify_id ?>?utm_source=generator"
                        width="100%" height="380" frameBorder="0"
                        allowfullscreen=""
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                        loading="lazy">
                    </iframe>
                </div>
            <?php endif; ?>

            <div class="related">
                <h4><?= __('Related Users') ?></h4>
                <?php if (!empty($album->users)) : ?>
                    <div class="table-responsive">
                        <table>
                            <tr>
                                <th><?= __('Id') ?></th>
                                <th><?= __('Email') ?></th>
                                <th><?= __('Password') ?></th>
                                <th><?= __('Pseudo') ?></th>
                                <th><?= __('Roles') ?></th>
                                <th><?= __('Created') ?></th>
                                <th><?= __('Modified') ?></th>
                                <th class="actions"><?= __('Actions') ?></th>
                            </tr>
                            <?php foreach ($album->users as $user) : ?>
                            <tr>
                                <td><?= h($user->id) ?></td>
                                <td><?= h($user->email) ?></td>
                                <td><?= h($user->password) ?></td>
                                <td><?= h($user->pseudo) ?></td>
                                <td><?= h($user->roles) ?></td>
                                <td><?= h($user->created) ?></td>
                                <td><?= h($user->modified) ?></td>
                                <td class="actions">
                                    <?= $this->Html->link(__('View'), ['controller' => 'Users', 'action' => 'view', $user->id]) ?>
                                    <?php if (in_array('admin', $roles)) : ?>
                                        <?= $this->Html->link(__('Edit'), ['controller' => 'Users', 'action' => 'edit', $user->id]) ?>
                                        <?= $this->Form->postLink(__('Delete'), ['controller' => 'Users', 'action' => 'delete', $user->id], [
                                            'method' => 'delete',
                                            'confirm' => __('Are you sure you want to delete # {0}?', $user->id),
                                        ]) ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
