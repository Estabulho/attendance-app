<?php
declare(strict_types=1);

/**
 * Acesso aos registos de assiduidade (MySQL via PDO).
 */
final class AttendanceRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public static function fromEnv(): self
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            getenv('DB_HOST') ?: '127.0.0.1',
            getenv('DB_NAME') ?: 'attendance_app'
        );

        $pdo = new PDO($dsn, getenv('DB_USER') ?: 'root', getenv('DB_PASS') ?: '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        return new self($pdo);
    }

    public function record(int $userId, string $type, ?float $latitude, ?float $longitude): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO attendance_records (user_id, type, latitude, longitude)
             VALUES (:user_id, :type, :latitude, :longitude)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'type' => $type,
            'latitude' => $latitude,
            'longitude' => $longitude,
        ]);
    }

    /** @return array<int, array<string, mixed>> */
    public function historyForUser(int $userId, int $limit = 50): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, type, latitude, longitude, recorded_at
             FROM attendance_records
             WHERE user_id = :user_id
             ORDER BY recorded_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue('user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
