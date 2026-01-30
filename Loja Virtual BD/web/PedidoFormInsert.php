<!DOCTYPE HTML>
<HTML>
<meta charset="utf-8"/>
<BODY>
   <?php
      $get1 = filter_input(INPUT_GET, "var_pk");
      $get2 = filter_input(INPUT_GET, "var_nome");
      $get3 = filter_input(INPUT_GET, "var_cpf");
      $get4 = filter_input(INPUT_GET, "var_endereco");
      $get5 = filter_input(INPUT_GET, "var_email");
   ?>

   <b><font color="#0000FF">Altera Carrinho</font></b>
      </br> </br>

    <form action="../_update.php" method="post">

    <input type=hidden name=tabela value="Pedido">

     <b> ID:</b> <input type="text" name="input_numero" size="3" value="<?php echo $get1?>" readonly>
       </br></br>

     <b> Descricao:</b> <input type="text" name="input_nome" size="50" value="<?php echo $get2?>">
       </br></br>

     <b> Valor:</b> <input type="text" name="input_cpf" size="11" value= "<?php echo $get3?>">
       </br></br>

    <input type="reset" value="Reset">   <input type="submit" value="Cadastrar">

   </form>

</BODY>
</HTML>