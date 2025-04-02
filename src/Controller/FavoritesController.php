<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Favorites Controller
 *
 * @property \App\Model\Table\FavoritesTable $Favorites
 */
class FavoritesController extends AppController
{
    public function index()
    {
        $user = $this->request->getAttribute('identity');
        $query = $this->Favorites->find()
            ->where(['Favorites.user_id' => $user->id]);

        $favorites = $this->paginate($query);
        $this->set(compact('favorites'));
    }

    /**
     * Ajout/Suppression rapide en toggle (albums/artists)
     */
    public function toggle(string $targetType, int $targetId)
    {
        $this->request->allowMethod(['post']);

        $userId = $this->request->getAttribute('identity')->getIdentifier();

        $existing = $this->Favorites->find()
            ->where([
                'user_id' => $userId,
                'target_type' => $targetType,
                'target_id' => $targetId
            ])
            ->first();

        if ($existing) {
            if ($this->Favorites->delete($existing)) {
                $this->Flash->success('Retiré des favoris.');
            } else {
                $this->Flash->error('Impossible de retirer ce favori.');
            }
        } else {
            $favorite = $this->Favorites->newEntity([
                'user_id' => $userId,
                'target_type' => $targetType,
                'target_id' => $targetId
            ]);

            if ($this->Favorites->save($favorite)) {
                $this->Flash->success('Ajouté aux favoris !');
            } else {
                $this->Flash->error('Erreur lors de l’ajout aux favoris.');
            }
        }

        return $this->redirect($this->referer());
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $favorite = $this->Favorites->get($id);
        $user = $this->request->getAttribute('identity');
        $isAdmin = in_array('admin', (array)($user->roles ?? []));

        if ($favorite->user_id !== $user->id && !$isAdmin) {
            $this->Flash->error('Vous ne pouvez pas supprimer ce favori.');
        } elseif ($this->Favorites->delete($favorite)) {
            $this->Flash->success('Favori supprimé.');
        } else {
            $this->Flash->error('La suppression a échoué.');
        }

        return $this->redirect($this->referer());
    }
}
