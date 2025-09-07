<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estrategia - Diferentes Salidas</title>
    <link rel="stylesheet" href="./Ejercicio4.css">
</head>

<body>
    <div class="container">
        <h1>Formato de Mensajes con Strategy</h1>

        <form method="POST" action="">
            <div class="form-group">
                <label for="message">Ingresa tu texto:</label>
                <textarea id="message" name="message" placeholder="Escribe aquí..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label for="format">Escoge el modo de salida:</label>
                <select id="format" name="format">
                    <option value="console">Consola</option>
                    <option value="json">Formato JSON</option>
                    <option value="text">Archivo de Texto</option>
                </select>
            </div>
            <button type="submit" name="procesar">Procesar Mensaje</button>
        </form>

        <?php
        interface EstrategiaSalida
        {
            public function renderizar($mensaje);
        }

        class SalidaConsola implements EstrategiaSalida
        {
            public function renderizar($mensaje)
            {
                return "<pre>Salida en consola:\n" . htmlspecialchars($mensaje) . "</pre>";
            }
        }

        class SalidaJSON implements EstrategiaSalida
        {
            public function renderizar($mensaje)
            {
                $datos = [
                    'texto' => $mensaje,
                    'fecha' => date('d-m-Y H:i:s'),
                    'caracteres' => mb_strlen($mensaje)
                ];

                $json = json_encode($datos, JSON_PRETTY_PRINT);

                // resaltar colores
                $json = preg_replace('/("(\\\\.|[^"\\\\])*")/', '<span class="json-string">$1</span>', $json);
                $json = preg_replace('/(\: )([0-9]+)/', '$1<span class="json-number">$2</span>', $json);
                $json = preg_replace('/("([^"]+)":)/', '<span class="json-key">$1</span>', $json);

                return "<pre>$json</pre>";
            }
        }

        class SalidaTexto implements EstrategiaSalida
        {
            public function renderizar($mensaje)
            {
                $archivo = "log_" . date('Ymd_His') . ".txt";
                $contenido = "Contenido: " . $mensaje . "\n";
                $contenido .= "Generado el: " . date('d-m-Y H:i:s') . "\n";
                $contenido .= "Cantidad: " . strlen($mensaje) . " caracteres\n";

                return "<pre>Simulación de archivo: $archivo\n\n" . htmlspecialchars($contenido) . "</pre>";
            }
        }

        class ProcesadorMensajes
        {
            private $estrategia;

            public function __construct(EstrategiaSalida $estrategia)
            {
                $this->estrategia = $estrategia;
            }

            public function cambiarEstrategia(EstrategiaSalida $estrategia)
            {
                $this->estrategia = $estrategia;
            }

            public function ejecutar($mensaje)
            {
                return $this->estrategia->renderizar($mensaje);
            }
        }

        if (isset($_POST['procesar'])) {
            $texto = trim($_POST['message']);
            $opcion = $_POST['format'] ?? '';

            if ($texto === '') {
                echo '<div class="result"><p>El mensaje no puede estar vacío.</p></div>';
            } else {
                try {
                    switch ($opcion) {
                        case 'console':
                            $modo = new SalidaConsola();
                            break;
                        case 'json':
                            $modo = new SalidaJSON();
                            break;
                        case 'text':
                            $modo = new SalidaTexto();
                            break;
                        default:
                            throw new Exception("Formato seleccionado no válido");
                    }

                    $procesador = new ProcesadorMensajes($modo);
                    $salida = $procesador->ejecutar($texto);

                    echo '<div class="result">';
                    echo '<h3>Vista en ' . strtoupper($opcion) . '</h3>';
                    echo $salida;
                    echo '</div>';
                } catch (Exception $e) {
                    echo '<div class="result"><p>Error: ' . $e->getMessage() . '</p></div>';
                }
            }
        }
        ?>
    </div>
</body>

</html>