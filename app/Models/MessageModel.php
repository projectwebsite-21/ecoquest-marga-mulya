<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDOException;

final class MessageModel
{
    public function create(array $data): string
    {
        $pdo = Database::getConnection();
        $ticketCode = 'EQ-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $hasProposal = !empty($data['target_statistic_id']) && $data['proposed_value'] !== null;

        $params = [
            $ticketCode,
            $data['sender_name'],
            $data['sender_contact'],
            $data['category'],
            $hasProposal ? (int) $data['target_statistic_id'] : null,
            $hasProposal ? (float) $data['proposed_value'] : null,
            $hasProposal ? 'pending' : 'none',
            $data['subject'],
            $data['message'],
            $data['evidence_image'] ?? null,
            'baru',
            date('Y-m-d H:i:s'),
        ];

        $sql = 'INSERT INTO public_messages (ticket_code, sender_name, sender_contact, category, target_statistic_id, proposed_value, approval_status, subject, message, evidence_image, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';

        try {
            $pdo->prepare($sql)->execute($params);
        } catch (PDOException $e) {
            // Auto-repair skema jika tabel di Cloud DB tertinggal versi lama
            $this->ensureColumns();
            $pdo->prepare($sql)->execute($params);
        }

        return $ticketCode;
    }

    private function ensureColumns(): void
    {
        $pdo = Database::getConnection();
        $cols = $pdo->query("SHOW COLUMNS FROM public_messages")->fetchAll(\PDO::FETCH_COLUMN);
        $pdo->exec("ALTER TABLE public_messages MODIFY COLUMN category ENUM('layanan_umum','infrastruktur','wisata_umkm','lingkungan','saran','usulan_data') NOT NULL DEFAULT 'layanan_umum'");

        if (!in_array('target_statistic_id', $cols, true)) {
            $pdo->exec("ALTER TABLE public_messages ADD COLUMN target_statistic_id INT UNSIGNED NULL AFTER category");
        }
        if (!in_array('proposed_value', $cols, true)) {
            $pdo->exec("ALTER TABLE public_messages ADD COLUMN proposed_value DECIMAL(12,2) NULL AFTER target_statistic_id");
        }
        if (!in_array('approval_status', $cols, true)) {
            $pdo->exec("ALTER TABLE public_messages ADD COLUMN approval_status ENUM('none','pending','approved','rejected') NOT NULL DEFAULT 'none' AFTER proposed_value");
        }
        if (!in_array('evidence_image', $cols, true)) {
            $pdo->exec("ALTER TABLE public_messages ADD COLUMN evidence_image MEDIUMTEXT NULL AFTER message");
        }
    }

    public function findByTicket(string $ticketCode): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT m.*, s.label AS stat_label, s.unit AS stat_unit
             FROM public_messages m
             LEFT JOIN statistic_items s ON m.target_statistic_id = s.id
             WHERE m.ticket_code = ? LIMIT 1'
        );
        $stmt->execute([trim($ticketCode)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function all(): array
    {
        return Database::getConnection()->query(
            'SELECT m.*, s.label AS stat_label, s.value_number AS current_stat_value, s.unit AS stat_unit, s.domain AS stat_domain
             FROM public_messages m
             LEFT JOIN statistic_items s ON m.target_statistic_id = s.id
             ORDER BY m.id DESC'
        )->fetchAll();
    }

    public function countNew(): int
    {
        return (int) Database::getConnection()
            ->query("SELECT COUNT(*) FROM public_messages WHERE status = 'baru' OR approval_status = 'pending'")
            ->fetchColumn();
    }

    public function getTicketStatistics(): array
    {
        $pdo = Database::getConnection();
        $rows = $pdo->query('SELECT status, COUNT(*) AS total FROM public_messages GROUP BY status')->fetchAll();
        $byStatus = ['baru' => 0, 'diproses' => 0, 'selesai' => 0];
        foreach ($rows as $r) {
            $byStatus[$r['status']] = (int) $r['total'];
        }
        $total = array_sum($byStatus);

        $catRows = $pdo->query('SELECT category, COUNT(*) AS total FROM public_messages GROUP BY category ORDER BY total DESC')->fetchAll();

        return [
            'total' => $total,
            'baru' => $byStatus['baru'],
            'diproses' => $byStatus['diproses'],
            'selesai' => $byStatus['selesai'],
            'by_category' => $catRows,
        ];
    }

    public function updateReply(int $id, string $status, string $reply): void
    {
        $stmt = Database::getConnection()->prepare('UPDATE public_messages SET status = ?, admin_reply = ? WHERE id = ?');
        $stmt->execute([$status, $reply, $id]);
    }

    public function approveAndApply(int $id, string $adminReply): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM public_messages WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $msg = $stmt->fetch();

        if (!$msg || $msg['approval_status'] !== 'pending' || empty($msg['target_statistic_id'])) {
            return false;
        }

        $pdo->beginTransaction();
        try {
            $updStat = $pdo->prepare('UPDATE statistic_items SET value_number = ? WHERE id = ?');
            $updStat->execute([(float) $msg['proposed_value'], (int) $msg['target_statistic_id']]);

            $replyText = $adminReply !== '' ? $adminReply : 'Usulan pembaruan data telah diverifikasi dan disetujui oleh Admin Desa. Data statistik website sudah diperbarui.';
            $updMsg = $pdo->prepare("UPDATE public_messages SET status = 'selesai', approval_status = 'approved', admin_reply = ? WHERE id = ?");
            $updMsg->execute([$replyText, $id]);

            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function rejectProposal(int $id, string $adminReply): void
    {
        $replyText = $adminReply !== '' ? $adminReply : 'Mohon maaf, usulan pembaruan data belum dapat disetujui setelah verifikasi lapangan.';
        $stmt = Database::getConnection()->prepare("UPDATE public_messages SET status = 'selesai', approval_status = 'rejected', admin_reply = ? WHERE id = ?");
        $stmt->execute([$replyText, $id]);
    }

    public function delete(int $id): void
    {
        Database::getConnection()->prepare('DELETE FROM public_messages WHERE id = ?')->execute([$id]);
    }
}