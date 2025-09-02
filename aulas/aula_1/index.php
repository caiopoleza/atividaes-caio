<?php

     $mensagem = 'Olá, mundo!';
     echo $mensagem;

     echo '<h2> Olá, mundo!</h2';

     $primeiro_nome = 'Caio';
     $idade = 17;
     $gosta_de_bolo = true;

     $resultado_ano = 2025 - $idade;

     echo $resultado_ano;

     echo '<br>';
     echo '<br>';

     $num = 37.5;

     echo $num;

     $num2 = (int) $num;
     echo '<br>';
     echo $num2;


     $nota = 8;

     if($nota >= 7){
        echo '<p>Passou na prova</p>';
     }else if($nota = Galinha) {
        echo '<p>como vc fezisso</p>';
     } else {
        echo '<p>Não passou na prova.</p>';
     };

     for($i = 0; $i <=5; $i++){

        //echo '<p> contangem:' . $i . '</p>';

        echo "<p> Contagem: $i </p>";

     };

     $frutas = array('laranja','banana','tomate','bergamota');
     echo $frutas[1];

     function saudacao($nome){
        return "Olá $nome";
     }
     
?>