<?php
declare(strict_types=1);

/**
 * Attendance App — ponto de entrada.
 * Registo de entrada/saída com geolocalização (versão inicial).
 */

require __DIR__ . '/../src/AttendanceRepository.php';

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $lat = isset($_POST['latitude']) && $_POST['latitude'] !== '' ? (float) $_POST['latitude'] : null;
    $lng = isset($_POST['longitude']) && $_POST['longitude'] !== '' ? (float) $_POST['longitude'] : null;

    if (in_array($type, ['clock_in', 'clock_out'], true)) {
        // TODO: ligar ao utilizador autenticado e gravar via AttendanceRepository.
        $message = $type === 'clock_in' ? 'Entrada registada.' : 'Saída registada.';
        if ($lat !== null && $lng !== null) {
            $message .= sprintf(' Localização: %.5f, %.5f.', $lat, $lng);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Attendance App</h1>
        <p>Registo de assiduidade com geolocalização.</p>
        <?php if ($message !== null): ?>
            <p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="post" id="attendance-form">
            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">
            <button type="submit" name="type" value="clock_in">Registar entrada</button>
            <button type="submit" name="type" value="clock_out">Registar saída</button>
        </form>
    </main>
    <script src="app.js"></script>
</body>
</html>
