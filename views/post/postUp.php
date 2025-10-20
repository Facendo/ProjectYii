<?php
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\Post $model */

?>


<?php $form = ActiveForm::begin(['id' => 'Post']); ?>

                    <?= $form->field($model, 'name')->textInput(['autofocus' => true]) ?>

                    <div class="form-group">
                        <?= Html::submitButton('Submit', ['class' => 'btn btn-primary', 'name' => 'contact-button']) ?>
                    </div>

                <?php ActiveForm::end(); 
?>