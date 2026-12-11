<?php

namespace common\models;

use Yii;

use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "tema".
 *
 * @property int $id
 * @property int $lingua_id
 * @property int $nivel_id
 * @property string $nome
 * @property string|null $creation_datetime
 * @property string|null $update_datetime
 *
 * @property Lingua $lingua
 * @property Nivel $nivel
 * @property Pergunta[] $perguntas
 */
class Tema extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tema';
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
            [['lingua_id', 'nivel_id', 'nome'], 'required'],
            [['lingua_id', 'nivel_id'], 'integer'],
            [['creation_datetime', 'update_datetime'], 'safe'],
            [['nome'], 'string', 'max' => 45],
            [['lingua_id'], 'exist', 'skipOnError' => true, 'targetClass' => Lingua::class, 'targetAttribute' => ['lingua_id' => 'id']],
            [['nivel_id'], 'exist', 'skipOnError' => true, 'targetClass' => Nivel::class, 'targetAttribute' => ['nivel_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'lingua_id' => 'Lingua ID',
            'nivel_id' => 'Nivel ID',
            'nome' => 'Nome',
            'creation_datetime' => 'Creation Datetime',
            'update_datetime' => 'Update Datetime',
        ];
    }

    /**
     * Gets query for [[Lingua]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLingua()
    {
        return $this->hasOne(Lingua::class, ['id' => 'lingua_id']);
    }

    /**
     * Gets query for [[Nivel]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNivel()
    {
        return $this->hasOne(Nivel::class, ['id' => 'nivel_id']);
    }

    /**
     * Gets query for [[Perguntas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPerguntas()
    {
        return $this->hasMany(Pergunta::class, ['tema_id' => 'id']);
    }

}
