<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sheet;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ScienceSheetSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => Hash::make('password')]
        );

        $sheets = [
            ['title' => 'বিজ্ঞান ১ম সাময়িক', 'class' => '৩য়', 'subject' => 'বিজ্ঞান', 'version' => 'Bangla'],
            ['title' => 'Math Final Term', 'class' => '4', 'subject' => 'Mathematics', 'version' => 'English'],
            ['title' => 'ICT Half Yearly', 'class' => '৫ম', 'subject' => 'আইসিটি', 'version' => 'Bangla'],
            ['title' => 'English Monthly Test', 'class' => '2', 'subject' => 'English', 'version' => 'English'],
            ['title' => 'BGS Final Exam', 'class' => '৮ম', 'subject' => 'বাংলাদেশ ও বিশ্বপরিচয়', 'version' => 'Bangla'],
        ];

        foreach ($sheets as $s) {
            $sheet = Sheet::create([
                'user_id' => $user->id,
                'school_name' => $s['version'] === 'Bangla' ? 'শেল্টার গ্লোবাল স্কুল এন্ড কলেজ' : 'Shelter Global School',
                'exam_title' => $s['title'],
                'class_name' => $s['class'],
                'subject' => $s['subject'],
                'chapter' => $s['version'] === 'Bangla' ? 'অধ্যায় ১-৫' : 'Chapters 1-5',
                'version' => $s['version'],
                'exam_date' => $s['version'] === 'Bangla' ? '২০ মে ২০২৬' : '20 May 2026',
            ]);

            $this->seedAllTypes($sheet, $s['version']);
        }
    }

    private function seedAllTypes($sheet, $version)
    {
        $isBangla = $version === 'Bangla';
        $order = 1;

        // 1. MCQs (5)
        for ($i = 1; $i <= 5; $i++) {
            $sheet->questions()->create([
                'type' => 'mcq',
                'content' => [
                    'question' => $isBangla ? "নিচের কোনটি সঠিক উত্তর {$i}?" : "Which is the correct answer {$i}?",
                    'options' => $isBangla ? ["উত্তর ১", "উত্তর ২", "উত্তর ৩", "উত্তর ৪"] : ["Option 1", "Option 2", "Option 3", "Option 4"],
                    'answer_index' => rand(0, 3)
                ],
                'order_index' => $order++
            ]);
        }

        // 2. Fill in the blanks (5)
        for ($i = 1; $i <= 5; $i++) {
            $sheet->questions()->create([
                'type' => 'fill_in_blanks',
                'content' => [
                    'text' => $isBangla ? "আমাদের পরিবেশের একটি উপাদান হলো [উত্তর {$i}]।" : "An element of our environment is [Answer {$i}]."
                ],
                'order_index' => $order++
            ]);
        }

        // 3. True/False (5)
        for ($i = 1; $i <= 5; $i++) {
            $sheet->questions()->create([
                'type' => 'true_false',
                'content' => [
                    'statement' => $isBangla ? "এটি একটি সত্য বা মিথ্যা বাক্য নম্বর {$i}।" : "This is a true or false statement number {$i}.",
                    'is_true' => rand(0, 1) ? ($isBangla ? 'সত্য' : 'True') : ($isBangla ? 'মিথ্যা' : 'False')
                ],
                'order_index' => $order++
            ]);
        }

        // 4. Short Answer (5)
        for ($i = 1; $i <= 5; $i++) {
            $sheet->questions()->create([
                'type' => 'short_answer',
                'content' => [
                    'question' => $isBangla ? "সংক্ষিপ্ত প্রশ্ন নম্বর {$i}?" : "Short question number {$i}?",
                    'answer' => $isBangla ? "এটি সংক্ষিপ্ত প্রশ্নের উত্তর {$i}।" : "This is short answer {$i}."
                ],
                'order_index' => $order++
            ]);
        }

        // 5. Matching (1 question with 5 rows)
        $sheet->questions()->create([
            'type' => 'matching',
            'content' => [
                'left' => $isBangla ? ["বাম ১", "বাম ২", "বাম ৩", "বাম ৪", "বাম ৫"] : ["Left 1", "Left 2", "Left 3", "Left 4", "Left 5"],
                'right' => $isBangla ? ["ডান ১", "ডান ২", "ডান ৩", "ডান ৪", "ডান ৫"] : ["Right 1", "Right 2", "Right 3", "Right 4", "Right 5"]
            ],
            'order_index' => $order++
        ]);

        // 6. Broad Question (5)
        for ($i = 1; $i <= 5; $i++) {
            $sheet->questions()->create([
                'type' => 'broad_question',
                'content' => [
                    'question' => $isBangla ? "বর্ণনামূলক প্রশ্ন নম্বর {$i} এর বিস্তারিত বর্ণনা কর।" : "Describe broad question number {$i} in detail.",
                    'answer' => $isBangla ? "এটি বর্ণনামূলক প্রশ্নের একটি বিস্তারিত উত্তর {$i} যা বেশ কয়েক লাইন দীর্ঘ হতে পারে।" : "This is a detailed answer for broad question {$i} which can be several lines long."
                ],
                'order_index' => $order++
            ]);
        }
    }
}
