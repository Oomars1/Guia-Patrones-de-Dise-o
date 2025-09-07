<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejemplo Factory</title>
    <link rel="stylesheet" href="./Ejercicio1.css">
</head>

<body>
    <div class="container">
        <h1>Generador de Personajes</h1>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nivel">Selecciona la dificultad:</label>
                <select id="nivel" name="nivel">
                    <option value="facil">Fácil</option>
                    <option value="dificil">Difícil</option>
                </select>
            </div>
            <button type="submit">Crear</button>
        </form>

        <?php
        interface Personaje
        {
            public function atacar();
            public function obtenerVelocidad();
            public function obtenerTipo();
        }

        class GuerreroHueso implements Personaje
        {
            public function atacar()
            {
                return "Dispara una flecha antigua";
            }

            public function obtenerVelocidad()
            {
                return 7;
            }

            public function obtenerTipo()
            {
                return "Guerrero de Hueso";
            }
        }

        class MuertoViviente implements Personaje
        {
            public function atacar()
            {
                return "Ataca con mordida feroz";
            }

            public function obtenerVelocidad()
            {
                return 4;
            }

            public function obtenerTipo()
            {
                return "Muerto Viviente";
            }
        }

        class FabricaDePersonajes
        {
            public static function crear($nivel)
            {
                switch ($nivel) {
                    case 'facil':
                        return new GuerreroHueso();
                    case 'dificil':
                        return new MuertoViviente();
                    default:
                        throw new Exception("Nivel no válido");
                }
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nivel'])) {
            try {
                $personaje = FabricaDePersonajes::crear($_POST['nivel']);
                echo '<div class="result">';
                echo '<h3>Personaje Creado</h3>';
                echo '<p><span>Tipo:</span> ' . $personaje->obtenerTipo() . '</p>';
                echo '<p><span>Ataque:</span> ' . $personaje->atacar() . '</p>';
                echo '<p><span>Velocidad:</span> ' . $personaje->obtenerVelocidad() . '</p>';
                echo '</div>';
            } catch (Exception $e) {
                echo '<div class="result" style="border-left-color: #e74c3c;">';
                echo '<p><span>Error:</span> ' . $e->getMessage() . '</p>';
                echo '</div>';
            }
        }
        ?>
    </div>
</body>

</html>