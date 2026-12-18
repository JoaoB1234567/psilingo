<?php

namespace common\models;

use Yii;

use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "lingua".
 *
 * @property int $id
 * @property int $criado_por
 * @property string $nome
 * @property string $detalhes
 * @property string|null $creation_datetime
 * @property string|null $update_datetime
 *
 * @property Utilizador $criadoPor
 * @property LinguaHasUtilizador[] $linguaHasUtilizadors
 * @property NivelHasLingua[] $nivelHasLinguas
 * @property Nivel[] $nivels
 * @property Tema[] $temas
 * @property Utilizador[] $utilizadors
 */
class Lingua extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lingua';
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
            [['criado_por', 'nome', 'detalhes'], 'required'],
            [['criado_por'], 'integer'],
            [['creation_datetime', 'update_datetime'], 'safe'],
            [['nome', 'detalhes'], 'string', 'max' => 45],
            [['criado_por'], 'exist', 'skipOnError' => true, 'targetClass' => Utilizador::class, 'targetAttribute' => ['criado_por' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'criado_por' => 'Criado Por',
            'nome' => 'Nome',
            'detalhes' => 'Detalhes',
            'creation_datetime' => 'Creation Datetime',
            'update_datetime' => 'Update Datetime',
        ];
    }

    /**
     * Gets query for [[CriadoPor]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCriadoPor()
    {
        return $this->hasOne(Utilizador::class, ['id' => 'criado_por']);
    }

    /**
     * Gets query for [[LinguaHasUtilizadors]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLinguaHasUtilizadors()
    {
        return $this->hasMany(LinguaHasUtilizador::class, ['lingua_id' => 'id']);
    }

    /**
     * Gets query for [[NivelHasLinguas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNivelHasLinguas()
    {
        return $this->hasMany(NivelHasLingua::class, ['lingua_id' => 'id']);
    }

    /**
     * Gets query for [[Nivels]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNivels()
    {
        return $this->hasMany(Nivel::class, ['id' => 'nivel_id'])->viaTable('nivel_has_lingua', ['lingua_id' => 'id']);
    }

    /**
     * Gets query for [[Temas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTemas()
    {
        return $this->hasMany(Tema::class, ['lingua_id' => 'id']);
    }

    /**
     * Gets query for [[Utilizadors]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUtilizadors()
    {
        return $this->hasMany(Utilizador::class, ['id' => 'utilizador_id'])->viaTable('lingua_has_utilizador', ['lingua_id' => 'id']);
    }

}
