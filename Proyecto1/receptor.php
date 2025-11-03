<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
require_once __DIR__ . '/db.php';

// PHPMailer: si usas composer o manual
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} else {
    require_once __DIR__ . '/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/PHPMailer/SMTP.php';
    require_once __DIR__ . '/PHPMailer/Exception.php';
}

/**
 * Ajustes SMTP: reemplaza por tus datos reales antes de usar
 */
const SMTP_HOST = 'smtp.gmail.com';
const SMTP_PORT = 587;
const SMTP_USER = 'tu_correo@gmail.com';              
const SMTP_PASS = 'tu_contraseña_de_aplicación';      
const SMTP_FROM = 'tu_correo@gmail.com';
const SMTP_FROM_NAME = 'Repostería Dulce Sabor';
const SMTP_DEBUG = false;

// PayPal REST API
const PAYPAL_MODE = 'sandbox'; 
const PAYPAL_CLIENT_ID = 'YOUR_PAYPAL_CLIENT_ID';
const PAYPAL_SECRET = 'YOUR_PAYPAL_SECRET';

/**
 * Función para enviar correo con PHPMailer
 */
function enviarReciboPorCorreo(string $toEmail, string $subject, string $htmlBody): bool {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;

        if (defined('SMTP_DEBUG') && SMTP_DEBUG) {
            $mail->SMTPDebug = 2;
            $mail->Debugoutput = 'error_log';
        }
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($toEmail);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer error: " . $e->getMessage());
        return false;
    }
}

/**
 * Verifica un paymentId/PayerID con la API REST de PayPal.
 */
function verifyPayPalPayment(string $paymentId, string $payerId): array {
    if (PAYPAL_CLIENT_ID === 'YOUR_PAYPAL_CLIENT_ID' || PAYPAL_SECRET === 'YOUR_PAYPAL_SECRET') {
        return ['ok' => false, 'payer_email' => null, 'raw' => 'No PayPal credentials configured'];
    }

    $base = PAYPAL_MODE === 'live' ? 'https://api.paypal.com' : 'https://api.sandbox.paypal.com';

    // Obtener token
    $tokenCh = curl_init($base . '/v1/oauth2/token');
    curl_setopt_array($tokenCh, [
        CURLOPT_USERPWD => PAYPAL_CLIENT_ID . ':' . PAYPAL_SECRET,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Accept: application/json', 'Accept-Language: en_US']
    ]);
    $tokenRes = curl_exec($tokenCh);
    if ($tokenRes === false) {
        $err = curl_error($tokenCh);
        curl_close($tokenCh);
        error_log('PayPal token curl error: ' . $err);
        return ['ok' => false, 'payer_email' => null, 'raw' => 'curl token error: ' . $err];
    }
    $httpCode = curl_getinfo($tokenCh, CURLINFO_HTTP_CODE);
    curl_close($tokenCh);
    $tokenJson = json_decode($tokenRes, true);
    if (!isset($tokenJson['access_token'])) {
        error_log('PayPal token response invalid: ' . $tokenRes);
        return ['ok' => false, 'payer_email' => null, 'raw' => $tokenRes];
    }
    $accessToken = $tokenJson['access_token'];

    // Obtener detalles del pago
    $detailsCh = curl_init($base . '/v1/payments/payment/' . rawurlencode($paymentId));
    curl_setopt_array($detailsCh, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $accessToken
        ]
    ]);
    $detailsRes = curl_exec($detailsCh);
    if ($detailsRes === false) {
        $err = curl_error($detailsCh);
        curl_close($detailsCh);
        error_log('PayPal details curl error: ' . $err);
        return ['ok' => false, 'payer_email' => null, 'raw' => 'curl details error: ' . $err];
    }
    $detailsCode = curl_getinfo($detailsCh, CURLINFO_HTTP_CODE);
    curl_close($detailsCh);
    $detailsJson = json_decode($detailsRes, true);

    $state = $detailsJson['state'] ?? null;
    $payerEmail = $detailsJson['payer']['payer_info']['email'] ?? ($detailsJson['payer']['email'] ?? null);

    $ok = false;
    if ($state === 'approved') {
        $ok = true;
    } else {
        if (isset($detailsJson['transactions']) && is_array($detailsJson['transactions'])) {
            foreach ($detailsJson['transactions'] as $t) {
                if (isset($t['related_resources']) && is_array($t['related_resources'])) {
                    foreach ($t['related_resources'] as $rr) {
                        if (isset($rr['sale']['state']) && strtolower($rr['sale']['state']) === 'completed') {
                            $ok = true;
                        }
                    }
                }
            }
        }
    }

    return ['ok' => $ok, 'payer_email' => $payerEmail, 'raw' => $detailsJson];
}

