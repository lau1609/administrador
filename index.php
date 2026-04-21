<!DOCTYPE HTML>
<html lang="es" prefix="og: https://ogp.me/ns#">
    <head>
        <meta property="og:url" content="" >
        <meta property="og:type" content="website" >
        <meta property="og:title" content="" >
        <meta property="og:description" content="" >
        <meta property="og:image" content="" >
        <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
        
        <?php include_once("phpAssets/head.php"); ?>
        
        <title>Atlas Turístico</title>
        <script src="_includes/_js/main.js"></script>

    </head>
    <body>
    <?php
        ?>
    <?php include_once("phpAssets/analytics.php"); ?>
    <?php include_once("phpAssets/header.php"); ?>
    <div id="sesion">
        <div class="backCH"></div>
        <div class="contSesion">
            <div class="blurBack"></div>
            <div class="blurBack2"></div>
            <div class="contForm">
                <div class="part1">
                    <h3></h3>
                   <!-- <img width="50px" src="_images/_svg/contra.svg" alt=""> -->
                   <svg width="50px" style="margin-bottom: 30px;" fill="#261f1d" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Password"> <path d="M391,233.9478H121a45.1323,45.1323,0,0,0-45,45v162a45.1323,45.1323,0,0,0,45,45H391a45.1323,45.1323,0,0,0,45-45v-162A45.1323,45.1323,0,0,0,391,233.9478ZM184.123,369.3794a9.8954,9.8954,0,1,1-9.8964,17.1387l-16.33-9.4287v18.8593a9.8965,9.8965,0,0,1-19.793,0V377.0894l-16.33,9.4287a9.8954,9.8954,0,0,1-9.8964-17.1387l16.3344-9.4307-16.3344-9.4306a9.8954,9.8954,0,0,1,9.8964-17.1387l16.33,9.4282V323.9487a9.8965,9.8965,0,0,1,19.793,0v18.8589l16.33-9.4282a9.8954,9.8954,0,0,1,9.8964,17.1387l-16.3344,9.4306Zm108,0a9.8954,9.8954,0,1,1-9.8964,17.1387l-16.33-9.4287v18.8593a9.8965,9.8965,0,0,1-19.793,0V377.0894l-16.33,9.4287a9.8954,9.8954,0,0,1-9.8964-17.1387l16.3344-9.4307-16.3344-9.4306a9.8954,9.8954,0,0,1,9.8964-17.1387l16.33,9.4282V323.9487a9.8965,9.8965,0,0,1,19.793,0v18.8589l16.33-9.4282a9.8954,9.8954,0,0,1,9.8964,17.1387l-16.3344,9.4306Zm108,0a9.8954,9.8954,0,1,1-9.8964,17.1387l-16.33-9.4287v18.8593a9.8965,9.8965,0,0,1-19.793,0V377.0894l-16.33,9.4287a9.8954,9.8954,0,0,1-9.8964-17.1387l16.3344-9.4307-16.3344-9.4306a9.8954,9.8954,0,0,1,9.8964-17.1387l16.33,9.4282V323.9487a9.8965,9.8965,0,0,1,19.793,0v18.8589l16.33-9.4282a9.8954,9.8954,0,0,1,9.8964,17.1387l-16.3344,9.4306Z"></path> <path d="M157.8965,143.9487a98.1035,98.1035,0,1,1,196.207,0V214.147h19.793V143.9487a117.8965,117.8965,0,0,0-235.793,0V214.147h19.793Z"></path> </g> </g></svg>
                    <form id="iniSesion" autocomplete="off" method="POST">
                        <div class="contInput">
                            <svg viewBox="0 0 16 16" fill="#261f1d" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M8 7C9.65685 7 11 5.65685 11 4C11 2.34315 9.65685 1 8 1C6.34315 1 5 2.34315 5 4C5 5.65685 6.34315 7 8 7Z" fill="#261f1d"></path> <path d="M14 12C14 10.3431 12.6569 9 11 9H5C3.34315 9 2 10.3431 2 12V15H14V12Z" fill="#261f1d"></path> </g></svg>
                            <input required type="text" placeholder="Usuario" name="user" id="user">
                        </div>
                        <div class="contInput">
                            <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" fill="#261f1d"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Layer_2" data-name="Layer 2"> <g id="invisible_box" data-name="invisible box"> <rect width="48" height="48" fill="none"></rect> </g> <g id="Layer_7" data-name="Layer 7"> <g> <path d="M39,18H35V13A11,11,0,0,0,24,2H22A11,11,0,0,0,11,13v5H7a2,2,0,0,0-2,2V44a2,2,0,0,0,2,2H39a2,2,0,0,0,2-2V20A2,2,0,0,0,39,18ZM15,13a7,7,0,0,1,7-7h2a7,7,0,0,1,7,7v5H15ZM37,42H9V22H37Z"></path> <circle cx="15" cy="32" r="3"></circle> <circle cx="23" cy="32" r="3"></circle> <circle cx="31" cy="32" r="3"></circle> </g> </g> </g> </g></svg>
                            <input required type="password" placeholder="Contraseña" name="contra" id="contra">
                        </div>
                        <button type="submit">Iniciar sesión</button>
                    </form> 
                </div>
                
                <div class="part2">
                      <img style="width: 100%;" src="_images/_svg/favPT.svg" alt="">
                </div>
            </div> 
            </div>
            
    </div>
    <div id="aliIni" class="aliIni none">
        <div class="inicio">
          <div id="saludo"></div>
        </div>
        
    <!-- <iframe class="none" id="contenidoPrueba" src="prueba.php" ></iframe> -->
        <?php include_once("phpAssets/footer2.php"); ?>
        <?php include_once("phpAssets/footer.php"); ?>
    
    </body>
<script>
// $(document).ready(function () {
    console.log('vbf dj');

    
    

</script>
</html>