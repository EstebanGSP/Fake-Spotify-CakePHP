<h1 style="text-align: center; margin-top: 30px; font-size: 2.5rem; color: #333;">🎵 Bienvenue sur votre tableau de bord</h1>

<div style="max-width: 1100px; margin: 0 auto; padding: 30px;">
    <!-- Section -->
    <section style="margin-bottom: 50px;">
        <h2 style="font-size: 1.8rem; margin-bottom: 20px;">🎧 Derniers Albums</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 25px;">
            <?php foreach ($latestAlbums as $album): ?>
                <div style="text-align: center; width: 150px;">
                    <?= $this->Html->image('albums/' . h($album->picture), [
                        'style' => 'width:100%; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);'
                    ]) ?><br>
                    <strong><?= $this->Html->link($album->name, ['controller' => 'Albums', 'action' => 'view', $album->id], ['style' => 'text-decoration: none; color: #222;']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section style="margin-bottom: 50px;">
        <h2 style="font-size: 1.8rem; margin-bottom: 20px;">🎤 Derniers Artistes</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 25px;">
            <?php foreach ($latestArtists as $artist): ?>
                <div style="text-align: center; width: 150px;">
                    <?= $this->Html->image('artists/' . h($artist->picture), [
                        'style' => 'width:100%; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);'
                    ]) ?><br>
                    <strong><?= $this->Html->link($artist->name, ['controller' => 'Artists', 'action' => 'view', $artist->id], ['style' => 'text-decoration: none; color: #222;']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section style="margin-bottom: 50px;">
        <h2 style="font-size: 1.8rem;">❤️ Vos artistes favoris</h2>
        <?php if (!empty($favoriteArtists)): ?>
            <div style="display: flex; flex-wrap: wrap; gap: 25px; margin-top: 20px;">
                <?php foreach ($favoriteArtists as $artist): ?>
                    <div style="text-align: center; width: 150px;">
                        <?= $this->Html->image('artists/' . h($artist->picture), [
                            'style' => 'width:100%; border-radius: 12px;'
                        ]) ?><br>
                        <strong><?= $this->Html->link($artist->name, ['controller' => 'Artists', 'action' => 'view', $artist->id], ['style' => 'text-decoration: none; color: #222;']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p><em>Vous n'avez pas encore d'artistes en favori.</em></p>
        <?php endif; ?>
    </section>

    <section style="margin-bottom: 50px;">
        <h2 style="font-size: 1.8rem;">💽 Vos albums favoris</h2>
        <?php if (!empty($favoriteAlbums)): ?>
            <div style="display: flex; flex-wrap: wrap; gap: 25px; margin-top: 20px;">
                <?php foreach ($favoriteAlbums as $album): ?>
                    <div style="text-align: center; width: 150px;">
                        <?= $this->Html->image('albums/' . h($album->picture), [
                            'style' => 'width:100%; border-radius: 12px;'
                        ]) ?><br>
                        <strong><?= $this->Html->link($album->name, ['controller' => 'Albums', 'action' => 'view', $album->id], ['style' => 'text-decoration: none; color: #222;']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p><em>Vous n'avez pas encore d'albums en favori.</em></p>
        <?php endif; ?>
    </section>

    <section style="margin-bottom: 50px;">
        <h2 style="font-size: 1.8rem;">🏅 Top 5 Artistes favoris</h2>
        <?php if (!empty($topArtistEntities)): ?>
            <div style="display: flex; flex-wrap: wrap; gap: 25px; margin-top: 20px;">
                <?php foreach ($topArtistEntities as $artist): ?>
                    <div style="text-align: center; width: 150px;">
                        <?= $this->Html->image('artists/' . h($artist->picture), [
                            'style' => 'width:100%; border-radius: 12px;'
                        ]) ?><br>
                        <strong><?= $this->Html->link($artist->name, ['controller' => 'Artists', 'action' => 'view', $artist->id], ['style' => 'text-decoration: none; color: #222;']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p><em>Aucun favori trouvé pour les artistes.</em></p>
        <?php endif; ?>
    </section>

    <section style="margin-bottom: 50px;">
        <h2 style="font-size: 1.8rem;">🏆 Top 5 Albums favoris</h2>
        <?php if (!empty($topAlbumEntities)): ?>
            <div style="display: flex; flex-wrap: wrap; gap: 25px; margin-top: 20px;">
                <?php foreach ($topAlbumEntities as $album): ?>
                    <div style="text-align: center; width: 150px;">
                        <?= $this->Html->image('albums/' . h($album->picture), [
                            'style' => 'width:100%; border-radius: 12px;'
                        ]) ?><br>
                        <strong><?= $this->Html->link($album->name, ['controller' => 'Albums', 'action' => 'view', $album->id], ['style' => 'text-decoration: none; color: #222;']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p><em>Aucun favori trouvé pour les albums.</em></p>
        <?php endif; ?>
    </section>

    <div style="margin-top: 60px;">
        <?= $this->Html->link('➕ Proposer un artiste ou un album', ['controller' => 'Asks', 'action' => 'add'], ['class' => 'button']) ?>
    </div>
</div>
