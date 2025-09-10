<?php

if($_SERVER["REQUEST_METHOD"]== "GET"){


    $produto = ucfirst($_GET["product_name"]);



        $quantidade = $_GET["quantidade_estoque"];

        $currencySign = "R$";

        if($_GET["currency_value"]){
        $valor =  $_GET["currency_value"];
        }
        else{
          $valor = 0;
        }
    

    $quantidadeValores = [

    "produto" => ucfirst($_GET["product_name"]),
"valor" => $_GET["currency_value"],
"quantidade" => $_GET["quantidade_estoque"],


    ];

    function calc($quantidade, $valor){
      return $quantidade * $valor;
    }

    $subsequencia = calc($quantidade, $valor);

    if (floor($valor) == $valor) {
    $subsequencia = $subsequencia . ",00";
}

   $resposta = "";

    $resposta .= $quantidadeValores["produto"]. "&nbsp". "por". "&nbsp".  $currencySign. $subsequencia. "&nbsp". "com estoque disponivel de". "&nbsp". $quantidadeValores["quantidade"]. "<br>" ;

    
    if(!is_string($produto) || $produto == ""){

      $emptyEstoque = "Digite um nome real!";
    }

    if(is_numeric($quantidade) && $quantidade >= 10 ){

      $validaResp = "Estoque disponível!";

    }

    if(is_numeric($quantidade) && $quantidade >= 1 && $quantidade <= 9){

      $validaResp = "Estoque Baixo!";

    }

   
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resposta de Envio do Formulário Quantidade-Produto</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cossette+Titre:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

  <style>

body{
      padding: 10px;
     max-width: 70vw;
     text-align: center;
     font-weight: lighter;
     background-image: linear-gradient(to left,rgba(0, 0, 0, 0.884),rgba(0, 0, 0, 0.904),rgba(0, 0, 0, 0.89),black,rgba(0, 0, 0, 0.808));
   background-size: 400% 100%;
   animation: DegradeTeste 9s alternate infinite;
    }

       @keyframes DegradeTeste{
      0%{
        background-position-x: 0%;
      }
      20%{
        background-position-x: 100%;
      }
      50%{
        background-position-x: 0%;
      }
      100%{
        background-position-x: 100%;
      }
    }
    
    div{
      margin-left: 27%;
      padding: 20px;
      justify-content: center;
      text-align: center;
      border: 2px solid gray;
    width: 280px;
     font-weight: lighter;
      margin-top: 10%;
      border-bottom-left-radius: 20px;
      font-family: "Oswald", sans-serif;
  font-optical-sizing: auto;
  font-weight: <weight>;
  font-style: normal;
     
    }

     h2{
      text-align: center;
      margin-left: 27%;
      color: gray;
    }

    @media screen and (max-width: 1220px){
      div{
        margin-left: 30%;
      }
      h2{
        margin-left: 45%;
      }
      h4{
        margin-left: 25%;
      }
    }

    @media screen and (min-width: 1100px){
      div{
        margin-left: 56%;
      }
    }

    a{
      text-decoration: none;
      color: #3a2a2ae1;
      content: "Voltar";
    }
    
     div{
      margin-left: 27%;
      padding: 20px;
      justify-content: center;
      text-align: center;
      border: 2px solid gray;
    width: 280px;
     font-weight: lighter;
      margin-top: 10%;
      border-bottom-left-radius: 20px;
      border-top-right-radius: 10px;
      border-bottom-right-radius: 5px;
      position: relative;
     
    }

     h2{
      text-align: center;
      margin-left: 27%;
      color: rgb(85, 82, 82);
    }

  
    @media screen and (max-width: 1220px){
      div{
        margin-left: 21%;
      }
      h2{
        margin-left: 45%;
      }
      h4{
        margin-left: 29%;
      }
    }

    @media screen and (max-width: 900px){
        h4{
            margin-left: 44%;
        }
    }

    @media screen and (min-width: 1100px){
      div{
        margin-left: 56%;
      }
      h2{
        margin-left: 46%;
      }
      .boxbox{
        margin-left: 17px;
        margin-top: -10px;
        position: relative;
      }
      h4{
        margin-left: 45%;
        letter-spacing: 2px;
      }
    }
    
    .box-icon{
        margin-top: 3px;
        height: 35px;
        width: 17px;
        display: flex;
        position: absolute;
   z-index: 3;
    }

    .boxbox{
        width: 40px;
        display: flex;
        border-radius: 70%;
        height: 40px;
        position: absolute;
        padding: 10px;
     margin-top: -16px;
     background-color: white;
      border: 2px solid rgb(0, 11, 37);
      z-index: 2
       
    }

    svg{
        border-radius: 48px;
        color:  #525252;
        background-color: white;
    }



  </style>

 <h2>Resultado:</h2>

 <div class="boxbox">
 <svg class="box-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box" viewBox="0 0 16 16">
  <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5 8 5.961 14.154 3.5zM15 4.239l-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464z"/>
</svg>
  </div>
 <div >

  <h3><?php echo $resposta?></h3>

 </div>

  <h4><?php echo $validaResp?> </h4>

 <a href="javascript:history.go(-1)"></a>

</body>

</html>