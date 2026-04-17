<?php
session_start();
if (isset($_SESSION['user_id'])) {
    echo "Sesión activa ✅ Usuario ID: " . $_SESSION['user_id'];
} else {
    echo "⚠️ Sin sesión activa en el servidor.";
}
?>
