<?php

namespace app\widgets;

use \yii\bootstrap5\Widget;
class CarouselWidget extends Widget {

    public function init() {
        parent::init();
    }

    public function run() {
       return $this->render('carousel-content');
    }
}
