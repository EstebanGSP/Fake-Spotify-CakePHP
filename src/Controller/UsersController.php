<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

class UsersController extends AppController
{
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->addUnauthenticatedActions(['login', 'register']);
    }

    public function index()
    {
        $query = $this->Users->find();
        $users = $this->paginate($query);
        $this->set(compact('users'));
    }

    public function view($id = null)
    {
        $user = $this->Users->get($id, contain: ['Albums', 'Artists', 'Asks', 'Favorites']);
        $this->set(compact('user'));
    }

    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    public function edit($id = null)
    {
        $user = $this->Users->get($id, contain: ['Albums', 'Artists']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $albums = $this->Users->Albums->find('list')->all();
        $artists = $this->Users->Artists->find('list')->all();
        $this->set(compact('user', 'albums', 'artists'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    public function login()
    {
        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();

        if ($result && $result->isValid()) {
            return $this->redirect(['controller' => 'Users', 'action' => 'dashboard']);
        }

        if ($this->request->is('post') && !$result->isValid()) {
            $this->Flash->error(__('Invalid username or password'));
        }
    }

    public function logout()
    {
        $result = $this->Authentication->getResult();
        if ($result->isValid()) {
            $this->Authentication->logout();
            $this->Flash->success('Déconnexion réussie.');
        }
        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }

    public function register()
    {
        $user = $this->Users->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['roles'] = ['user'];
            $user = $this->Users->patchEntity($user, $data);

            if ($this->Users->save($user)) {
                $this->Flash->success('Compte créé avec succès ! Vous pouvez maintenant vous connecter.');
                return $this->redirect(['action' => 'login']);
            }

            $this->Flash->error('Une erreur est survenue lors de l\'inscription.');
        }

        $this->set(compact('user'));
    }

    public function dashboard()
{
    $userId = $this->request->getAttribute('identity')->getIdentifier();

    $albumsTable = $this->fetchTable('Albums');
    $artistsTable = $this->fetchTable('Artists');
    $favoritesTable = $this->fetchTable('Favorites');

    // Récupération des derniers ajouts
    $latestAlbums = $albumsTable->find('all', [
        'order' => ['Albums.created' => 'DESC'],
        'limit' => 5
    ])->all();

    $latestArtists = $artistsTable->find('all', [
        'order' => ['Artists.created' => 'DESC'],
        'limit' => 5
    ])->all();

    // Récupération des favoris de l'utilisateur
    $favorites = $favoritesTable->find()->where(['user_id' => $userId])->all();

    $favoriteAlbums = [];
    $favoriteArtists = [];

    foreach ($favorites as $fav) {
        if ($fav->target_type === 'albums') {
            $album = $albumsTable->find()->where(['id' => $fav->target_id])->first();
            if ($album) $favoriteAlbums[] = $album;
        } elseif ($fav->target_type === 'artists') {
            $artist = $artistsTable->find()->where(['id' => $fav->target_id])->first();
            if ($artist) $favoriteArtists[] = $artist;
        }
    }

// Top 5 artistes les plus en favoris
$topArtists = $favoritesTable->find()
    ->select(['target_id', 'total' => $favoritesTable->find()->func()->count('*')])
    ->where(['target_type' => 'artists'])
    ->group('target_id')
    ->orderDesc('total')
    ->limit(5)
    ->all();

$topAlbums = $favoritesTable->find()
    ->select(['target_id', 'total' => $favoritesTable->find()->func()->count('*')])
    ->where(['target_type' => 'albums'])
    ->group('target_id')
    ->orderDesc('total')
    ->limit(5)
    ->all();

$topArtistEntities = [];
$topAlbumEntities = [];

foreach ($topArtists as $entry) {
    $artist = $artistsTable->find()->where(['id' => $entry->target_id])->first();
    if ($artist) $topArtistEntities[] = $artist;
}

foreach ($topAlbums as $entry) {
    $album = $albumsTable->find()->where(['id' => $entry->target_id])->first();
    if ($album) $topAlbumEntities[] = $album;
}

    $this->set(compact(    'latestAlbums',
    'latestArtists',
    'favoriteAlbums',
    'favoriteArtists',
    'topArtistEntities',
    'topAlbumEntities'));
}
}
