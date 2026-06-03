<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-login d-flex justify-content-center align-items-center mt-5">
    <div class="card login-card shadow col-md-6 col-lg-4 p-0">
        
        <div class="login-header p-3 text-center">
            <h3 class="m-0 fw-bold"><?= Html::encode($this->title) ?></h3>
            <small class="text-muted">Ingresa tus credenciales para acceder</small>
        </div>

        <div class="card-body p-4">
            <?php $form = ActiveForm::begin([
                'id' => 'login-form',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'labelOptions' => ['class' => 'form-label fw-bold login-label'],
                    'inputOptions' => ['class' => 'form-control login-input'],
                    'errorOptions' => ['class' => 'invalid-feedback'],
                ],
            ]); ?>

            <?= $form->field($model, 'username')->textInput([
                'autofocus' => true, 
                'placeholder' => 'Usuario'
            ])->label('Usuario') ?>

            <?= $form->field($model, 'password')->passwordInput([
                'placeholder' => 'Contraseña'
            ])->label('Contraseña') ?>

            <div class="mb-3">
                <?= $form->field($model, 'rememberMe')->checkbox([
                    'template' => "<div class=\"form-check\">{input} {label}</div>\n{error}",
                    'class' => 'form-check-input'
                ])->label('Recordarme') ?>
            </div>

            <div class="form-group d-grid gap-2 mt-4">
                <?= Html::submitButton('Iniciar Sesión', [
                    'class' => 'btn btn-custom-dark btn-lg fw-bold', 
                    'name' => 'login-button'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
