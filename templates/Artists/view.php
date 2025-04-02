<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Artist $artist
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
                    echo $this->Html->link(__('Edit Artist'), ['action' => 'edit', $artist->id], ['class' => 'side-nav-item']);
                    echo $this->Form->postLink(__('Delete Artist'), ['action' => 'delete', $artist->id], [
                        'confirm' => __('Are you sure you want to delete # {0}?', $artist->id),
                        'class' => 'side-nav-item'
                    ]);
                    echo $this->Html->link(__('New Artist'), ['action' => 'add'], ['class' => 'side-nav-item']);
                } else {
                    echo $this->Html->link(__('Demander un ajout d’artiste'), ['controller' => 'Asks', 'action' => 'add'], ['class' => 'side-nav-item']);
                }

                echo $this->Html->link(__('List Artists'), ['action' => 'index'], ['class' => 'side-nav-item']);
            ?>
        </div>
    </aside>

    <div class="column column-80">
        <div class="artists view content">
            <h3><?= h($artist->name) ?></h3>

            <div style="margin: 15px 0;">
                <?php if ($isFavorite): ?>
                    <?= $this->Form->postLink('💔 Retirer des favoris', 
                        ['controller' => 'Favorites', 'action' => 'toggle', 'artists', $artist->id],
                        ['class' => 'button', 'confirm' => 'Êtes-vous sûr de vouloir retirer cet artiste de vos favoris ?']
                    ) ?>
                <?php else: ?>
                    <?= $this->Form->postLink('❤️ Ajouter aux favoris', 
                        ['controller' => 'Favorites', 'action' => 'toggle', 'artists', $artist->id],
                        ['class' => 'button']
                    ) ?>
                <?php endif; ?>
            </div>

            <table>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($artist->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Picture') ?></th>
                    <td>
                        <?php if (!empty($artist->picture)): ?>
                            <img src="<?= $this->Url->image('artists/' . h($artist->picture)) ?>" alt="<?= h($artist->name) ?>" style="max-width:150px;">
                        <?php else: ?>
                            <em>Aucune image</em>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($artist->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($artist->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($artist->modified) ?></td>
                </tr>
            </table>

            <div class="text">
                <strong><?= __('Bio') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($artist->bio)); ?>
                </blockquote>
            </div>

            <div class="related">
                <h4><?= __('Related Users') ?></h4>
                <?php if (!empty($artist->users)) : ?>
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
                        <?php foreach ($artist->users as $userEntity) : ?>
                        <tr>
                            <td><?= h($userEntity->id) ?></td>
                            <td><?= h($userEntity->email) ?></td>
                            <td><?= h($userEntity->password) ?></td>
                            <td><?= h($userEntity->pseudo) ?></td>
                            <td><?= h($userEntity->roles) ?></td>
                            <td><?= h($userEntity->created) ?></td>
                            <td><?= h($userEntity->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Users', 'action' => 'view', $userEntity->id]) ?>
                                <?php if (in_array('admin', $roles)) : ?>
                                    <?= $this->Html->link(__('Edit'), ['controller' => 'Users', 'action' => 'edit', $userEntity->id]) ?>
                                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Users', 'action' => 'delete', $userEntity->id], [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $userEntity->id),
                                    ]) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>

            <div class="related">
                <h4><?= __('Related Albums') ?></h4>
                <?php if (!empty($artist->albums)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Name') ?></th>
                            <th><?= __('Artist Id') ?></th>
                            <th><?= __('Picture') ?></th>
                            <th><?= __('Description') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($artist->albums as $album) : ?>
                        <tr>
                            <td><?= h($album->id) ?></td>
                            <td><?= h($album->name) ?></td>
                            <td><?= h($album->artist_id) ?></td>
                            <td><?= h($album->picture) ?></td>
                            <td><?= h($album->description) ?></td>
                            <td><?= h($album->created) ?></td>
                            <td><?= h($album->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Albums', 'action' => 'view', $album->id]) ?>
                                <?php if (in_array('admin', $roles)) : ?>
                                    <?= $this->Html->link(__('Edit'), ['controller' => 'Albums', 'action' => 'edit', $album->id]) ?>
                                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Albums', 'action' => 'delete', $album->id], [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $album->id),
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
