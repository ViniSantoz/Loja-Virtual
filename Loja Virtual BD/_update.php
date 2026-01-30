<?php
 include_once("_conexao.php");

 if($_POST["tabela"] == 'atleta'){
      editaAtleta($_POST["input_numero"], $_POST["input_nome"], $_POST["input_sexo"]);
      header("Location: /StoneRun/web/AtletaSelect.php");
 }

 if($_POST["tabela"] == 'inscricao'){
      editaInscricao($_POST["input_numero"], $_POST["input_status"], $_POST["input_atleta"], $_POST["input_trajeto"], $_POST["input_tempo"] );
      header("Location: /StoneRun/web/InscricaoSelect.php");
 }

# -------------------------------------------
function editaAtleta($par_numero, $par_nome, $par_sexo){
  $conexao = conectaBD();

  $dados= "UPDATE  atleta
           SET    nome = '{$par_nome}',
                  sexo = '{$par_sexo}'
           WHERE  numero = {$par_numero}";

  echo $dados;

   mysqli_query($conexao, $dados) or die(mysqli_error());

   echo "Editado com Sucesso!";

   desconectaBD($conexao);
 }

# -------------------------------------------
function editaInscricao($par_numero, $par_status, $par_atleta, $par_trajeto, $par_tempo){
  $conexao = conectaBD();

  $dados= "UPDATE  inscricao
           SET    status = '{$par_status}',
                  fk_atleta= '{$par_atleta}',
                  fk_trajeto= '{$par_trajeto}',
                  tempo_final= '{$par_tempo}'
           WHERE  numero = {$par_numero}";


  echo $dados;

   mysqli_query($conexao, $dados) or die(mysqli_error());

   echo "Editado com Sucesso!";

   desconectaBD($conexao);
 }

 ?>
