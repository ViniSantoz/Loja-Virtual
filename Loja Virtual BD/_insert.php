<?php
 include_once("_conexao.php");

 if($_POST["tabela"] == 'atleta'){
     CadastraAtleta($_POST["input_numero"], $_POST["input_nome"], $_POST["input_sexo"]);
     header("Location: /StoneRun/web/AtletaSelect.php");
}

 if($_POST["tabela"] == 'inscricao'){
      CadastraInscricao($_POST["input_numero"], $_POST["input_status"], $_POST["input_atleta"], $_POST["input_trajeto"], $_POST["input_tempo"]);
      header("Location: /StoneRun/web/InscricaoSelect.php");
 }

 # -----------------------------------------------------------------------
function cadastraAtleta($par_numero, $par_nome, $par_sexo){
     $conexao = conectaBD();

     $sql= "INSERT INTO atleta(numero, nome, sexo) VALUES ({$par_numero},'{$par_nome}','{$par_sexo}')";
     mysqli_query($conexao, $sql) or die(mysqli_error());

     desconectaBD($conexao);
 }

# -----------------------------------------------------------------------
function cadastraInscricao($par_numero, $par_status, $par_atleta, $par_trajeto, $par_tempo){
      $conexao = conectaBD();

      $sql= "INSERT INTO inscricao(numero, status, fk_atleta, fk_trajeto, tempo_final) VALUES ({$par_numero},'{$par_status}','{$par_atleta}','{$par_trajeto}','{$par_tempo}')";
      echo $sql;
      mysqli_query($conexao, $sql) or die(mysqli_error());

      desconectaBD($conexao);
  }

?>
