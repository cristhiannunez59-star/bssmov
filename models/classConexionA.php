<?php
class ConexionA {
	private $host = '127.0.0.1';
	private $usuario = 'SYSDBA';
	private $contrasena = 'masterkey';
	private $base_datos = 'C:/BSS/BD/ARCHIVO.FDB';
	private $role = 'adminsys';
	private $charset = 'UTF8';
	private $conexion;


	public function __construct() {
	  $this->conexion = ibase_connect(
		  $this->host . ':' . $this->base_datos,
		  $this->usuario,
		  $this->contrasena,
		  $this->charset,
		  0,
		  3,
		  $this->role
	  );
	  if (!$this->conexion) {
		die('No se pudo conectar a la base de datos: ' . ibase_errmsg());
	  }
	
	}

	public function obtenerConexion() {
	  return $this->conexion;
	}

	public function ejecutarConsulta($consulta) {
	  $resultado = ibase_query($this->conexion, $consulta);
	  
	  if (!$resultado) {
		die('Error en la consulta: ' . ibase_errmsg());
	  }
	  
	  return $resultado;
	}
	
	public function cerrarConexion() {
	  ibase_close($this->conexion);
	}
}

?>
