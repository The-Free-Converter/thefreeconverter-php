<?php

namespace TheFreeConverter;

/**
 * Financial and mathematical calculation utilities.
 * https://thefreeconverter.com/finance-calculators
 */
class Calculators
{
    /**
     * Calculate percentage change between two values.
     */
    public static function percentageChange(float $initial, float $final): float
    {
        if ($initial == 0.0) {
            throw new \InvalidArgumentException('Initial value cannot be zero.');
        }
        return round((($final - $initial) / abs($initial)) * 100.0, 4);
    }

    /**
     * Calculate compound interest with optional monthly contributions.
     */
    public static function compoundInterest(array $params): array
    {
        $principal = (float)($params['principal'] ?? 0);
        $annualRatePercent = (float)($params['annualRatePercent'] ?? 0);
        $years = (float)($params['years'] ?? 1);
        $compoundingFrequency = (int)($params['compoundingFrequency'] ?? 12);
        $monthlyContribution = (float)($params['monthlyContribution'] ?? 0);

        $r = $annualRatePercent / 100.0;
        $n = $compoundingFrequency;
        $t = $years;

        $fvPrincipal = $principal * pow(1.0 + ($r / $n), $n * $t);

        $fvContributions = 0.0;
        $totalContributions = $monthlyContribution * 12 * $t;
        if ($monthlyContribution > 0 && $r > 0) {
            $ratePerPeriod = $r / 12.0;
            $totalMonths = (int)($t * 12);
            $fvContributions = $monthlyContribution * ((pow(1.0 + $ratePerPeriod, $totalMonths) - 1.0) / $ratePerPeriod);
        }

        $futureValue = $fvPrincipal + $fvContributions;
        $totalInvested = $principal + $totalContributions;
        $totalInterest = $futureValue - $totalInvested;

        return [
            'initialPrincipal' => round($principal, 2),
            'totalContributions' => round($totalContributions, 2),
            'totalInvested' => round($totalInvested, 2),
            'totalInterest' => round($totalInterest, 2),
            'futureValue' => round($futureValue, 2)
        ];
    }

    /**
     * Calculate Value Added Tax (VAT).
     */
    public static function vat(float $amount, float $ratePercent = 20.0, string $mode = 'add'): array
    {
        $rate = $ratePercent / 100.0;
        if ($mode === 'add') {
            $vat = $amount * $rate;
            return [
                'netAmount' => round($amount, 2),
                'vatAmount' => round($vat, 2),
                'grossAmount' => round($amount + $vat, 2)
            ];
        } elseif ($mode === 'extract') {
            $net = $amount / (1.0 + $rate);
            return [
                'netAmount' => round($net, 2),
                'vatAmount' => round($amount - $net, 2),
                'grossAmount' => round($amount, 2)
            ];
        }
        throw new \InvalidArgumentException("Mode must be 'add' or 'extract'.");
    }
}
