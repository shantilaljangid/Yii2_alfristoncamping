<?php

namespace common\models;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Yii;
use yii\base\Model;

class ExcelForm extends Model {

    public $start_spreadsheet;
    public $end_spreadsheet;
    public function rules()
    {
        return [

            [['start_spreadsheet', 'end_spreadsheet'], 'required'],
            [['start_spreadsheet', 'end_spreadsheet'], 'date', 'format' => 'yyyy-MM-dd'],
            ['end_spreadsheet', 'compare', 'compareAttribute' => 'start_spreadsheet', 'operator' => '>=']
        ];
    }
    public function loadSpreadsheet()
    {
        $reader = IOFactory::createReader('Xlsx');
        return $reader->load(Yii::getAlias("@app") . '/web/excel/test.xlsx');

    }

}