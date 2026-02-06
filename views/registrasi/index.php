<?php
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Data Registrasi';
?>

<div class="container mt-4">

    <h3 class="mb-3">Data Registrasi Pasien</h3>

    <!-- BUTTON CREATE -->
    <p>
        <?= Html::a(
            '➕ Tambah Registrasi',
            ['create'],
            ['class' => 'btn btn-success']
        ) ?>
    </p>

    <!-- TABEL -->
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-bordered table-striped'],
        'emptyText' => 'Belum ada data registrasi',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'id_registrasi',
                'label' => 'ID Registrasi',
            ],
            [
                'attribute' => 'nama_pasien',
                'label' => 'Nama Pasien',
            ],
            [
                'attribute' => 'no_rekam_medis',
                'label' => 'No Rekam Medis',
            ],

            [
                'label' => 'Aksi',
                'format' => 'raw',
                'value' => function ($model) {
                return
                    Html::a(
                        'Input Form',
                        ['data-form/create', 'id_registrasi' => $model->id_registrasi],
                        ['class' => 'btn btn-success btn-sm']
                    ) . ' ' .
                    Html::a(
                        'Edit',
                        ['update', 'id_registrasi' => $model->id_registrasi],
                        ['class' => 'btn btn-primary btn-sm']
                    ) . ' ' .
                    Html::a(
                        'Delete',
                        ['delete', 'id_registrasi' => $model->id_registrasi],
                        [
                            'class' => 'btn btn-danger btn-sm',
                            'data' => [
                                'confirm' => 'Yakin hapus?',
                                'method' => 'post',
                            ],
                        ]
                    );
            }
            ],
        ],
    ]); ?>

</div>