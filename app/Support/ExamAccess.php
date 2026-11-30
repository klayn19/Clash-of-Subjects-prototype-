<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;

class ExamAccess
{
    public static function allows(
        mixed $access,
        int $classId,
        string $subject,
        int $quarter,
        int $sequenceNumber
    ): bool {
        $scope = self::scope($access);

        return $scope !== null
            && $scope['class_id'] === $classId
            && $scope['subject'] === strtolower(trim($subject))
            && $scope['quarter'] === $quarter
            && $scope['sequence_number'] === $sequenceNumber;
    }

    public static function restrictExamQuestions(Builder $query, mixed $access): Builder
    {
        $scope = self::scope($access);

        return $query->where(function (Builder $pool) use ($scope): void {
            $pool->whereRaw('LOWER(type) <> ?', ['exam'])
                ->orWhere(function (Builder $exam) use ($scope): void {
                    $exam->whereRaw('LOWER(type) = ?', ['exam'])
                        ->where(function (Builder $available) use ($scope): void {
                            $available->whereNull('class_id');

                            if ($scope !== null) {
                                $available->orWhere(function (Builder $granted) use ($scope): void {
                                    $granted->where('class_id', $scope['class_id'])
                                        ->whereRaw('LOWER(subject) = ?', [$scope['subject']])
                                        ->where('quarter', $scope['quarter'])
                                        ->where('sequence_number', $scope['sequence_number']);
                                });
                            }
                        });
                });
        });
    }

    private static function scope(mixed $access): ?array
    {
        if (!is_array($access) || !isset(
            $access['class_id'],
            $access['subject'],
            $access['quarter'],
            $access['sequence_number']
        )) {
            return null;
        }

        $scope = [
            'class_id' => (int) $access['class_id'],
            'subject' => strtolower(trim((string) $access['subject'])),
            'quarter' => (int) $access['quarter'],
            'sequence_number' => (int) $access['sequence_number'],
        ];

        return $scope['class_id'] > 0
            && $scope['subject'] !== ''
            && $scope['quarter'] > 0
            && $scope['sequence_number'] > 0
                ? $scope
                : null;
    }
}
