<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * UsersArtists Controller
 *
 * @property \App\Model\Table\UsersArtistsTable $UsersArtists
 */
class UsersArtistsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->UsersArtists->find()
            ->contain(['Users', 'Artists']);
        $usersArtists = $this->paginate($query);

        $this->set(compact('usersArtists'));
    }

    /**
     * View method
     *
     * @param string|null $id Users Artist id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $usersArtist = $this->UsersArtists->get($id, contain: ['Users', 'Artists']);
        $this->set(compact('usersArtist'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $usersArtist = $this->UsersArtists->newEmptyEntity();
        if ($this->request->is('post')) {
            $usersArtist = $this->UsersArtists->patchEntity($usersArtist, $this->request->getData());
            if ($this->UsersArtists->save($usersArtist)) {
                $this->Flash->success(__('The users artist has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The users artist could not be saved. Please, try again.'));
        }
        $users = $this->UsersArtists->Users->find('list', limit: 200)->all();
        $artists = $this->UsersArtists->Artists->find('list', limit: 200)->all();
        $this->set(compact('usersArtist', 'users', 'artists'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Users Artist id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $usersArtist = $this->UsersArtists->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $usersArtist = $this->UsersArtists->patchEntity($usersArtist, $this->request->getData());
            if ($this->UsersArtists->save($usersArtist)) {
                $this->Flash->success(__('The users artist has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The users artist could not be saved. Please, try again.'));
        }
        $users = $this->UsersArtists->Users->find('list', limit: 200)->all();
        $artists = $this->UsersArtists->Artists->find('list', limit: 200)->all();
        $this->set(compact('usersArtist', 'users', 'artists'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Users Artist id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $usersArtist = $this->UsersArtists->get($id);
        if ($this->UsersArtists->delete($usersArtist)) {
            $this->Flash->success(__('The users artist has been deleted.'));
        } else {
            $this->Flash->error(__('The users artist could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
