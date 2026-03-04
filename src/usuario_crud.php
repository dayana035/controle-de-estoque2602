<?php 
//usuario_crud.php

function buscarUsuario(PDO $conexao)
{

//sql é variável 
$sql= "SELECT id, nome, email FROM usuarios ORDER BY nome";

//$stmt = $querry = consulta
$consulta = $conexao->prepare($sql); //preparar consulta que veio do PDO
$consulta->execute(); //executando consulta
return $consulta->fetchALL(PDO:: FETCH_ASSOC);



}
