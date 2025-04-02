<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Artist $artist
 * @var \Cake\Collection\CollectionInterface|string[] $users
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Artists'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="artists form content">
        <?= $this->Form->create($artist, ['type' => 'file']) ?>
            <fieldset>
                <legend><?= __('Add Artist') ?></legend>
                <?php
                    echo $this->Form->control('name');
                    echo $this->Form->control('picture_file', ['type' => 'file']);
                    echo $this->Form->control('bio');
                    echo $this->Form->control('spotify_id', [
                        'type' => 'text',
                        'label' => 'Spotify Artist ID',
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
