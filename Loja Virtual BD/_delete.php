<?php
 include_once("_conexao.php");

 // obtendo valor de um PARÂMETRO
 $get1 = (string)filter_input(INPUT_GET, "tabela");
 $get2 = filter_input(INPUT_GET, "var_pk");

 if($get1 == 'Cliente'){
  excluirAtleta($get2);
  header("Location: /StoneRun/web/AtletaSelect.php");
}

if($get1 == 'Pedido'){
    excluirInscricao($get2);
    header("Location: /StoneRun/web/InscricaoSelect.php");
 }


# ---------------------------------
function excluirAtleta($par_pk){
 $conexao = conectaBD();

 $dados= "DELETE FROM atleta
          WHERE  numero = '{$par_pk}'";

 mysqli_query($conexao,$dados) or die(mysqli_error());

 echo "Excluído com Sucesso!";

 desconectaBD($conexao);
}

# ---------------------------------
 function excluirInscricao($par_pk){
   $conexao = conectaBD();

   $dados= "DELETE FROM inscricao
            WHERE  numero = '{$par_pk}'";

   mysqli_query($conexao,$dados) or die(mysqli_error());

   echo "Excluído com Sucesso!";

   desconectaBD($conexao);
 }
 
?>
