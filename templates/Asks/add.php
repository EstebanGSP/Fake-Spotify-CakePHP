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
            <?= $this->Html->link(__('Liste des demandes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="asks form content">
            <?= $this->Form->create($ask) ?>
            <fieldset>
                <legend><span style="font-weight: bold;"><?= __('Ajouter une demande') ?></span></legend>

                <!-- Type de demande (albums ou artistes) -->
                <?= $this->Form->control('target_type', [
                    'label' => 'Type de demande',
                    'type' => 'select',
                    'options' => ['artists' => 'Artiste', 'albums' => 'Album'],
                    'empty' => 'Sélectionnez un type'
                ]) ?>

                <!-- Message personnalisé -->
                <?= $this->Form->control('message', [
                    'label' => 'Message',
                    'type' => 'textarea',
                    'placeholder' => 'Décrivez l’artiste ou l’album à ajouter ici...'
                ]) ?>

            </fieldset>
            <?= $this->Form->button(__('Envoyer la demande')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
