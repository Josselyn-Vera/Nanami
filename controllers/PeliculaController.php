<?php

namespace app\controllers;
use Yii;
use app\models\Pelicula;
use app\models\PeliculaSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * PeliculaController implements the CRUD actions for Pelicula model.
 */
class PeliculaController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    [
                        // REGLA 1: Si su rol en la BD dice 'user', actúa como operador (Ver y Crear)
                        'allow' => true,
                        'actions' => ['index', 'view','create'],
                        'roles' => ['@'],
                        'matchCallback' => function($rule, $action) {
                            return (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'user');
                        }
                    ],
                    [
                        // REGLA 2: El Admin sigue teniendo el control total de todo
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update', 'delete'],
                        'roles' => ['@'],
                        'matchCallback' => function($rule, $action) {
                            return (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin');
                        }
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }
    /**
     * Lists all Pelicula models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PeliculaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Pelicula model.
     * @param int $idpelicula Idpelicula
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($idpelicula)
    {
        return $this->render('view', [
            'model' => $this->findModel($idpelicula),
        ]);
    }

    /**
     * Creates a new Pelicula model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
         $model = new Pelicula();
        $message = '';

    if ($this->request->isPost) {
        $transaction = Yii::$app->db->beginTransaction();

        try {

            if ($model->load($this->request->post())) {

            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if ($model->save() && (!$model->imageFile || $model->upload())) {

                $transaction->commit();

                return $this->redirect([
                    'view',
                    'idpelicula' => $model->idpelicula
                ]);

            }
            else {
                $message = 'Error al cargar la portada';
                $transaction->rollback();
            }
            }
        } catch (\Exception $e) {

            $transaction->rollBack();
            $message = 'Error al guardar la pelicula';
        }

    } else {

        $model->loadDefaultValues();
    }

    return $this->render('create', [
        'model' => $model,
        'message' => $message,
    ]);
    }

    /**
     * Updates an existing Pelicula model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $idpelicula Idpelicula
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($idpelicula)
    {
        $model = $this->findModel($idpelicula);
        $message = '';

    if ($this->request->isPost && $model->load($this->request->post())) {
        $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

        if ($model->save() && (!$model->imageFile || $model->upload())) {
            return $this->redirect(['view', 'idpelicula' => $model->idpelicula]);
        } else {
            $message = 'Error al guardar la pelicula';
        }
    }

    return $this->render('update', [
        'model' => $model,
        'message' => $message,
    ]);
    }

    /**
     * Deletes an existing Pelicula model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $idpelicula Idpelicula
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($idpelicula)
    {
        $model = $this->findModel($idpelicula);
        $model->deletePortada();
        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Pelicula model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $idpelicula Idpelicula
     * @return Pelicula the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($idpelicula)
    {
        if (($model = Pelicula::findOne(['idpelicula' => $idpelicula])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
