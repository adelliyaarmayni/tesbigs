<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DataForm $model */
/** @var app\models\Registrasi $registrasi */

$this->title = 'Input Data Form';
$this->params['breadcrumbs'][] = [
    'label' => 'Data Registrasi',
    'url' => ['registrasi/index']
];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="data-form-create">

    <h3><?= Html::encode($this->title) ?></h3>

    <div class="alert alert-info">
        <strong>Nama Pasien:</strong> <?= Html::encode($registrasi->nama_pasien) ?><br>
        <strong>No Rekam Medis:</strong> <?= Html::encode($registrasi->no_rekam_medis) ?>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
