<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cachito de Cielo</title>
    <link rel="icon" href="img/coffe.ico.crdownload" type="image/x-icon">
    <link rel="stylesheet" href="css/normalize.css">
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+AU+TAS:wght@100..400&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <?php include __DIR__ . '/header.php'; ?>
    
    <section class="hero">
        <div class="contenido-hero">
            <h2>Cachito de Cielo</h2>
            <div class="ubicacion">
                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="#8ea2c8" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 11a3 3 0 1 0 -3.973 2.839" />
                    <path d="M11.76 21.47a1.991 1.991 0 0 1 -1.173 -.57l-4.244 -4.243a8 8 0 1 1 13.657 -5.588" />
                    <path d="M18 22l3.35 -3.284a2.143 2.143 0 0 0 .005 -3.071a2.242 2.242 0 0 0 -3.129 -.006l-.224 .22l-.223 -.22a2.242 2.242 0 0 0 -3.128 -.006a2.143 2.143 0 0 0 -.006 3.071l3.355 3.296z" />
                </svg>
                <p>Torreón, Coahuila</p>
            </div>
            <a class="boton" href="Contacto.html">Contactar</a>
        </div>
    </section>

    <main class="contenedor sombra">  
        <h2>Productos</h2>
        <div class="productos">

            <section class="Producto">
                <a class="pr_roles" href="roles.php"><h3>Roles de canela</h3></a>
                <div class="iconos">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="#765e56"><g fill="none" stroke="#765e56" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" color="currentColor"><path d="M22 9c0 3.314-4.477 6-10 6S2 12.314 2 9s4.477-6 10-6s10 2.686 10 6"/><path d="M12 6.854c3-1.413 5 .863 5 1.928c0 3.17-10 3.005-10-.9C7 5.498 9 3 12 3"/><path d="M22 9v6c0 3.314-4.477 6-10 6S2 18.314 2 15V9"/></g></svg>
                </div>
                <p>Suaves, esponjosos y con el toque perfecto de canela. Cubiertos con glaseado cremoso que se derrite en tu boca y te invita a disfrutar cada mordida.</p>
            </section>

            <section class="Producto">
                <a class="pr_pasteles" href="pastel.php"><h3>Pasteles</h3></a>
                <div class="iconos">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="#735b54"><g fill="none" stroke="#735b54" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><circle cx="9" cy="7" r="2"/><path d="M7.2 7.9L3 11v9c0 .6.4 1 1 1h16c.6 0 1-.4 1-1v-9c0-2-3-6-7-8l-3.6 2.6M16 13H3m13 4H3"/></g></svg>
                </div>
                <p>El detalle ideal para celebrar cualquier ocasión. Esponjosos, decorados con amor y elaborados con ingredientes frescos para un sabor inolvidable.</p>
            </section>

            <section class="Producto">
                <a class="pr_galletas" href="galleta.php"><h3>Galletas</h3></a>
                <div class="iconos">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><circle cx="10" cy="21" r="2" fill="#735b54"/><circle cx="23" cy="20" r="2" fill="#735b54"/><circle cx="13" cy="10" r="2" fill="#735b54"/><circle cx="14" cy="15" r="1" fill="#735b54"/><circle cx="23" cy="5" r="2" fill="#735b54"/><circle cx="29" cy="3" r="1" fill="#735b54"/><circle cx="16" cy="23" r="1" fill="#735b54"/><path fill="#735b54" d="M16 30C8.3 30 2 23.7 2 16S8.3 2 16 2h.3l1.4.1l-.3 1.2c-.1.4-.2.9-.2 1.3c0 2.8 2.2 5 5 5c1 0 2-.3 2.9-.9l1.3 1.5c-.4.4-.6.9-.6 1.4c0 1.3 1.3 2.4 2.7 1.9l1.2-.5l.2 1.3c.1.6.1 1.2.1 1.7c0 7.7-6.3 14-14 14zm-.7-26C9 4.4 4 9.6 4 16c0 6.6 5.4 12 12 12s12-5.4 12-12v-.4c-2.3.1-4.2-1.7-4.2-4v-.2c-.5.1-1 .2-1.6.2c-3.9 0-7-3.1-7-7c0-.2 0-.4.1-.6z"/></svg>
                </div>
                <p>Crujientes por fuera, suaves por dentro y con ese toque casero que alegra el corazón. Perfectas para compartir o para consentirte a ti mismo.</p>
            </section>

            <section class="Producto">
                <a class="pr_bebidas" href="bebida.php"><h3>Bebidas</h3></a>
                <div class="iconos">
                    <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="#735b54"><path fill="#735b54" d="M5.5 2.75a.75.75 0 0 0-1.5 0c0 1.27.928 1.917 1.506 2.32l.064.044c.68.476.93.705.93 1.136a.75.75 0 0 0 1.5 0c0-1.27-.928-1.917-1.506-2.32l-.064-.044C5.75 3.41 5.5 3.18 5.5 2.75ZM3 9.821A1.82 1.82 0 0 1 4.821 8H17.18A1.82 1.82 0 0 1 19 9.821v.679h.75a3.25 3.25 0 0 1 0 6.5h-1.331A8.003 8.003 0 0 1 3 14V9.821Zm14.5 0a.321.321 0 0 0-.321-.321H4.82a.321.321 0 0 0-.321.321V14a6.5 6.5 0 1 0 13 0V9.821ZM19.75 12H19v2a8.04 8.04 0 0 1-.14 1.5h.89a1.75 1.75 0 1 0 0-3.5Z"/></svg>
                </div>
                <p>Desde cafés artesanales hasta tés reconfortantes y chocolates calientes cremosos. Perfectas para acompañar tus momentos dulces.</p>
            </section>

        </div>
    </main>

    <footer class="footer">
        <p>Todos los derechos reservados. Cachito de Cielo</p>
    </footer>
</body>
</html>

