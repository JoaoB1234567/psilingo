<?php

namespace common\models;

use Yii;

use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "nivel".
 *
 * @property int $id
 * @property string $nivel
 * @property string|null $creation_datetime
 * @property string|null $update_datetime
 *
 * @property Lingua[] $linguas
 * @property NivelHasLingua[] $nivelHasLinguas
 * @property Tema[] $temas
 */
class Nivel extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'nivel';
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
            [['nivel'], 'required'],
            [['creation_datetime', 'update_datetime'], 'safe'],
            [['nivel'], 'string', 'max' => 45],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nivel' => 'Nivel',
            'creation_datetime' => 'Creation Datetime',
            'update_datetime' => 'Update Datetime',
        ];
    }

    /**
     * Gets query for [[Linguas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLinguas()
    {
        return $this->hasMany(Lingua::class, ['id' => 'lingua_id'])->viaTable('nivel_has_lingua', ['nivel_id' => 'id']);
    }

    /**
     * Gets query for [[NivelHasLinguas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNivelHasLinguas()
    {
        return $this->hasMany(NivelHasLingua::class, ['nivel_id' => 'id']);
    }

    /**
     * Gets query for [[Temas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTemas()
    {
        return $this->hasMany(Tema::class, ['nivel_id' => 'id']);
    }

}
