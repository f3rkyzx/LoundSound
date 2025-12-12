<?php
session_start(); 

// --- CONFIGURACIÓN DE ARCHIVOS ---
$archivo_db = 'datos_comentarios.json';
$archivo_usuarios = 'usuarios.json';
$comentarios_existentes = [];
$usuarios_registrados = [];

// 1. CARGAR COMENTARIOS
if (file_exists($archivo_db)) {
    $json_data = file_get_contents($archivo_db);
    $comentarios_existentes = json_decode($json_data, true) ?? [];
}

// 2. CARGAR USUARIOS
if (file_exists($archivo_usuarios)) {
    $json_users = file_get_contents($archivo_usuarios);
    $usuarios_registrados = json_decode($json_users, true) ?? [];
}

$base_url = 'http://' . $_SERVER['HTTP_HOST'] . str_replace(basename($_SERVER['PHP_SELF']), '', $_SERVER['PHP_SELF']);
$mensaje_auth = '';
$tipo_mensaje = ''; 

// --- LÓGICA DE AUTENTICACIÓN ---

// A) CERRAR SESIÓN
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// B) REGISTRO
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accion_registro'])) {
    $user = trim(htmlspecialchars($_POST['reg_usuario']));
    $pass = $_POST['reg_pass'];

    if (isset($usuarios_registrados[$user])) {
        $mensaje_auth = "❌ El usuario ya existe.";
        $tipo_mensaje = "error";
    } else {
        $usuarios_registrados[$user] = [
            'password' => password_hash($pass, PASSWORD_DEFAULT),
            'fecha_registro' => date('d/m/Y')
        ];
        file_put_contents($archivo_usuarios, json_encode($usuarios_registrados, JSON_PRETTY_PRINT));
        $_SESSION['usuario'] = $user; 
        $mensaje_auth = "✅ ¡Bienvenido a la comunidad!";
        $tipo_mensaje = "exito";
    }
}

// C) LOGIN
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accion_login'])) {
    $user = trim(htmlspecialchars($_POST['login_usuario']));
    $pass = $_POST['login_pass'];

    if (isset($usuarios_registrados[$user]) && password_verify($pass, $usuarios_registrados[$user]['password'])) {
        $_SESSION['usuario'] = $user;
        $mensaje_auth = "✅ Sesión iniciada correctamente.";
        $tipo_mensaje = "exito";
    } else {
        $mensaje_auth = "❌ Usuario o contraseña incorrectos.";
        $tipo_mensaje = "error";
    }
}

// --- DATOS DEL ARTISTA ---
$albumes_disponibles = [
    'nv' => [
        'titulo' => 'Smithereens', 'artista' => 'Joji', 'year' => '2022', 'clase_bg' => 'bg-smithereens', 
        'bio' => "Su álbum más íntimo, impulsado por 'Glimpse of Us'.",
        'canciones' => ["Glimpse Of Us" => "musica/smithereens/glimpseofus.mp3", "Feeling like the end" => "musica/smithereens/feelingliketheend.mp3", "Before the day is over" => "musica/smithereens/beforethedayisover.mp3"]
    ],
    'b1' => [
        'titulo' => 'Ballads 1', 'artista' => 'Joji', 'year' => '2018', 'clase_bg' => 'bg-ballads1', 
        'bio' => "El álbum debut que lo catapultó a la fama.",
        'canciones' => ["Slow Dancing in the Dark" => "musica/ballads/slowdancing.mp3", "Yeah Right" => "musica/ballads/yeahright.mp3", "XNXX" => "musica/ballads/xnxx.mp3"]
    ],
    'it' => [
        'titulo' => 'In Tongues', 'artista' => 'Joji', 'year' => '2017', 'clase_bg' => 'bg-intongues', 
        'bio' => "El EP lo-fi donde todo comenzó.",
        'canciones' => ["Worldstar Money" => "musica/tongues/worldstarmoney.mp3", "Pills" => "musica/tongues/pills.mp3", "Demons" => "musica/tongues/demons.mp3", "Will he" => "musica/tongues/willhe.mp3"]
    ]
];

