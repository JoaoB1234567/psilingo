<?php

namespace common\models;

use Yii;

use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "exercicio_realizado".
 *
 * @property int $id
 * @property int $resposta_id
 * @property int $utilizador_id
 * @property int $pergunta_id
 * @property string|null $data_realizacao
 * @property string|null $creation_datetime
 * @property string|null $update_datetime
 *
 * @property Pergunta $pergunta
 * @property Resposta $resposta
 * @property Utilizador $utilizador
 */
class ExercicioRealizado extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exercicio_realizado';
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
            [['data_realizacao', 'creation_datetime', 'update_datetime'], 'default', 'value' => null],
            [['resposta_id', 'utilizador_id', 'pergunta_id'], 'required'],
            [['resposta_id', 'utilizador_id', 'pergunta_id'], 'integer'],
            [['data_realizacao', 'creation_datetime', 'update_datetime'], 'safe'],
            [['pergunta_id'], 'exist', 'skipOnError' => true, 'targetClass' => Pergunta::class, 'targetAttribute' => ['pergunta_id' => 'id']],
            [['resposta_id'], 'exist', 'skipOnError' => true, 'targetClass' => Resposta::class, 'targetAttribute' => ['resposta_id' => 'id']],
            [['utilizador_id'], 'exist', 'skipOnError' => true, 'targetClass' => Utilizador::class, 'targetAttribute' => ['utilizador_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'resposta_id' => 'Resposta ID',
            'utilizador_id' => 'Utilizador ID',
            'pergunta_id' => 'Pergunta ID',
            'data_realizacao' => 'Data Realizacao',
            'creation_datetime' => 'Creation Datetime',
            'update_datetime' => 'Update Datetime',
        ];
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

    /**
     * Gets query for [[Resposta]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResposta()
    {
        return $this->hasOne(Resposta::class, ['id' => 'resposta_id']);
    }

    /**
     * Gets query for [[Utilizador]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUtilizador()
    {
        return $this->hasOne(Utilizador::class, ['id' => 'utilizador_id']);
    }

}
