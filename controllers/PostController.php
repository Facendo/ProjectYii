<?php


namespace app\controllers;
use app\models\Post;
use Yii;
use yii\web\Controller;

class PostController extends Controller
{
    public function actionInicio()
    {
        $message="este es mi index";
        return $this->render('indexP',['mensaje'=>$message]);
    }

    public function actionFormulario()
    {
        $model = new Post();

        // 1. Cargar los datos y validar el modelo
        if ($model->load(Yii::$app->request->post())) {
            
            // 2. Intentar guardar y verificar el resultado
            if ($model->save()) {
                
                // 3. El guardado fue exitoso: la ID ya está disponible.
                Yii::$app->session->setFlash('success', '¡El post ha sido guardado exitosamente!');
                
                // 4. Redirigir a la acción con la ID del nuevo post
                return $this->redirect(['/post/inicio', 'id' => $model->id]);
            }
            // Si $model->save() falló (validación), la ejecución continúa, 
            // y los errores se mostrarán en la vista renderizada abajo.
        }
        
        // 5. Renderizar la vista (primera carga o si falló el guardado/validación)
        return $this->render('postUp', [
            'model' => $model,
        ]);
    }

    public function actionPost(){
        //funcion para subir a la base de datos
        
    }

}