// --- PROCESAR COMENTARIO ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accion_comentar'])) {
    if (isset($_SESSION['usuario'])) {
        $cancion_id = $_POST['cancion_referencia'];
        $album_id_retorno = $_POST['album_id_retorno']; 
        $usuario = $_SESSION['usuario']; 
        $texto = htmlspecialchars($_POST['texto_comentario']);
        $puntos = $_POST['calificacion'];

        $nuevo_dato = ['user' => $usuario, 'text' => $texto, 'stars' => $puntos, 'date' => date('d/m/Y')];

        $comentarios_existentes[$cancion_id][] = $nuevo_dato;
        file_put_contents($archivo_db, json_encode($comentarios_existentes, JSON_PRETTY_PRINT));
        
        $_POST['album_id'] = $album_id_retorno; 
        $mensaje_auth = "Comentario publicado.";
    }
}

// --- NAVEGACIÓN ---
$album_a_mostrar = null;
if (isset($_POST['album_id']) && array_key_exists($_POST['album_id'], $albumes_disponibles)) {
    $album_a_mostrar = $_POST['album_id'];
}
$mostrar_menu_principal = is_null($album_a_mostrar);

$termino_busqueda = '';
if (isset($_POST['busqueda_album']) && !empty(trim($_POST['busqueda_album']))) {
    $termino_busqueda = strtolower(trim($_POST['busqueda_album']));
}
$albumes_a_mostrar = $albumes_disponibles;
if (!empty($termino_busqueda)) {
    $albumes_filtrados = [];
    foreach ($albumes_disponibles as $id => $info) {
        if (strpos(strtolower($info['titulo']), $termino_busqueda) !== false) {
            $albumes_filtrados[$id] = $info;
        }
    }
    $albumes_a_mostrar = $albumes_filtrados;
}

