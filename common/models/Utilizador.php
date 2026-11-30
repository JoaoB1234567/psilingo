<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "utilizador".
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $nome
 * @property string $email
 * @property string $password
 * @property string|null $creation_datetime
 * @property string|null $update_datetime
 *
 * @property ExercicioRealizado[] $exercicioRealizados
 * @property LinguaHasUtilizador[] $linguaHasUtilizadors
 * @property Lingua[] $linguas
 * @property Lingua[] $linguas0
 * @property User $user
 */
class Utilizador extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'utilizador';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'creation_datetime', 'update_datetime'], 'default', 'value' => null],
            [['user_id'], 'integer'],
            [['nome', 'email', 'password'], 'required'],
            [['creation_datetime', 'update_datetime'], 'safe'],
            [['nome'], 'string', 'max' => 45],
            [['email', 'password'], 'string', 'max' => 255],
            [['email'], 'unique'],
            [['user_id'], 'unique'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'nome' => 'Nome',
            'email' => 'Email',
            'password' => 'Password',
            'creation_datetime' => 'Creation Datetime',
            'update_datetime' => 'Update Datetime',
        ];
    }

    /**
     * Gets query for [[ExercicioRealizados]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExercicioRealizados()
    {
        return $this->hasMany(ExercicioRealizado::class, ['utilizador_id' => 'id']);
    }

    /**
     * Gets query for [[LinguaHasUtilizadors]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLinguaHasUtilizadors()
    {
        return $this->hasMany(LinguaHasUtilizador::class, ['utilizador_id' => 'id']);
    }

    /**
     * Gets query for [[Linguas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLinguas()
    {
        return $this->hasMany(Lingua::class, ['criado_por' => 'id']);
    }

    /**
     * Gets query for [[Linguas0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLinguas0()
    {
        return $this->hasMany(Lingua::class, ['id' => 'lingua_id'])->viaTable('lingua_has_utilizador', ['utilizador_id' => 'id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

}
