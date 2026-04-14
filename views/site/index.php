<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'My Yii Application';

?>
<div class="d-flex flex-column align-items-center gap-3">
    <h1 class="">"Культурный водитель"</h1>
    <?php echo Html::img('@web/images/fu.jpg', ['class' => 'card', 'width' => '400px',]); ?>
    <h3>Оставьте заявление на наруштиеля онлайн! </h3>
</div>
