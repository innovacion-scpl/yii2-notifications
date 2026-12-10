<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\grid\GridView;
use yii\helpers\StringHelper;
use kartik\dialog\Dialog;
use webzop\notifications\AdminAsset;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\CentroCostoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Tipos de notificación';
$this->params['breadcrumbs'][] = $this->title;

AdminAsset::register($this);
echo Dialog::widget(['overrideYiiConfirm' => true]);

?>
<div class="tipo-notificacion-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Cargar nuevo', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'subject',
                'label' => "Notificación (asunto)"
            ],
            [
                'attribute' => 'content',
                'label' => "Contenido",
                'format' => 'raw',
                'contentOptions' => ['class' => 'col-contenido'],
                'value' => function ($model) {
                    $corto = StringHelper::truncate($model->content, 72);
                    if ($corto === $model->content) {
                        return Html::encode($model->content);
                    }
                    return Html::tag('div',
                        Html::tag('span', Html::encode($corto), ['class' => 'contenido-corto']) .
                        Html::tag('span', Html::encode($model->content), ['class' => 'contenido-completo']),
                        ['class' => 'contenido-toggle', 'title' => 'Click para ver/ocultar el contenido completo']
                    );
                }
            ],
            'view',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update} {delete}'
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
