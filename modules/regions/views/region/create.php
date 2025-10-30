<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\regions\models\ItalianRegion $model */

$this->title = 'Create Italian Region';
$this->params['breadcrumbs'][] = ['label' => 'Italian Regions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="italian-region-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
