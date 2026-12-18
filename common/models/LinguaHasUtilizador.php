<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "lingua_has_utilizador".
 *
 * @property int $id
 * @property int $lingua_id
 * @property int $utilizador_id
 * @property int|null $nivel_id
 * @property string $data_inscricao
 * @property int|null $teste_score
 * @property int|null $teste_total
 * @property bool|null $teste_apto
 * @property string|null $teste_realizado_em
 * @property string|null $creation_datetime
 * @property string|null $update_datetime
 *
 * @property Lingua $lingua
 * @property Nivel $nivel
 * @property Utilizador $utilizador
 */
class LinguaHasUtilizador extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'lingua_has_utilizador';
    }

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

    public function rules()
    {
        return [
            [['creation_datetime', 'update_datetime', 'nivel_id', 'teste_score', 'teste_total', 'teste_apto', 'teste_realizado_em'], 'default', 'value' => null],
            [['lingua_id', 'utilizador_id', 'data_inscricao'], 'required'],
            [['lingua_id', 'utilizador_id', 'nivel_id', 'teste_score', 'teste_total'], 'integer'],
            [['teste_apto'], 'boolean'],
            [['data_inscricao', 'teste_realizado_em', 'creation_datetime', 'update_datetime'], 'safe'],
            [['lingua_id', 'utilizador_id'], 'unique', 'targetAttribute' => ['lingua_id', 'utilizador_id']],
            [['lingua_id'], 'exist', 'skipOnError' => true, 'targetClass' => Lingua::class, 'targetAttribute' => ['lingua_id' => 'id']],
            [['utilizador_id'], 'exist', 'skipOnError' => true, 'targetClass' => Utilizador::class, 'targetAttribute' => ['utilizador_id' => 'id']],
            [['nivel_id'], 'exist', 'skipOnError' => true, 'targetClass' => Nivel::class, 'targetAttribute' => ['nivel_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'lingua_id' => 'Língua',
            'utilizador_id' => 'Utilizador',
            'nivel_id' => 'Nível',
            'data_inscricao' => 'Data de inscrição',
            'teste_score' => 'Pontuação do teste',
            'teste_total' => 'Total do teste',
            'teste_apto' => 'Apto',
            'teste_realizado_em' => 'Teste realizado em',
            'creation_datetime' => 'Creation Datetime',
            'update_datetime' => 'Update Datetime',
        ];
    }

    public function getLingua()
    {
        return $this->hasOne(Lingua::class, ['id' => 'lingua_id']);
    }

    public function getNivel()
    {
        return $this->hasOne(Nivel::class, ['id' => 'nivel_id']);
    }

    public function getUtilizador()
    {
        return $this->hasOne(Utilizador::class, ['id' => 'utilizador_id']);
    }
}
