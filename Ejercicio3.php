<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrón Decorador - Equipo de Héroes</title>
    <link rel="stylesheet" href="./Ejercicio3.css">
</head>

<body>
    <div class="container">
        <h1>Armas y Poderes con Decorador</h1>

        <form method="POST" action="">
            <div class="form-group">
                <label for="character">Elige tu héroe:</label>
                <select id="character" name="character">
                    <option value="warrior">Luchador</option>
                    <option value="archer">Tirador</option>
                </select>
            </div>
            <div class="form-group">
                <label for="weapons">Selecciona equipamiento (usa Ctrl para varios):</label>
                <select id="weapons" name="weapons[]" multiple size="4">
                    <option value="sword">Espada (+10 ataque)</option>
                    <option value="shield">Escudo (+5 defensa, -1 agilidad)</option>
                    <option value="bow">Arco (+8 daño a distancia)</option>
                    <option value="magic">Hechizo (+15 daño mágico, +2 agilidad)</option>
                </select>
            </div>
            <button type="submit" name="equipar">Aplicar Equipo</button>
        </form>

        <?php
        interface Heroe
        {
            public function accion();
            public function obtenerAgilidad();
            public function descripcion();
        }

        class Luchador implements Heroe
        {
            public function accion()
            {
                return "Golpe básico con espada corta";
            }

            public function obtenerAgilidad()
            {
                return 5;
            }

            public function descripcion()
            {
                return "Luchador";
            }

            public function tipo()
            {
                return "Cuerpo a cuerpo";
            }
        }

        class Tirador implements Heroe
        {
            public function accion()
            {
                return "Disparo inicial con arco ligero";
            }

            public function obtenerAgilidad()
            {
                return 7;
            }

            public function descripcion()
            {
                return "Tirador";
            }

            public function tipo()
            {
                return "Distancia";
            }
        }

        abstract class EquipoDecorator implements Heroe
        {
            protected $heroe;

            public function __construct(Heroe $heroe)
            {
                $this->heroe = $heroe;
            }

            public function accion()
            {
                return $this->heroe->accion();
            }

            public function obtenerAgilidad()
            {
                return $this->heroe->obtenerAgilidad();
            }

            public function descripcion()
            {
                return $this->heroe->descripcion();
            }
        }

        class EspadaPlus extends EquipoDecorator
        {
            public function accion()
            {
                return $this->heroe->accion() . " + corte con espada reforzada";
            }

            public function descripcion()
            {
                return $this->heroe->descripcion() . " equipado con Espada";
            }

            public function tipo()
            {
                return "Físico";
            }
        }

        class EscudoPlus extends EquipoDecorator
        {
            public function accion()
            {
                return $this->heroe->accion() . " + defensa con escudo pesado";
            }

            public function obtenerAgilidad()
            {
                return $this->heroe->obtenerAgilidad() - 1;
            }

            public function descripcion()
            {
                return $this->heroe->descripcion() . " equipado con Escudo";
            }

            public function tipo()
            {
                return "Defensivo";
            }
        }

        class ArcoPlus extends EquipoDecorator
        {
            public function accion()
            {
                return $this->heroe->accion() . " + disparo certero con arco largo";
            }

            public function descripcion()
            {
                return $this->heroe->descripcion() . " equipado con Arco";
            }

            public function tipo()
            {
                return "Distancia";
            }
        }

        class MagiaPlus extends EquipoDecorator
        {
            public function accion()
            {
                return $this->heroe->accion() . " + lanzamiento de hechizo";
            }

            public function obtenerAgilidad()
            {
                return $this->heroe->obtenerAgilidad() + 2;
            }

            public function descripcion()
            {
                return $this->heroe->descripcion() . " con Magia";
            }

            public function tipo()
            {
                return "Mágico";
            }
        }

        if (isset($_POST['equipar'])) {
            $tipoHeroe = $_POST['character'];
            $armas = isset($_POST['weapons']) ? $_POST['weapons'] : [];

            try {
                if ($tipoHeroe === 'warrior') {
                    $heroe = new Luchador();
                } else {
                    $heroe = new Tirador();
                }

                foreach ($armas as $arma) {
                    switch ($arma) {
                        case 'sword':
                            $heroe = new EspadaPlus($heroe);
                            break;
                        case 'shield':
                            $heroe = new EscudoPlus($heroe);
                            break;
                        case 'bow':
                            $heroe = new ArcoPlus($heroe);
                            break;
                        case 'magic':
                            $heroe = new MagiaPlus($heroe);
                            break;
                    }
                }

                echo '<div class="result">';
                echo '<h3>Resultado del Equipo</h3>';
                echo '<p><span class="character-info">Héroe:</span> ' . $heroe->descripcion() . '</p>';
                echo '<p><span class="damage-info">Acción:</span> ' . $heroe->accion() . '</p>';
                echo '<p><span class="speed-info">Agilidad:</span> ' . $heroe->obtenerAgilidad() . '</p>';

                if (empty($armas)) {
                    echo '<p><span class="weapon-info">No se añadieron armas</span></p>';
                } else {
                    echo '<p><span class="weapon-info">Equipamiento total:</span> ' . count($armas) . '</p>';
                }

                echo '</div>';
            } catch (Exception $e) {
                echo '<div class="result">';
                echo '<p>Error: ' . $e->getMessage() . '</p>';
                echo '</div>';
            }
        }
        ?>
    </div>
</body>

</html>