<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

class Registrasi extends ActiveRecord
{
    public static function tableName()
    {
        return 'registrasi';
    }

    public function rules()
    {
        return [
            [['no_registrasi', 'no_rekam_medis', 'nik', 'create_by', 'update_by'], 'integer'],
            [['nama_pasien'], 'required'],
            [['nama_pasien'], 'string', 'max' => 255],

            // tanggal_lahir harus format date (YYYY-MM-DD)
            [['tanggal_lahir'], 'date', 'format' => 'php:Y-m-d'],

            // timestamp di-handle otomatis
            [['create_time_at', 'update_time_at'], 'safe'],
            [['created_at'], 'safe'],
        ];
    }

    /**
     * Otomatis isi create_time_at & update_time_at
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'create_time_at',
                'updatedAtAttribute' => 'update_time_at',
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    /**
     * Relasi ke tabel data_form
     */
    public function getDataForms()
    {
        return $this->hasMany(DataForm::class, ['id_registrasi' => 'id_registrasi']);
    }
}
