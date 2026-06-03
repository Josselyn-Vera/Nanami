<?php

/** @var yii\web\View $this */

use app\models\Pelicula;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'NanamiMovies';

// Traemos las últimas 5 películas que tengan una portada registrada para el carrusel
$peliculasCarrusel = Pelicula::find()
    ->where(['not', ['portada' => null]])
    ->andWhere(['not', ['portada' => '']])
    ->orderBy(['idpelicula' => SORT_DESC])
    ->limit(5)
    ->all();
?>

<div class="site-index bg-dark text-white min-vh-100 py-5">

    <div class="container text-center my-5 py-3">
        <h1 class="display-4 fw-bold text-white mb-3">
            ¡Bienvenido a <span class="text-warning-cinema">NanamiMovies</span>!
        </h1>
        <p class="lead text-secondary fs-4">Tu plataforma para explorar, descubrir y disfrutar las mejores películas.</p>
        
    </div>

    <?php if (!empty($peliculasCarrusel)): ?>
        <div class="container mb-5">
            <div class="row justify-content-center">
                <div class="col-10 col-lg-8">
                    <div id="carouselExampleControls" class="carousel slide carousel-custom shadow-2xl" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php foreach ($peliculasCarrusel as $index => $pelicula): ?>
                                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                    <img src="<?= Yii::getAlias('@web') . '/portadas/' . $pelicula->portada ?>" class="d-block w-100 image-carousel-cover" alt="<?= Html::encode($pelicula->titulo) ?>">
                                    <div class="carousel-caption d-none d-md-block caption-bg-blur">
                                        <h5 class="fw-bold text-warning-cinema fs-3 m-0"><?= Html::encode($pelicula->titulo) ?></h5>
                                        <p class="small text-white-50 m-0"><?= Html::encode($pelicula->anio) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="body-content container mt-5 pt-4">
        <div class="row g-4 text-center">
            <div class="col-lg-4">
                <div class="p-4 card-cinema-dark h-100 d-flex flex-column justify-content-between shadow">
                    <div>
                        <h2 class="text-warning-cinema h3 mb-3">Películas</h2>
                        <p class="text-secondary">Explora nuestro catálogo con información detallada como título, año, duración y sinopsis. Encuentra tus favoritas fácilmente.</p>
                    </div>
                    <p class="mt-4 m-0"><a class="btn btn-outline-cinema-warning w-100 py-2" href="<?= Url::to(['/pelicula/index']) ?>">Ver películas &raquo;</a></p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 card-cinema-dark h-100 d-flex flex-column justify-content-between shadow">
                    <div>
                        <h2 class="text-warning-cinema h3 mb-3">⭐ Actores</h2>
                        <p class="text-secondary">Consulta información sobre tus actores favoritos, sus biografías completas y descubre en qué películas han participado.</p>
                    </div>
                    <p class="mt-4 m-0"><a class="btn btn-outline-cinema-warning w-100 py-2" href="<?= Url::to(['/actor/index']) ?>">Ver actores &raquo;</a></p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 card-cinema-dark h-100 d-flex flex-column justify-content-between shadow">
                    <div>
                        <h2 class="text-warning-cinema h3 mb-3">Directores</h2>
                        <p class="text-secondary">Descubre a las mentes maestras detrás de cámaras. Explora las filmografías organizadas por directores destacados de la industria.</p>
                    </div>
                    <p class="mt-4 m-0"><a class="btn btn-outline-cinema-warning w-100 py-2" href="<?= Url::to(['/director/index']) ?>">Explorar &raquo;</a></p>
                </div>
            </div>
        </div>
    </div>
</div>