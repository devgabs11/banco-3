<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
echo "<a href= 'inicio.php' style='color:gray;text-decoration:none;font-wheight:bold;'>HOME</a>";
echo"<b><font color='gray'> |</font></b>";

echo "<a href= 'clientes.php' style='color:gray;text-decoration:none;font-wheight:bold;'>CLIENTES</a>";
echo"<b><font color='gray'> |</font></b>";

echo "<a href= 'SALGADOS.php' style='color:gray;text-decoration:none;font-wheight:bold;'>SALGADOS</a>";
echo"<b><font color='gray'> |</font></b>";

echo "<a href= 'pedidos.php' style='color:gray;text-decoration:none;font-wheight:bold;'>PEDIDOS</a>";
echo"<b><font color='gray'> |</font></b>";
?>