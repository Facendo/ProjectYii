<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Post */ // El modelo Post cargado con los datos a editar

$this->title = 'Editar Post: ' . $model->name;
// Configuración de Breadcrumbs (migas de pan) opcional
$this->params['breadcrumbs'][] = ['label' => 'Posts', 'url' => ['inicio']];
$this->params['breadcrumbs'][] = 'Editar';
?>

<div class="post-update p-6 sm:p-10 bg-white shadow-xl rounded-2xl max-w-xl mx-auto mt-8 border border-gray-100">

    <header class="text-center mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 border-b-2 border-indigo-400 inline-block pb-2">
            <?= Html::encode($this->title) ?>
        </h1>
        <p class="mt-2 text-gray-500">Modifica los detalles de tu publicación y guarda los cambios.</p>
    </header>
    
    <div class="post-form">

        <?php $form = ActiveForm::begin([
            'id' => 'post-edit-form',
            'options' => ['class' => 'space-y-6'],
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{hint}\n{error}",
                'labelOptions' => ['class' => 'block text-sm font-medium text-gray-700 mb-1'],
                'inputOptions' => ['class' => 'mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150'],
            ],
        ]); ?>

            <!-- Campo 'name' del Post -->
            <?= $form->field($model, 'name')->textInput([
                'maxlength' => true,
                'placeholder' => 'Nombre del post',
            ]) ?>

            <!-- Si tuvieras más campos, como 'contenido' o 'descripcion', los agregarías aquí: -->
            <!-- 
            -->

            <div class="form-group pt-4">
                <?= Html::submitButton('Guardar Cambios', [
                    'class' => 'w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-white font-semibold bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200',
                ]) ?>
            </div>

        <?php ActiveForm::end(); ?>

    </div>

    <footer class="mt-6 text-center">
        <?= Html::a('Cancelar y Volver al Índice', ['inicio'], ['class' => 'text-sm text-indigo-600 hover:text-indigo-800 font-medium']) ?>
    </footer>

</div>
