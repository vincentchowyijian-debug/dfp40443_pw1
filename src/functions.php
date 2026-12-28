<?php
namespace CourtBook;

function courts(): array {
    return [
        'B1' => ['name' => 'Badminton Court', 'rate' => 15.00],
        'F1' => ['name' => 'Futsal Court',    'rate' => 60.00],
        'T1' => ['name' => 'Tennis Court',    'rate' => 25.00],
    ];
}

function fee(string $id, int $hours): float {
    $courts = courts();
    if (!isset($courts[$id])) throw new \InvalidArgumentException('Please choose a valid court.');
    if ($hours < 1 || $hours > 4) throw new \InvalidArgumentException('Hours must be 1 to 4.');
    return $courts[$id]['rate'] * $hours;
}

function validate(array $in): array {
    $b = [
        'court' => (string)($in['court'] ?? ''),
        'date'  => (string)($in['date'] ?? ''),
        'start' => filter_var($in['start'] ?? '', FILTER_VALIDATE_INT),
        'hours' => filter_var($in['hours'] ?? '', FILTER_VALIDATE_INT),
    ];
    $d = \DateTime::createFromFormat('Y-m-d', $b['date']);
    if (!$d || $d->format('Y-m-d') !== $b['date'] || $b['date'] < date('Y-m-d'))
        throw new \InvalidArgumentException('Choose today or a future date.');
    if ($b['start'] === false || $b['hours'] === false || $b['start'] < 8
        || $b['start'] + $b['hours'] > 22)
        throw new \InvalidArgumentException('Bookings must be between 8:00 and 22:00.');
    $b['fee'] = fee($b['court'], $b['hours']);
    return $b;
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }