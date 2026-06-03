<?php

use yii\helpers\Html;

// No hay datos todavía
$actores = [];

$this->title = 'Actors';
?>

<div class="container">
    <h2>Actors</h2>

    <?= Html::a('Create Actor', ['create'], ['class' => 'btn btn-success mb-3']) ?>

    <p>Showing 0 items.</p>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Idactor</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Biografía</th>
                    <th>Acciones</th>
                </tr>

                <!-- Filtros -->
                <tr>
                    <th></th>
                    <th><input type="text" class="form-control"></th>
                    <th><input type="text" class="form-control"></th>
                    <th><input type="text" class="form-control"></th>
                    <th><input type="text" class="form-control"></th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($actores)): ?>
                    <tr>
                        <td colspan="6" class="text-center">No hay datos</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($actores as $i => $actor): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= $actor['idactor'] ?></td>
                            <td><?= $actor['nombres'] ?></td>
                            <td><?= $actor['apellidos'] ?></td>
                            <td><?= $actor['biografia'] ?></td>
                            <td>
                                <?= Html::a('👁', ['view', 'id' => $actor['idactor']], ['class' => 'btn btn-sm btn-primary']) ?>
                                <?= Html::a('✏', ['update', 'id' => $actor['idactor']], ['class' => 'btn btn-sm btn-warning']) ?>
                                <?= Html::a('🗑', ['delete', 'id' => $actor['idactor']], [
                                    'class' => 'btn btn-sm btn-danger',
                                    'data' => [
                                        'confirm' => '¿Estás seguro?',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>