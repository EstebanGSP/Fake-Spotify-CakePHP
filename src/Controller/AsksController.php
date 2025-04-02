<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Asks Controller
 *
 * @property \App\Model\Table\AsksTable $Asks
 */
class AsksController extends AppController
{
    public function index()
    {
        $query = $this->Asks->find()->contain(['Users']);
        $asks = $this->paginate($query);
        $this->set(compact('asks'));
    }

    public function view($id = null)
    {
        $ask = $this->Asks->get($id, contain: ['Users']);
        $this->set(compact('ask'));
    }

    public function add()
    {
        $ask = $this->Asks->newEmptyEntity();

        if ($this->request->is('post')) {
            $ask = $this->Asks->patchEntity($ask, $this->request->getData());

            // Associer l'utilisateur connecté
            $ask->user_id = $this->request->getAttribute('identity')->id;

            // Statut par défaut
            $ask->status = 'pending';

            if ($this->Asks->save($ask)) {
                $this->Flash->success(__('Votre demande a bien été envoyée !'));
                return $this->redirect(['action' => 'index']);
            }
            
            debug($ask->getErrors());
            $this->Flash->error(__('La demande n\'a pas pu être sauvegardée. Veuillez réessayer.'));
            
        }

        $this->set(compact('ask'));
    }

    public function edit($id = null)
    {
        $ask = $this->Asks->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $ask = $this->Asks->patchEntity($ask, $this->request->getData());

            if ($this->Asks->save($ask)) {
                $this->Flash->success(__('La demande a été mise à jour.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('La demande n\'a pas pu être mise à jour. Veuillez réessayer.'));
        }

        $this->set(compact('ask'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $ask = $this->Asks->get($id);

        if ($this->Asks->delete($ask)) {
            $this->Flash->success(__('La demande a été supprimée.'));
        } else {
            $this->Flash->error(__('La demande n\'a pas pu être supprimée.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