$clase_fondo_body = $mostrar_menu_principal ? 'bg-default' : $albumes_disponibles[$album_a_mostrar]['clase_bg'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joji Music Experience</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&family=Nanum+Myeongjo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --glass: rgba(20, 20, 20, 0.7);
            --glass-light: rgba(255, 255, 255, 0.05);
            --border: rgba(255, 255, 255, 0.1);
            --accent: #ff3b3b;
            --text: #f0f0f0;
        }
        body { 
            background: linear-gradient(135deg, #0a0a0a 0%, #1a0b12 50%, #050510 100%);
            color: var(--text); font-family: 'Space Grotesk', sans-serif; margin: 0; min-height: 100vh;
            display: flex; flex-direction: column; align-items: center; justify-content: flex-start;
            background-attachment: fixed; transition: background 0.8s ease; padding-top: 20px;
        }
        
        /* IMÁGENES ONLINE (NUEVA IMAGEN DE VINILO) */
        .bg-default { 
            /* Vinilo oscuro girando - Alta calidad */
            background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1605510938667-803c5573452e?q=80&w=2070&auto=format&fit=crop'); 
            background-size: cover; 
            background-position: center; 
        }
        .bg-smithereens { background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.8)), url('https://img.youtube.com/vi/FvOpPeKSf_4/maxresdefault.jpg'); background-size: cover; background-position: center; }
        .bg-ballads1 { background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.9)), url('https://img.youtube.com/vi/K3Qzzggn--s/maxresdefault.jpg'); background-size: cover; background-position: center; }
        .bg-intongues { background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.8)), url('https://img.youtube.com/vi/kU7LF5mYZkw/maxresdefault.jpg'); background-size: cover; background-position: center; }

        .contenedor {
            width: 90%; max-width: 800px; background: var(--glass); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border); border-radius: 24px; padding: 40px; box-shadow: 0 20px 50px rgba(0,0,0,0.5); margin-bottom: 50px;
        }

        /* --- LOGIN/REGISTRO CON LÍNEA NEÓN --- */
        .auth-bar { width: 90%; max-width: 800px; display: flex; justify-content: flex-end; align-items: center; margin-bottom: 10px; gap: 10px; }
        .user-badge { background: var(--accent); padding: 5px 15px; border-radius: 20px; font-weight: bold; font-size: 0.9rem; }
        
        .auth-container {
            display: grid; grid-template-columns: 1fr 1fr; gap: 50px; margin-bottom: 30px; padding: 30px;
            background: rgba(0,0,0,0.4); border-radius: 20px; border: 1px solid var(--border); position: relative;
        }

        /* Línea separadora brillante */
        .auth-form:first-child { position: relative; }
        .auth-form:first-child::after {
            content: ''; position: absolute; right: -25px; top: 10%; height: 80%; width: 1px;
            background: linear-gradient(to bottom, rgba(255, 59, 59, 0), rgba(255, 59, 59, 1), rgba(255, 59, 59, 0));
            box-shadow: 0 0 10px rgba(255, 59, 59, 0.5); opacity: 0.6;
        }

        .auth-form h4 { margin: 0 0 15px 0; color: var(--accent); font-size: 1.2rem; text-transform: uppercase; letter-spacing: 1px; }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            .auth-container { grid-template-columns: 1fr; gap: 30px; }
            .auth-form:first-child::after { display: none; }
        }

        /* --- GENERAL --- */
        h2 { font-family: 'Nanum Myeongjo', serif; font-size: 2.5rem; text-align: center; margin: 0 0 20px 0; }
        .btn-album-card {
            background: var(--glass-light); border: 1px solid var(--border); border-radius: 16px; padding: 20px; width: 100%;
            text-align: center; cursor: pointer; transition: all 0.3s ease; color: white;
        }
        .btn-album-card:hover { transform: translateY(-5px); border-color: var(--accent); }
        .grid-albumes { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        
        input, select, textarea {
            width: 100%; box-sizing: border-box; background: rgba(0,0,0,0.3); border: 1px solid var(--border);
            color: white; padding: 12px; margin: 8px 0; border-radius: 8px; font-family: inherit;
        }
        input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 10px rgba(255,59,59,0.2); }

        .btn-accion {
            background: var(--text); color: black; border: none; padding: 12px 20px; border-radius: 30px; font-weight: 700; cursor: pointer;
            transition: 0.3s; text-transform: uppercase; letter-spacing: 1px; width: 100%; margin-top: 10px;
        }
        .btn-accion:hover { background: var(--accent); color: white; box-shadow: 0 0 15px rgba(255,59,59,0.4); }
        
        .btn-logout { background: transparent; border: 1px solid var(--accent); color: var(--accent); padding: 5px 15px; border-radius: 20px; text-decoration: none; font-size: 0.8rem; }
        .btn-logout:hover { background: var(--accent); color: white; }

        .mensaje-alerta { padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 15px; }
        .msg-error { background: rgba(255, 59, 59, 0.2); border: 1px solid #ff3b3b; }
        .msg-exito { background: rgba(0, 230, 118, 0.2); border: 1px solid #00e676; }

        .cancion-item { background: rgba(0,0,0,0.3); border-radius: 12px; padding: 20px; margin-bottom: 20px; border-left: 3px solid var(--accent); }
        .caja-comentarios { max-height: 200px; overflow-y: auto; margin-top: 15px; padding-right: 10px; scrollbar-width: thin; scrollbar-color: var(--accent) transparent; }
        .un-comentario { font-size: 0.9rem; padding: 10px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .bloqueo-login { text-align: center; padding: 20px; background: rgba(255,255,255,0.02); border-radius: 10px; font-style: italic; color: #aaa; margin-top: 10px;}
    </style>
</head>
<body class="<?php echo $clase_fondo_body; ?>">

    <div class="auth-bar">
        <?php if (isset($_SESSION['usuario'])): ?>
            <span class="user-badge">👤 <?php echo $_SESSION['usuario']; ?></span>
            <a href="?logout=true" class="btn-logout">Salir</a>
        <?php else: ?>
            <span style="font-size: 0.9rem; opacity: 0.8;">Inicia sesión para comentar</span>
        <?php endif; ?>
    </div>

    <div class="contenedor">
        
        <?php if (!empty($mensaje_auth)): ?>
            <div class="mensaje-alerta <?php echo ($tipo_mensaje == 'error') ? 'msg-error' : 'msg-exito'; ?>">
                <?php echo $mensaje_auth; ?>
            </div>
        <?php endif; ?>

        <?php if (!isset($_SESSION['usuario']) && $mostrar_menu_principal): ?>
            <div class="auth-container">
                <form method="post" class="auth-form">
                    <h4>Ingresar</h4>
                    <input type="text" name="login_usuario" placeholder="Usuario" required>
                    <input type="password" name="login_pass" placeholder="Contraseña" required>
                    <button type="submit" name="accion_login" class="btn-accion" style="background: var(--accent); color: white; margin-top:20px;">Entrar</button>
                </form>
                <form method="post" class="auth-form">
                    <h4>Registrarse</h4>
                    <input type="text" name="reg_usuario" placeholder="Crear Usuario" required>
                    <input type="password" name="reg_pass" placeholder="Crear Contraseña" required>
                    <button type="submit" name="accion_registro" class="btn-accion" style="margin-top:20px;">Crear Cuenta</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($mostrar_menu_principal): ?>
            <h2>Joji Discography</h2>
            
            <form method="post" style="margin-bottom: 30px; display:flex; gap:10px;">
                <input type="text" name="busqueda_album" placeholder="Buscar álbum..." value="<?php echo htmlspecialchars($termino_busqueda); ?>">
                <button type="submit" class="btn-accion" style="width: auto;"><i class="fas fa-search"></i></button>
            </form>

            <div class="grid-albumes">
                <?php foreach ($albumes_a_mostrar as $id => $info): ?>
                    <form method="post" style="display: contents;">
                        <input type="hidden" name="album_id" value="<?php echo $id; ?>">
                        <button type="submit" class="btn-album-card">
                            <div style="font-size: 2.5rem; margin-bottom:10px; color:var(--accent);"><i class="fas fa-compact-disc"></i></div>
                            <h3><?php echo $info['titulo']; ?></h3>
                            <small><?php echo $info['year']; ?></small>
                        </button>
                    </form>
                <?php endforeach; ?>
            </div>

        <?php else: 
            $album = $albumes_disponibles[$album_a_mostrar];
        ?>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2 style="margin:0; font-size: 2rem;"><?php echo $album['titulo']; ?></h2>
                <form method="post" style="margin:0;"><button class="btn-accion" style="padding: 8px 20px; font-size: 0.8rem;">⟵ Volver</button></form>
            </div>
            <div style="font-style: italic; opacity: 0.8; margin-bottom: 30px; text-align: center;">"<?php echo $album['bio']; ?>"</div>

            <?php foreach ($album['canciones'] as $titulo => $archivo): 
                $id_cancion = $album_a_mostrar . str_replace(' ', '', $titulo);
            ?>
                <div class="cancion-item">
                    <div style="font-weight: bold; font-size: 1.2rem; margin-bottom: 5px;"><?php echo $titulo; ?></div>
                    
                    <?php if (file_exists($archivo)): ?>
                        <audio controls style="width:100%; opacity:0.8; margin-top:10px;"><source src="<?php echo $base_url . $archivo; ?>" type="audio/mpeg"></audio>
                    <?php else: ?>
                        <p style="color: var(--accent); font-size: 0.8rem;">⚠️ Audio no encontrado</p>
                    <?php endif; ?>

                    <div class="caja-comentarios">
                        <?php 
                        if (isset($comentarios_existentes[$id_cancion])) {
                            foreach ($comentarios_existentes[$id_cancion] as $c) {
                                $stars = str_repeat("★", $c['stars']);
                                echo "<div class='un-comentario'><strong>{$c['user']}</strong> <span style='color:#ffd700'>$stars</span><br><span style='opacity:0.7'>{$c['text']}</span></div>";
                            }
                        } else {
                            echo "<p style='text-align:center; opacity:0.5; font-size:0.8rem;'>Sin reseñas aún.</p>";
                        }
                        ?>
                    </div>

                    <?php if (isset($_SESSION['usuario'])): ?>
                        <form method="post" style="margin-top: 15px;">
                            <input type="hidden" name="accion_comentar" value="1">
                            <input type="hidden" name="cancion_referencia" value="<?php echo $id_cancion; ?>">
                            <input type="hidden" name="album_id_retorno" value="<?php echo $album_a_mostrar; ?>">
                            
                            <div style="font-size:0.8rem; margin-bottom:5px; color:var(--accent);">Comentando como: <strong><?php echo $_SESSION['usuario']; ?></strong></div>

                            <select name="calificacion">
                                <option value="5">★★★★★ Excelente</option>
                                <option value="4">★★★★ Muy buena</option>
                                <option value="3">★★★ Regular</option>
                                <option value="2">★★ Mala</option>
                                <option value="1">★ Terrible</option>
                            </select>
                            <textarea name="texto_comentario" placeholder="Escribe tu reseña..." rows="2" required></textarea>
                            <button type="submit" class="btn-accion">Publicar</button>
                        </form>
                    <?php else: ?>
                        <div class="bloqueo-login">
                            <i class="fas fa-lock"></i> Debes iniciar sesión para comentar.
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>
</body>
</html>