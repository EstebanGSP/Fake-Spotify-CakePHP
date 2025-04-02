<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Artists Controller
 *
 * @property \App\Model\Table\ArtistsTable $Artists
 */
class ArtistsController extends AppController
{
    public function index()
    {
        $query = $this->Artists->find();
        $artists = $this->paginate($query);

        $this->set(compact('artists'));
    }

    public function view($id = null)
    {
        $artist = $this->Artists->get($id, contain: ['Users', 'Albums']);
        $user = $this->request->getAttribute('identity')?->getOriginalData();
    
        $isFavorite = false;
    
        if ($user) {
            $favoritesTable = $this->fetchTable('Favorites');
            $isFavorite = $favoritesTable->exists([
                'user_id' => $user->id,
                'target_type' => 'artists',
                'target_id' => $artist->id
            ]);
        }
    
        $this->set(compact('artist', 'isFavorite'));
    }
    

    public function add()
    {
        // 🔒 Restriction admin
        $identity = $this->request->getAttribute('identity');
        $user = $identity?->getOriginalData();
        $roles = is_array($user->roles) ? $user->roles : [$user->roles];
        if (!in_array('admin', $roles)) {
            $this->Flash->error('Accès non autorisé.');
            return $this->redirect(['action' => 'index']);
        }

        $artist = $this->Artists->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            if (!empty($data['picture_file']) && $data['picture_file']->getError() === 0) {
                $filename = $data['picture_file']->getClientFilename();
                $targetPath = WWW_ROOT . 'img/artists/' . $filename;
                $data['picture_file']->moveTo($targetPath);
                $data['picture'] = $filename;
            }

            $artist = $this->Artists->patchEntity($artist, $data);

            if ($this->Artists->save($artist)) {
                $this->Flash->success(__('The artist has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The artist could not be saved. Please, try again.'));
        }

        $this->set(compact('artist'));
    }

    public function edit($id = null)
    {
        // 🔒 Restriction admin
        $identity = $this->request->getAttribute('identity');
        $user = $identity?->getOriginalData();
        $roles = is_array($user->roles) ? $user->roles : [$user->roles];
        if (!in_array('admin', $roles)) {
            $this->Flash->error('Accès non autorisé.');
            return $this->redirect(['action' => 'index']);
        }

        $artist = $this->Artists->get($id, contain: ['Users', 'Albums']);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            if (!empty($data['picture_file']) && $data['picture_file']->getError() === 0) {
                $filename = $data['picture_file']->getClientFilename();
                $targetPath = WWW_ROOT . 'img/artists/' . $filename;
                $data['picture_file']->moveTo($targetPath);
                $data['picture'] = $filename;
            } else {
                unset($data['picture']);
            }

            $artist = $this->Artists->patchEntity($artist, $data);

            if ($this->Artists->save($artist)) {
                $this->Flash->success(__('The artist has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The artist could not be saved. Please, try again.'));
        }

        $this->set(compact('artist'));
    }

    public function delete($id = null)
    {
        // 🔒 Restriction admin
        $identity = $this->request->getAttribute('identity');
        $user = $identity?->getOriginalData();
        $roles = is_array($user->roles) ? $user->roles : [$user->roles];
        if (!in_array('admin', $roles)) {
            $this->Flash->error('Accès non autorisé.');
            return $this->redirect(['action' => 'index']);
        }

        $this->request->allowMethod(['post', 'delete']);
        $artist = $this->Artists->get($id);
        if ($this->Artists->delete($artist)) {
            $this->Flash->success(__('The artist has been deleted.'));
        } else {
            $this->Flash->error(__('The artist could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
