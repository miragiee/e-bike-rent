<?php

namespace app\controllers;

use app\models\Bike;
use app\models\Rental;
use app\models\RentalSearch;
use app\models\RentalStatus;
use app\models\User;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\filters\AccessControl;

/**
 * RentalController implements the CRUD actions for Rental model.
 */
class RentalController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    if (Yii::$app->user->isGuest) {
                        Yii::$app->session->setFlash('showLoginModal', true);
                        return $this->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
                    }
                    throw new ForbiddenHttpException('У вас нет доступа к этой странице.');
                },
            ],
        ];
    }


    /**
     * Lists all Rental models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new RentalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Rental model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

        if (!Yii::$app->user->identity->isAdmin() && $model->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('У вас нет прав для просмотра этой заявки.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }



    /**
     * Creates a new Rental model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($bike_id = null)
    {
        $model = new Rental();

        if (!Yii::$app->user->identity->isAdmin()) {
            $model->user_id = Yii::$app->user->id;
            $model->status_id = 1;
        }

        if ($bike_id !== null) {
            $model->bike_id = $bike_id;
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Заявка на аренду успешно создана.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'bikes' => ArrayHelper::map(Bike::find()->all(), 'id', 'name'),
            'statuses' => ArrayHelper::map(RentalStatus::find()->all(), 'id', 'status'),
            'users' => ArrayHelper::map(User::find()->all(), 'id', 'email'),
        ]);
    }

    /**
     * Updates an existing Rental model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (!Yii::$app->user->identity->isAdmin() && $model->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Вы не можете редактировать чужую заявку.');
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'bikes' => ArrayHelper::map(Bike::find()->all(), 'id', 'name'),
            'statuses' => ArrayHelper::map(RentalStatus::find()->all(), 'id', 'status'),
            'users' => ArrayHelper::map(User::find()->all(), 'id', 'email'),
        ]);
    }

    /**
     * Deletes an existing Rental model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Rental model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Rental the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Rental::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
