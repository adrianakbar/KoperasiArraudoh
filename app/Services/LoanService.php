<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\LoanPayment;

class LoanService
{
    /**
     * Create a new class instance.
     */
    public function generatePaymentSchedule(Loan $loan): void
    {
        $loan->payments()->delete();

        $principalPerMonth = $loan->principal_amount / $loan->tenor_months;
        $totalInterest = $loan->total_payment - $loan->principal_amount;
        $interestPerMonth = $totalInterest / $loan->tenor_months;

        for ($i = 1; $i <= $loan->tenor_months; $i++) {
            LoanPayment::create([
                'cooperation_id' => $loan->cooperation_id,
                'loan_id' => $loan->id,
                'payment_number' => $loan->loan_number . '/' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'installment_number' => $i,
                'due_date' => $loan->application_date->addMonths($i),
                'principal_amount' => $principalPerMonth,
                'interest_amount' => $interestPerMonth,
                'total_amount' => $loan->monthly_payment,
                'status' => 'pending',
            ]);
        }
    }
}
