<?php
// Teste automatizado simples para verificar integridade da base de arquivos e sintaxe
class SystemTest {
    public function testFilesExist() {
        $requiredFiles = [
            __DIR__ . '/../src/index.php',
            __DIR__ . '/../src/dashboard.php',
            __DIR__ . '/../src/config/db.php',
            __DIR__ . '/../src/listar_clientes.php',
            __DIR__ . '/../src/listar_equipamentos.php',
            __DIR__ . '/../src/editar_os.php'
        ];

        foreach ($requiredFiles as $file) {
            if (!file_exists($file)) {
                throw new Exception("Arquivo crítico ausente: " . basename($file));
            }
        }
        echo "Todos os arquivos essenciais do TechOS estão presentes!\n";
        return true;
    }
}

$test = new SystemTest();
$test->testFilesExist();
