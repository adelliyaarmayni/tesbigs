<?php

namespace app\models;

use yii\db\ActiveRecord;

class DataForm extends ActiveRecord
{
    public static function tableName()
    {
        return 'data_form';
    }

    public function rules()
    {
        return [
            [['id_registrasi'], 'required'],
            [['id_form', 'id_registrasi', 'create_by', 'update_by'], 'integer'],
            [['data'], 'safe'],
            [['is_delete'], 'boolean'],
            [['create_time_at', 'update_time_at'], 'safe'],
        ];
    }

    public function beforeSave($insert)
    {
        if ($insert) {
            $this->create_time_at = date('Y-m-d H:i:s');
            $this->is_delete = false;
        }
        $this->update_time_at = date('Y-m-d H:i:s');
        return parent::beforeSave($insert);
    }

    public function getRegistrasi()
    {
        return $this->hasOne(Registrasi::class, ['id_registrasi' => 'id_registrasi']);
    }
}
