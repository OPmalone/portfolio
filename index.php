<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Olá!</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top nav-outline-secondary custom-nav">
    <div class="container-fluid">

        <a class="navbar-brand" href="#home"><i class="bi bi-award"></i></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav ms-auto">
                <a class="nav-link btn btn-sm btn-outline-secondary" href="#home">Home</a>
                <a class="nav-link btn btn-sm btn-outline-secondary" href="#sobre">Sobre mim</a>
                <a class="nav-link btn btn-sm btn-outline-secondary" href="#projetos">Projetos</a>
            </div>
        </div>
    </div>
    </nav>

    <!-- home -->

    <section id="home" style="padding-top: 80px"></section>
    
    <div class="container">
        <div class="row">
            <div class="col">
                <h1>Pedro Malone</h1>
                <p>Desenvolvedor Web | PHP • Python • MySQL • Java • C</p>
                <p>Transformo ideias em soluções digitais</p>

                <br>

                <a href="https://github.com/OPmalone" class="btn btn-primary"><i class="bi bi-github"></i></a>
                <a href="https://www.linkedin.com/in/pedro-malone/" class="btn btn-primary"><i class="bi bi-linkedin"></i></a>
                <a href="#" class="btn btn-primary"><i class="bi bi-file-earmark-break"></i></a>
            </div>

            <div class="col">
                <img src="img/gato.jpg" alt="" class="rounded float-end" style="width: 500px;">
            </div>
        </div>
    </div>

    <!-- linha -->

    <div class="container border-bottom p-5"></div>

    <br>
    <!-- sobre mim -->

    <section id="sobre" style="padding-top: 80px"></section>

    <div class="container">
        <div class="container text-center">

            <h1>Sobre mim</h1>
            <br>
            <p>Olá, sou o Pedro tenho 19 anos e sou um estudante de Engenharia de Software, apaixonado por tecnologia. 
                Desenvolvedor em formação com foco em back-end e sistemas web. Tenho experiência com PHP, Python, MySQL, Java e POO, 
                buscando a minha primeira oportunidade na área para evoluir profissionalmente e entregar soluções bem estruturadas. </p>
            
            <p>Além do desenvolvimento, sou entusiasta de jogos eletrônicos e adoro explorar novas tecnologias.
        </div>
    </div>

    <!-- linha -->

    <div class="container border-bottom p-5"></div>

    <!-- Projetos -->

    <section id="projetos" style="padding-top: 80px"></section>
    
    <div class="container">
        <div class="text-center">
            <h1>Projetos</h1>
        </div>

        <br>

        <div class="container text-center">

            <div class="row align-items-start">

                <div class="col">
                    <h2>Login simples</h2>
                    <p>PHP • MySQL • HTML</p>
                    <a href="https://github.com/OPmalone/Site" class="btn btn-primary"><i class="bi bi-door-open"></i></a>
                </div>
                
                <div class="col">
                    <h2>Projeto 2</h2>
                    <p>Linguagens usadas</p>
                    <a href="" class="btn btn-primary"><i class="bi bi-arrow-clockwise"></i></i></a>
                </div>

                <div class="col">
                    <h2>Projeto 3</h2>
                    <p>Linguagens usadas</p>
                    <a href="" class="btn btn-primary"><i class="bi bi-arrow-clockwise"></i></i></a>
                </div>

            </div>

        </div>

    </div>

    <!-- linha -->

    <div class="container border-bottom p-5"></div>

    <!-- O que estou aprendendo agora -->

    <section id="aprendendo" style="padding-top: 80px"></section>

    <div class="container">

        <div class=" container text-center">
            
            <h2>O que estou aprendendo agora ✏️</h2>

            <br>

            <p>Atualmente estou estudando PHP, Python, MySQL, Java e POO. Em PHP, estava estudando autoload e MVC. Apenas o inicio do assunto.
                Python estou focando em lógica de programação, estruturas de dados e POO. Java estou aprendendo o básico da linguagem com um
                curso na Udemy. MySQL estou estudando comandos básicos e intermediários para manipulação de bancos de dados. Com tudo isso deixei
                C de lado por enquanto, mas pretendo voltar a estudar em breve.
            </p>

        </div>

    </div>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>

<?php

    