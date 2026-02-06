<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="registrasi-form">

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'no_registrasi')->textInput() ?>

<?= $form->field($model, 'no_rekam_medis')->textInput() ?>

<?= $form->field($model, 'nama_pasien')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'tanggal_lahir')->input('date') ?>

<?= $form->field($model, 'nik')->textInput(['maxlength' => true]) ?>

<div class="form-group mt-3">
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

</div>
