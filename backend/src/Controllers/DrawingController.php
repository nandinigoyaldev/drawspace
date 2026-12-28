<?php
declare(strict_types=1);

namespace DrawSpace\Controllers;

use DrawSpace\Helpers\Response;
use PDO;

final class DrawingController
{
    public function __construct(private PDO $pdo) {}

    public function index(array $user): void
    {
        $stmt = $this->pdo->prepare(
            'SELECT drawing_id, title, drawing_data, created_at, updated_at
             FROM drawings WHERE user_id = :user_id
             ORDER BY updated_at DESC'
        );
        $stmt->execute(['user_id' => $user['user_id']]);
        $rows = $stmt->fetchAll();
        foreach ($rows as $index => $row) {
            $rows[$index] = $this->normalizeDrawing($row);
        }
        Response::json(200, ['ok' => true, 'drawings' => $rows]);
    }

    public function show(array $user, int $id): void
    {
        $stmt = $this->pdo->prepare(
            'SELECT drawing_id, title, drawing_data, created_at, updated_at
             FROM drawings WHERE drawing_id = :id AND user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $user['user_id']]);
        $row = $stmt->fetch();
        if (!$row) {
            Response::json(404, ['ok' => false, 'error' => 'Drawing not found']); return;
        }
        $row = $this->normalizeDrawing($row);
        Response::json(200, ['ok' => true, 'drawing' => $row]);
    }

    public function create(array $user, array $input): void
    {
        $title = trim((string)($input['title'] ?? 'Untitled drawing'));
        $title = substr($title, 0, 160);
        if ($title === '') { $title = 'Untitled drawing'; }
        $data = $input['drawingData'] ?? $input['drawing_data'] ?? [];
        if (!is_array($data)) {
            Response::json(422, ['ok' => false, 'error' => 'Invalid drawing data']); return;
        }
        $stmt = $this->pdo->prepare(
            'INSERT INTO drawings (user_id, title, drawing_data)
             VALUES (:user_id, :title, CAST(:data AS jsonb))
             RETURNING drawing_id, title, drawing_data, created_at, updated_at'
        );
        $stmt->execute([
            'user_id' => $user['user_id'],
            'title' => $title,
            'data' => json_encode($data, JSON_UNESCAPED_SLASHES),
        ]);
        $row = $stmt->fetch();
        $row = $this->normalizeDrawing($row);
        Response::json(201, ['ok' => true, 'drawing' => $row]);
    }

    public function update(array $user, int $id, array $input): void
    {
        $title = trim((string)($input['title'] ?? 'Untitled drawing'));
        $title = substr($title, 0, 160);
        if ($title === '') { $title = 'Untitled drawing'; }
        $data = $input['drawingData'] ?? $input['drawing_data'] ?? null;
        if (!is_array($data)) {
            Response::json(422, ['ok' => false, 'error' => 'Invalid drawing data']); return;
        }

        $stmt = $this->pdo->prepare(
            'UPDATE drawings
             SET title = :title, drawing_data = CAST(:data AS jsonb), updated_at = CURRENT_TIMESTAMP
             WHERE drawing_id = :id AND user_id = :user_id
             RETURNING drawing_id, title, drawing_data, created_at, updated_at'
        );
        $stmt->execute([
            'title' => $title,
            'data' => json_encode($data, JSON_UNESCAPED_SLASHES),
            'id' => $id,
            'user_id' => $user['user_id'],
        ]);
        $row = $stmt->fetch();
        if (!$row) {
            Response::json(404, ['ok' => false, 'error' => 'Drawing not found']); return;
        }
        $row = $this->normalizeDrawing($row);
        Response::json(200, ['ok' => true, 'drawing' => $row]);
    }

    public function delete(array $user, int $id): void
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM drawings WHERE drawing_id = :id AND user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $user['user_id']]);
        if ($stmt->rowCount() === 0) {
            Response::json(404, ['ok' => false, 'error' => 'Drawing not found']); return;
        }
        Response::json(200, ['ok' => true, 'message' => 'Drawing deleted']);
    }

    private function normalizeDrawing(array $row): array
    {
        $data = $row['drawing_data'] ?? null;
        if (is_string($data)) {
            $data = json_decode($data, true, 512, JSON_THROW_ON_ERROR);
        }
        if (!is_array($data)) {
            throw new \UnexpectedValueException('Stored drawing data must be a JSON object');
        }

        $row['drawing_id'] = (int)$row['drawing_id'];
        $row['drawing_data'] = $data;
        return $row;
    }
}
