<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Album $album
 * @var \Cake\Collection\CollectionInterface|string[] $artists
 * @var \Cake\Collection\CollectionInterface|string[] $users
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Albums'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="albums form content">
        <?= $this->Form->create($album, ['type' => 'file']) ?>
            <fieldset>
                <legend><?= __('Add Album') ?></legend>
                <?php
                    echo $this->Form->control('name');
                    echo $this->Form->control('artist_id', ['options' => $artists]);
                    echo $this->Form->control('picture_file', ['type' => 'file']);
                    echo $this->Form->control('description');
                    echo $this->Form->control('spotify_id', [
                        'type' => 'text',
                        'label' => 'Spotify Album ID',
                        'placeholder' => 'ex: 123vrNZOnzcEPXXrbbSk7w',
                        'help' => 'Copie-colle ici uniquement l’ID de l’album, pas le lien complet.'
                    ]);                                    
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
