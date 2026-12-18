<?php

namespace common\models;

use Yii;

use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "resposta".
 *
 * @property int $id
 * @property int $pergunta_id
 * @property string $resposta
 * @property string|null $creation_datetime
 * @property string|null $update_datetime
 *
 * @property ExercicioRealizado[] $exercicioRealizados
 * @property Pergunta $pergunta
 */
class Resposta extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'resposta';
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
            [['pergunta_id', 'resposta'], 'required'],
            [['pergunta_id'], 'integer'],
            [['creation_datetime', 'update_datetime'], 'safe'],
            [['resposta'], 'string', 'max' => 45],
            [['pergunta_id'], 'exist', 'skipOnError' => true, 'targetClass' => Pergunta::class, 'targetAttribute' => ['pergunta_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pergunta_id' => 'Pergunta ID',
            'resposta' => 'Resposta',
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
        return $this->hasMany(ExercicioRealizado::class, ['resposta_id' => 'id']);
    }

    /**
     * Gets query for [[Pergunta]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPergunta()
    {
        return $this->hasOne(Pergunta::class, ['id' => 'pergunta_id']);
    }

}
