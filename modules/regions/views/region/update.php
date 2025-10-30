<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\regions\models\ItalianRegion $model */

$this->title = 'Update Italian Region: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Italian Regions', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="italian-region-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
