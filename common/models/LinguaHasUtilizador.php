<?php

namespace common\models;

use Yii;

use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "lingua_has_utilizador".
 *
 * @property int $id
 * @property int $lingua_id
 * @property int $utilizador_id
 * @property string $data_inscricao
 * @property string|null $creation_datetime
 * @property string|null $update_datetime
 *
 * @property Lingua $lingua
 * @property Utilizador $utilizador
 */
class LinguaHasUtilizador extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lingua_has_utilizador';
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
            [['lingua_id', 'utilizador_id', 'data_inscricao'], 'required'],
            [['lingua_id', 'utilizador_id'], 'integer'],
            [['data_inscricao', 'creation_datetime', 'update_datetime'], 'safe'],
            [['lingua_id', 'utilizador_id'], 'unique', 'targetAttribute' => ['lingua_id', 'utilizador_id']],
            [['lingua_id'], 'exist', 'skipOnError' => true, 'targetClass' => Lingua::class, 'targetAttribute' => ['lingua_id' => 'id']],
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
            'lingua_id' => 'Lingua ID',
            'utilizador_id' => 'Utilizador ID',
            'data_inscricao' => 'Data Inscricao',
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
     * Gets query for [[Utilizador]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUtilizador()
    {
        return $this->hasOne(Utilizador::class, ['id' => 'utilizador_id']);
    }

}
