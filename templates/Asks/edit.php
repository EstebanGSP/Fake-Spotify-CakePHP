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
                $roles = $identity ? (array)$identity->roles : [];

                if (in_array('admin', $roles)) {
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
        <div class="asks form content">
            <?= $this->Form->create($ask) ?>
            <fieldset>
                <legend><span style="font-weight: bold;"><?= __('Modifier la demande') ?></span></legend>

                <?= $this->Form->control('target_type', [
                    'label' => 'Type de demande',
                    'type' => 'select',
                    'options' => ['artists' => 'Artiste', 'albums' => 'Album']
                ]) ?>

                <?= $this->Form->control('message', [
                    'label' => 'Message',
                    'type' => 'textarea'
                ]) ?>

                <?= $this->Form->control('status', [
                    'label' => 'Statut',
                    'type' => 'select',
                    'options' => [
                        'pending' => 'En attente',
                        'validated' => 'Validé',
                        'rejected' => 'Rejeté'
                    ]
                ]) ?>
            </fieldset>
            <?= $this->Form->button(__('Sauvegarder')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
