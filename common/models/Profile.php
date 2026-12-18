<?php
namespace common\models;
use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Profile extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%profile}}';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => false, // Поля created_at у нас нет
                'updatedAtAttribute' => 'updated_at',
            ],
        ];
    }

    public function rules()
    {
        return [
            [['first_name', 'last_name'], 'string', 'max' => 100],
            [['phone'], 'string', 'max' => 20],
            [['avatar'], 'string', 'max' => 255],
            [['bio'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'first_name' => 'Nome',
            'last_name' => 'Apelido',
            'phone' => 'Numero',
            'bio' => 'About',
        ];
    }

    // Связь с пользователем
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}