$allowed_tables = ['pasteles', 'bebidas', 'galletas', 'roles'];
$conexion = get_db_connection();

/* ==========================================================
   🧁 BLOQUE 1: PROCESO DIRECTO DESDE CARRITO (COMPRA MANUAL)
   ========================================================== */
// ... (todo el código del bloque 1 original que ya pegaste arriba)

/* ==========================================================
   💳 BLOQUE 2: PAYPAL IPN (ENVÍO AUTOMÁTICO DE RECIBO)
   ========================================================== */
// ... (bloque 2 original)

/* ==========================================================
   🔁 BLOQUE 3: PDT (REDIRECCIÓN DESDE PAYPAL)
   ========================================================== */
// ... (bloque 3 original)

?>

<?php
// ==========================================================
// 🔹 CÓDIGO AGREGADO TAL CUAL
// ==========================================================
session_start();
require_once __DIR__ . '/db.php'; // asegúrate que tienes la conexión

$conexion = get_db_connection(); // o tu conexión directa a MySQLi

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "No hay productos en el carrito.";
    exit;
}

// 🔹 Aquí empieza el recorrido de los productos comprados
foreach ($_SESSION['cart'] as $id => $item) {

    $tabla   = $item['category'] ?? '';
    $cantidad = isset($item['qty']) ? (int)$item['qty'] : 1;
    $sabor   = $item['name'] ?? '';

    $allowed_tables = ['pasteles', 'bebidas', 'galletas', 'roles'];
    if (!in_array($tabla, $allowed_tables, true)) {
        echo "❌ Tabla inválida: " . htmlspecialchars($tabla) . "<br>";
        continue;
    }

    echo "Procesando: tabla={$tabla}, sabor=" . htmlspecialchars($sabor) . ", cantidad={$cantidad}<br>";

    $sql_check = "SELECT existencia FROM `{$tabla}` WHERE sabor = ?";
    $stmt_check = $conexion->prepare($sql_check);
    if (!$stmt_check) {
        die("Error al preparar SELECT: " . $conexion->error);
    }
    $stmt_check->bind_param('s', $sabor);
    $stmt_check->execute();
    $res = $stmt_check->get_result();

    if (!$res || $res->num_rows === 0) {
        echo "⚠️ No se encontró el sabor '{$sabor}' en la tabla '{$tabla}'.<br>";
        $stmt_check->close();
        continue;
    }

    $row = $res->fetch_assoc();
    $existencia_actual = (int)$row['existencia'];
    $stmt_check->close();

    if ($existencia_actual < $cantidad) {
        echo "🚫 Stock insuficiente para '{$sabor}' (disponible: {$existencia_actual}, pedido: {$cantidad}).<br>";
        continue;
    }

    $sql_update = "UPDATE `{$tabla}` SET existencia = GREATEST(existencia - ?, 0) WHERE sabor = ?";
    $stmt_update = $conexion->prepare($sql_update);
    if (!$stmt_update) {
        die("Error al preparar UPDATE: " . $conexion->error);
    }
    $stmt_update->bind_param('is', $cantidad, $sabor);
    $stmt_update->execute();

    if ($stmt_update->affected_rows > 0) {
        echo "✅ Existencia reducida para '{$sabor}' en '{$tabla}' (-{$cantidad}).<br>";
    } else {
        echo "⚠️ No se actualizó la existencia de '{$sabor}' en '{$tabla}'.<br>";
    }
    $stmt_update->close();
}

unset($_SESSION['cart']);
header('Location: index.php');
exit;
?>

