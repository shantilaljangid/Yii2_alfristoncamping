<?php

namespace common\models;

use common\helpers\PlateHelper;
use Yii;
use yii\db\ActiveRecord;

/**
 * A vehicle that opens both gates without a booking: staff, emergency services, suppliers.
 *
 * @property int $id
 * @property string $plate        normalised, e.g. AB12XYZ
 * @property string $name
 * @property string $category     staff|emergency|supplier|other
 * @property string|null $valid_from  Y-m-d, empty = no start limit
 * @property string|null $valid_to    Y-m-d, empty = no end limit
 * @property bool $active
 * @property string|null $notes
 * @property int|null $created_by
 * @property string $created_at
 * @property string $updated_at
 */
class GateVehicle extends ActiveRecord
{
    const CATEGORIES = [
        'staff'     => 'Staff',
        'emergency' => 'Emergency services',
        'supplier'  => 'Supplier / contractor',
        'other'     => 'Other',
    ];

    const STATUSES = [
        'active'    => 'Active',
        'expiring'  => 'Expiring soon',
        'scheduled' => 'Scheduled',
        'expired'   => 'Expired',
        'off'       => 'Off',
    ];

    const EXPIRING_DAYS = 7;

    /**
     * Extra summary tiles on the list page. They filter the list like a status does,
     * but they are not statuses (they are not used for the Status column or its badges).
     */
    const EXTRA_FILTERS = [
        'today'  => 'Expires today',
        'nodates' => 'Always valid',
    ];

    const EXTRA_FILTER_HELP = [
        'today'  => 'Switched on, and the end date is today.',
        'nodates' => 'No start date and no end date, so it is valid at any time (includes switched-off vehicles).',
    ];

    /** Tooltip text for each status. */
    const STATUS_HELP = [
        'active'    => 'Switched on and within its valid dates.',
        'expiring'  => 'Still active, but the end date is within ' . self::EXPIRING_DAYS . ' days.',
        'scheduled' => 'Switched on, but the start date has not arrived yet.',
        'expired'   => 'Switched on, but the end date has passed. Update the date or switch it off.',
        'off'       => 'Switched off by an admin.',
    ];

    public static function tableName()
    {
        return '{{%gate_vehicle}}';
    }

    public function rules()
    {
        return [
            // filter pehle, taaki normalise ke baad khali plate "required" mein pakdi jaye
            [['plate'], 'filter', 'filter' => [PlateHelper::class, 'normalise']],
            [['plate', 'name', 'category'], 'required'],
            [['plate'], 'string', 'min' => 2, 'max' => 8,
                'tooShort' => 'Please enter a valid registration.', 'tooLong' => 'Please enter a valid registration.'],
            ['plate', 'unique', 'message' => 'This vehicle registration number already exists.'],
            [['name'], 'string', 'max' => 64],
            [['notes'], 'string', 'max' => 255],
            [['category'], 'in', 'range' => array_keys(self::CATEGORIES)],
            [['active'], 'boolean'],
            [['valid_from', 'valid_to'], 'default', 'value' => null],
            [['valid_from', 'valid_to'], 'date', 'format' => 'php:Y-m-d'],
            ['valid_to', 'compare', 'compareAttribute' => 'valid_from', 'operator' => '>=', 'type' => 'date',
                'when' => function ($m) { return !empty($m->valid_from); },
                'message' => 'End date must be on or after the start date.'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'plate'      => 'Vehicle registration',
            'name'       => 'Name / description',
            'category'   => 'Type',
            'valid_from' => 'Valid from (optional)',
            'valid_to'   => 'Valid until (optional)',
            'active'     => 'Active',
            'notes'      => 'Notes',
        ];
    }

    public function beforeSave($insert)
    {
        $now = date('Y-m-d H:i:s');
        if ($insert) {
            $this->created_at = $now;
            if (Yii::$app->has('user') && !Yii::$app->user->isGuest) {
                $this->created_by = Yii::$app->user->id;
            }
        }
        $this->updated_at = $now;
        return parent::beforeSave($insert);
    }

    public function getCategoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function getStatusKey(): string
    {
        $today = date('Y-m-d');
        $soon = date('Y-m-d', strtotime('+' . self::EXPIRING_DAYS . ' days'));

        if (!$this->active) return 'off';
        if ($this->valid_to && $this->valid_to < $today) return 'expired';
        if ($this->valid_from && $this->valid_from > $today) return 'scheduled';
        if ($this->valid_to && $this->valid_to <= $soon) return 'expiring';
        return 'active';
    }

    /** Query condition for a status. "active" includes the expiring ones. */
    public static function statusCondition(string $status): array
    {
        $today = date('Y-m-d');
        $soon = date('Y-m-d', strtotime('+' . self::EXPIRING_DAYS . ' days'));
        $live = ['and',
            ['active' => 1],
            ['or', ['valid_from' => null], ['<=', 'valid_from', $today]],
            ['or', ['valid_to' => null], ['>=', 'valid_to', $today]],
        ];

        switch ($status) {
            case 'active':    return $live;
            case 'expiring':  return ['and', $live, ['<=', 'valid_to', $soon]];
            case 'scheduled': return ['and', ['active' => 1], ['>', 'valid_from', $today]];
            case 'expired':   return ['and', ['active' => 1], ['<', 'valid_to', $today]];
            case 'off':       return ['active' => 0];
            case 'today':     return ['and', ['active' => 1], ['valid_to' => $today]];
            case 'nodates':   return ['and', ['valid_from' => null], ['valid_to' => null]];
            default:          return [];
        }
    }
}