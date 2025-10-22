<?php

/** @var yii\web\View $this 
 * @var string mensaje;
*/
$this->title="Inicio";
use yii\bootstrap5\Html;
use yii\captcha\Captcha;
?>
<link rel="stylesheet" href="../../web/css/site.css">


<h2><?= $mensaje?></h2>

<div class=container>

    <div>
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Recusandae, omnis autem, perspiciatis delectus libero ipsam officia minima iste ullam, dicta accusamus expedita aliquid animi quo odit facilis ipsum voluptatum suscipit.
    </div>
    <div class=btn>
        <a href="/post/formulario" class="txt_btn">Create a Post</a>
    </div>
</div>
</br>
<div class=container>
    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Vero tenetur blanditiis cum distinctio facere, vel voluptates amet reprehenderit perferendis repellendus, et maxime culpa officia, exercitationem voluptas. Impedit, eligendi? Tenetur, ipsum?

</div>



<div class=container>

    <?php
        if(!empty($posts)){
            echo "<h1>Posts</h1>";
            echo "<ul>";
                foreach($posts as $post){
                    echo "<li>";
                        echo "<div class=containerPost>";
                            echo "<h2>Nombre= ".$post->name."</h2>";
                                echo "<div class=btn_edit>";
                                    echo "<a href='/post/editpost?id=".$post->id."' class='txt_btn'>Editar ".$post->name."</a>";
                                echo "</div>";
                                echo "<div class=btn_delete>";
                                    echo "<a href='/post/delete?id=".$post->id."' class='txt_btn'>Eliminar ".$post->name."</a>";
                                echo "</div>";
                        echo "</div>";
                    echo "</li>";
                }
            echo "</ul>";
        }
        else{
            echo "<h3> No hay Post en la base de datos </h3>";
        }
    ?>

</div>

