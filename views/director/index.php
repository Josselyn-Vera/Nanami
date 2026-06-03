<?php

use app\models\Director;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\DirectorSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Catálogo de Directores');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="director-index container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3 header-cinema">
        <h1 class="display-5 fw-bold text-gradient"><?= Html::encode($this->title) ?></h1>
        <p class="m-0">
            <?= Html::a('<i class="bi bi-plus-circle"></i> ' . Yii::t('app', 'Agregar Director'), ['create'], ['class' => 'btn btn-cinema btn-lg shadow-sm']) ?>
        </p>
    </div>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <div class="w-100 mb-4">
        <div class="bg-light p-3 rounded-3 border-start border-4 border-danger shadow-sm">
            <span class="fw-bold text-dark">🔍 Filtros de búsqueda:</span> 
            <span class="text-muted">Escribe en las casillas inferiores de la tabla y presiona <strong>Enter</strong> para buscar.</span>
        </div>
    </div>

    <div class="card shadow-lg border-0 round-card">
        <div class="card-body p-0 overflow-hidden">
            
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-hover table-striped align-middle mb-0 custom-table'],
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'contentOptions' => ['class' => 'text-center fw-bold text-muted', 'style' => 'width: 60px;'],
                    ],
                    // 🌟 Se quitó 'iddirector' para que no salga doble número al inicio
                    [
                        'attribute' => 'nombre',
                        'contentOptions' => ['class' => 'fw-bold text-dark'],
                    ],
                    [
                        'attribute' => 'apellido',
                        'contentOptions' => ['class' => 'fw-bold text-dark'],
                    ],
                    [
                        'attribute' => 'fecha_nacimiento',
                        'headerOptions' => ['class' => 'text-center', 'style' => 'width: 180px;'],
                        'contentOptions' => ['class' => 'text-center text-muted'],
                    ],
                    [
                        'class' => ActionColumn::className(),
                        'header' => 'Acciones',
                        'headerOptions' => ['class' => 'text-center', 'style' => 'width: 130px;'],
                        'contentOptions' => ['class' => 'text-center action-buttons-cell'],
                        'urlCreator' => function ($action, Director $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'iddirector' => $model->iddirector]);
                        },
                        // 🔒 RESTRICCIÓN DE SEGURIDAD POR ROL
                        'visibleButtons' => [
                            'update' => (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin'),
                            'delete' => (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin'),
                        ]
                    ],
                ],
            ]); ?>

        </div>
    </div>

    <?php Pjax::end(); ?>

</div>