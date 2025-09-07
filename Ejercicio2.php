<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejemplo Adapter - Compatibilidad</title>
    <link rel="stylesheet" href="./Ejercicio2.css">
</head>

<body>
    <div class="container">
        <h1>Compatibilidad de Archivos entre Sistemas</h1>

        <form method="POST" action="">
            <div class="form-group">
                <label for="fileType">Elige un tipo de archivo:</label>
                <select id="fileType" name="fileType">
                    <option value="word">Documento Word (.doc)</option>
                    <option value="excel">Hoja Excel (.xls)</option>
                    <option value="powerpoint">Presentación PowerPoint (.ppt)</option>
                </select>
            </div>
            <div class="form-group">
                <label for="osVersion">Selecciona el sistema de destino:</label>
                <select id="osVersion" name="osVersion">
                    <option value="win7">Windows 7</option>
                    <option value="win10">Windows 10</option>
                </select>
            </div>
            <button type="submit" name="procesar">Convertir Archivo</button>
        </form>

        <?php
        interface ArchivoWin10
        {
            public function abrir();
            public function guardar();
            public function cerrar();
        }

        class WordWin10 implements ArchivoWin10
        {
            public function abrir()
            {
                return "Abriendo Word en Windows 10 (.docx)";
            }

            public function guardar()
            {
                return "Guardando Word en Windows 10 (.docx)";
            }

            public function cerrar()
            {
                return "Cerrando Word en Windows 10";
            }
        }

        interface ArchivoWin7
        {
            public function abrirDoc();
            public function guardarDoc();
            public function cerrarDoc();
        }

        class WordWin7 implements ArchivoWin7
        {
            public function abrirDoc()
            {
                return "Abriendo Word en Windows 7 (.doc)";
            }

            public function guardarDoc()
            {
                return "Guardando Word en Windows 7 (.doc)";
            }

            public function cerrarDoc()
            {
                return "Cerrando Word en Windows 7";
            }
        }

        class AdaptadorWin7 implements ArchivoWin10
        {
            private $archivoWin7;

            public function __construct(ArchivoWin7 $archivoWin7)
            {
                $this->archivoWin7 = $archivoWin7;
            }

            public function abrir()
            {
                return $this->archivoWin7->abrirDoc() . " [Convertido para Win10]";
            }

            public function guardar()
            {
                return $this->archivoWin7->guardarDoc() . " [Transformado a formato nuevo]";
            }

            public function cerrar()
            {
                return $this->archivoWin7->cerrarDoc() . " [Compatibilizado]";
            }
        }

        class GestorArchivos
        {
            public function manejar(ArchivoWin10 $archivo)
            {
                return [
                    "apertura" => $archivo->abrir(),
                    "guardado" => $archivo->guardar(),
                    "cierre" => $archivo->cerrar()
                ];
            }
        }

        if (isset($_POST['procesar'])) {
            $fileType = $_POST['fileType'];
            $osVersion = $_POST['osVersion'];

            try {
                $gestor = new GestorArchivos();

                if ($osVersion === 'win10') {
                    switch ($fileType) {
                        case 'word':
                            $archivo = new WordWin10();
                            break;
                        default:
                            $archivo = new WordWin10();
                    }

                    $resultado = $gestor->manejar($archivo);
                } else {
                    switch ($fileType) {
                        case 'word':
                            $archivoWin7 = new WordWin7();
                            break;
                        default:
                            $archivoWin7 = new WordWin7();
                    }

                    $adapter = new AdaptadorWin7($archivoWin7);
                    $resultado = $gestor->manejar($adapter);
                }

                echo '<div class="result">';
                echo '<h3>Resultado</h3>';
                echo '<p><span class="success">Sistema:</span> ' . ($osVersion === 'win10' ? 'Windows 10' : 'Windows 7') . '</p>';
                echo '<p><span class="success">Archivo:</span> ' . ucfirst($fileType) . '</p>';
                echo '<p><span class="success">Apertura:</span> ' . $resultado['apertura'] . '</p>';
                echo '<p><span class="success">Guardado:</span> ' . $resultado['guardado'] . '</p>';
                echo '<p><span class="success">Cierre:</span> ' . $resultado['cierre'] . '</p>';
                echo '</div>';
            } catch (Exception $e) {
                echo '<div class="result">';
                echo '<p><span class="error">Error:</span> ' . $e->getMessage() . '</p>';
                echo '</div>';
            }
        }
        ?>

    </div>
</body>

</html>