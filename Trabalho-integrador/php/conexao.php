<?php
class Conexao {
    private static $host = "localhost";
    private static $user = "root";
    private static $pass = "";
    private static $db = "biblioteca";
    private static $conn;

    // retorna a conexão
    public static function getConexao() {
        if (!isset(self::$conn)) {
            self::$conn = new mysqli(self::$host, self::$user, self::$pass, self::$db);
            if (self::$conn->connect_error) {
                die("Erro de conexão: " . self::$conn->connect_error);
            }
        }
        return self::$conn;
    }
}
?>