<?php

namespace common\models;

use Yii;

use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "pergunta".
 *
 * @property int $id
 * @property int $tema_id
 * @property string|null $creation_datetime
 * @property string|null $update_datetime
 *
 * @property ExercicioRealizado[] $exercicioRealizados
 * @property Resposta[] $respostas
 * @property Tema $tema
 */
class Pergunta extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pergunta';
    }

    /**
     * Preenche os timestamps no servidor; estes campos nunca vêm do formulário.
     */
    public function behaviors(): array
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'creation_datetime',
                'updatedAtAttribute' => 'update_datetime',
                'value' => static fn (): string => date('Y-m-d H:i:s'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['creation_datetime', 'update_datetime'], 'default', 'value' => null],
            [['tema_id', 'enunciado'], 'required'],
            [['tema_id'], 'integer'],
            [['enunciado'], 'string', 'max' => 255],
            [['creation_datetime', 'update_datetime'], 'safe'],
            [['tema_id'], 'exist', 'skipOnError' => true, 'targetClass' => Tema::class, 'targetAttribute' => ['tema_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tema_id' => 'Tema',
            'enunciado' => 'Enunciado',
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
        return $this->hasMany(ExercicioRealizado::class, ['pergunta_id' => 'id']);
    }

    /**
     * Gets query for [[Respostas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRespostas()
    {
        return $this->hasMany(Resposta::class, ['pergunta_id' => 'id']);
    }

    /**
     * Gets query for [[Tema]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTema()
    {
        return $this->hasOne(Tema::class, ['id' => 'tema_id']);
    }

}
