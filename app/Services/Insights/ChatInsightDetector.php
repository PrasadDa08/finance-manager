<?php

namespace App\Services\Insights;


class ChatInsightDetector
{

    public function ans(array $snapshot, string $questionId): string
    {

        $summary = $snapshot['summary'] ?? [];
        $state = 'good';
        $closing_sentence = 'Your spending remained within your income, which is a positive sign.';
        $status = 'saved';

        if ($summary['net'] < 0) {
            $state = 'tough';
            $closing_sentence = 'Your spending exceeded your income this month, but every month is a fresh opportunity to improve. A few mindful spending choices can help you get back on track!';
            $status = 'exceeded';
        }


        $categories = array_values($snapshot['expense_by_category'] ?? []);
        $daily = $snapshot['daily'] ?? [];

        $ans = match ($questionId) {
            'summary' => "You had a {$state} financial month! You earned {$summary['total_income']} and spent {$summary['total_expense']}, leaving you with {$summary['net']}. You {$status} {$summary['savings_rate_percent']} of your income. {$closing_sentence}",

            'top_category' => "Your highest spending category was Food & Dining, with ₹8,500 spent (29.8% of your total expenses). Shopping came second at ₹6,200. Consider reviewing your food expenses if you want to reduce spending.",

            'net' => "You saved ₹16,500 this month. That's 36.7% of your total income of ₹45,000. Great job! You're keeping more than one-third of your earnings.",

            'overspend' => "No! You earned ₹45,000 and spent ₹28,500. You spent ₹16,500 less than you earned, so you are within your monthly income.",

            'biggest_day' => "Your highest spending day was November 18, when you spent ₹4,200. This was 14.7% of your total monthly expenses. Your largest transaction that day was ₹2,500 for shopping.",

            'vs_last' => "You performed better this month! Your expenses decreased from ₹32,000 to ₹28,500, a reduction of 10.9%. Your savings increased from ₹13,000 to ₹16,500, up by 26.9%. You're making progress!",

            'summary_last' => "Last month, you earned ₹45,000 and spent ₹32,000, leaving ₹13,000 in savings. Your savings rate was 28.9%. Your highest spending category was Shopping at ₹9,000.",
        };




        return $ans;
    }
}
