<?php

namespace App\Interfaces;

interface IReportService
{
    public function getOrdersByDate(string $date);

    public function getOrdersByMonth(string $month, string $year);

    public function getOrdersByYear(string $year);

    public function getClientOrdersByDate(string $date, int $clientId);

    public function getClientOrdersByMonth(string $month, string $year, int $clientId);

    public function getClientOrdersByYear(string $year, int $clientId);
}
