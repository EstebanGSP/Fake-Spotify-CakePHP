<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * UsersAlbums Controller
 *
 * @property \App\Model\Table\UsersAlbumsTable $UsersAlbums
 */
class UsersAlbumsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->UsersAlbums->find()
            ->contain(['Users', 'Albums']);
        $usersAlbums = $this->paginate($query);

        $this->set(compact('usersAlbums'));
    }

    /**
     * View method
     *
     * @param string|null $id Users Album id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $usersAlbum = $this->UsersAlbums->get($id, contain: ['Users', 'Albums']);
        $this->set(compact('usersAlbum'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $usersAlbum = $this->UsersAlbums->newEmptyEntity();
        if ($this->request->is('post')) {
            $usersAlbum = $this->UsersAlbums->patchEntity($usersAlbum, $this->request->getData());
            if ($this->UsersAlbums->save($usersAlbum)) {
                $this->Flash->success(__('The users album has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The users album could not be saved. Please, try again.'));
        }
        $users = $this->UsersAlbums->Users->find('list', limit: 200)->all();
        $albums = $this->UsersAlbums->Albums->find('list', limit: 200)->all();
        $this->set(compact('usersAlbum', 'users', 'albums'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Users Album id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $usersAlbum = $this->UsersAlbums->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $usersAlbum = $this->UsersAlbums->patchEntity($usersAlbum, $this->request->getData());
            if ($this->UsersAlbums->save($usersAlbum)) {
                $this->Flash->success(__('The users album has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The users album could not be saved. Please, try again.'));
        }
        $users = $this->UsersAlbums->Users->find('list', limit: 200)->all();
        $albums = $this->UsersAlbums->Albums->find('list', limit: 200)->all();
        $this->set(compact('usersAlbum', 'users', 'albums'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Users Album id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $usersAlbum = $this->UsersAlbums->get($id);
        if ($this->UsersAlbums->delete($usersAlbum)) {
            $this->Flash->success(__('The users album has been deleted.'));
        } else {
            $this->Flash->error(__('The users album could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
