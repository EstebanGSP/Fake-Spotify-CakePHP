<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Albums Controller
 *
 * @property \App\Model\Table\AlbumsTable $Albums
 */
class AlbumsController extends AppController
{
    public function index()
    {
        $query = $this->Albums->find()
            ->contain(['Artists']);
        $albums = $this->paginate($query);

        $this->set(compact('albums'));
    }

    public function view($id = null)
    {
        $album = $this->Albums->get($id, [
            'contain' => ['Artists', 'Users', 'Favorites'],
        ]);
        $this->set(compact('album'));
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

        $album = $this->Albums->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            if (!empty($data['picture_file']) && $data['picture_file']->getError() === 0) {
                $filename = $data['picture_file']->getClientFilename();
                $targetPath = WWW_ROOT . 'img/albums/' . $filename;
                $data['picture_file']->moveTo($targetPath);
                $data['picture'] = $filename;
            }

            $album = $this->Albums->patchEntity($album, $data);

            if ($this->Albums->save($album)) {
                $this->Flash->success(__('The album has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The album could not be saved. Please, try again.'));
        }

        $artists = $this->Albums->Artists->find('list', limit: 200)->all();
        $users = $this->Albums->Users->find('list', limit: 200)->all();
        $this->set(compact('album', 'artists', 'users'));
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

        $album = $this->Albums->get($id, contain: ['Users']);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            if (!empty($data['picture_file']) && $data['picture_file']->getError() === 0) {
                $filename = $data['picture_file']->getClientFilename();
                $targetPath = WWW_ROOT . 'img/albums/' . $filename;
                $data['picture_file']->moveTo($targetPath);
                $data['picture'] = $filename;
            } else {
                unset($data['picture']);
            }

            $album = $this->Albums->patchEntity($album, $data);

            if ($this->Albums->save($album)) {
                $this->Flash->success(__('The album has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The album could not be saved. Please, try again.'));
        }

        $artists = $this->Albums->Artists->find('list', limit: 200)->all();
        $users = $this->Albums->Users->find('list', limit: 200)->all();
        $this->set(compact('album', 'artists', 'users'));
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
        $album = $this->Albums->get($id);
        if ($this->Albums->delete($album)) {
            $this->Flash->success(__('The album has been deleted.'));
        } else {
            $this->Flash->error(__('The album could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
