<?php

namespace app\controllers;
use app\models\Post;
use Yii;
use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\widgets\ActiveForm;

class PostController extends Controller
{
    public function actionInicio()
    {   
        $dataProvider= Post::find()->orderBy('id')->all();
        $message="este es mi index";
        return $this->render('indexP',['mensaje'=>$message, 'posts'=>$dataProvider]);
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

    public function action(){
        //funcion para subir a la base de datos
        
    }

    public function actionEditpost($id)
    {
        // 1. Intentar encontrar el post por su ID. Si no existe, lanzar 404.
        $model = Post::findOne($id); // Usamos un helper para encontrar el modelo
        
        // 2. Procesar el formulario: Si hay datos POST y se cargan
        if ($model->load(Yii::$app->request->post())) {
            
            // 3. Intentar guardar
            if ($model->save()) {
                Yii::$app->session->setFlash('success', '¡El post ha sido actualizado exitosamente!');
                return $this->redirect(['inicio']); // Redirigir al listado
            }
        }

        // 4. Renderizar el formulario. Si es la primera carga o hay errores de validación.
        return $this->render('postEdit', [
            'model' => $model, // El modelo viene cargado con los datos existentes
        ]);
    }

    public function actionDelete($id){
        $post=Post::findOne($id);
        $post->delete();
        return $this->redirect("/post/inicio");
    }
}
