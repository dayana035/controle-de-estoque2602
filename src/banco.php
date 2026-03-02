<?php 
$servidor = "localhost";
$usuario = "root"; 
$senha = "";
$banco = "estoque";

//conecção com o banco de dados
try{
    //Tentativa de conexão com o banco de dados
    //codigo...
    //Classe PDO é usada para acessar vários tipos de banco de dados usando a mesma função
    //DNS DATA SOURCE NAME é a string de conexao usada para especificar o tipo de banco de dados, o host  e o nome do banco de dados
    
    $conexao = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8",$usuario, $senha);

    $conexao->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    //echo "Conexão com banco de dados estabelecida com sucesso!";

} catch(\Throwable $erro){
    //lançavel serve para qualquer tipo de erro ou exceção
    // captura de erro caso conexão falhe
    die("Erro ao conectar com o banco de dados: " . $erro->getMessage());
}
