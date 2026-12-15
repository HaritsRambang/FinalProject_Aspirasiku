<?php

namespace App\Enums;

enum ComplaintStatus: string
{
    case Submitted = 'submitted';
    case Verified = 'verified';
    case Processing = 'processing';
    case Resolved = 'resolved';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Submitted => 'Diajukan', self::Verified => 'Terverifikasi',
            self::Processing => 'Diproses', self::Resolved => 'Selesai',
            self::Rejected => 'Ditolak', self::Cancelled => 'Dibatalkan',
        };
    }

    public function next(): array
    {
        return match ($this) {
            self::Submitted => [self::Verified, self::Rejected, self::Cancelled],
            self::Verified => [self::Processing], self::Processing => [self::Resolved],
            default => [],
        };
    }
}
