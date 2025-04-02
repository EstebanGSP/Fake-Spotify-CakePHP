<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Artist $artist
 * @var string[]|\Cake\Collection\CollectionInterface $users
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $artist->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $artist->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Artists'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="artists form content">
            <?= $this->Form->create($artist, ['type' => 'file']) ?>
            <fieldset>
                <legend><?= __('Edit Artist') ?></legend>
                <?php
                    echo $this->Form->control('name');
                    echo $this->Form->control('picture_file', ['type' => 'file']);
                    echo $this->Form->control('bio');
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
