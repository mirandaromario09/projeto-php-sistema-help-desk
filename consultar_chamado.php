<?php require_once "validador_acesso.php" ?>




<html>
  <head>
    <meta charset="utf-8" />
    <title>App Help Desk</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <style>
      .card-consultar-chamado {
        padding: 30px 0 0 0;
        width: 100%;
        margin: 0 auto;
      }
    </style>
  </head>

  <body>

    <nav class="navbar navbar-dark bg-dark">
      <a class="navbar-brand" href="home.php">
        <img src="logo.png" width="30" height="30" class="d-inline-block align-top" alt="">
        App Help Desk
      </a>
      <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="logoff.php"><strong>SAIR</strong></a>
          </li>
        </ul>
    </nav>

    <div class="container">    
      <div class="row">

        <div class="card-consultar-chamado">
          <div class="card">
            <div class="card-header">
              Consulta de chamado  
            </div>
            
            <div class="card-body">
              
                <?php
                  $linhas = file("chamados.txt");

                  foreach ($linhas as $linha) {
                    if ($linha != "") {
                      $dados = explode("|", $linha);

                      $email = $dados[0];
                      $titulo = $dados[1];
                      $categoria = $dados[2];
                      $descricao = $dados[3];
                      $data = $dados[4];
                ?>

                <div class="card mb-3 bg-light">
                  <div class="card-body">
                    <p>Data do chamado: <?= $data ?></p>
                    <h5 class="card-title"><?= $titulo ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted"><?= $categoria ?></h6>
                    <p class="card-text"><?= $descricao ?></p>
                    
                    
                  </div>
                </div>

                <?php
                  }
                }
                ?>

              <div class="row mt-5">
                <div class="col-6">
                  <a class="btn btn-lg btn-warning btn-block" href="home.php">Voltar</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>