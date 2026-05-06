<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $sheet->exam_title }} - Print</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --font-main: 'Hind Siliguri', sans-serif;
        }
        body {
            font-family: var(--font-main);
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
            font-size: 16px;
            line-height: 1.5;
        }
        .print-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            background: white;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .school-name {
            font-size: 22px;
            font-weight: 700;
            margin: 0 0 5px 0;
        }
        .exam-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0 0 5px 0;
        }
        .class-subject {
            font-size: 16px;
            font-weight: 600;
            margin: 0;
        }
        .student-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            font-size: 16px;
            font-weight: 600;
        }
        .student-info div {
            border-bottom: 1px dotted #000;
            flex-grow: 1;
        }
        .student-info .label {
            border: none;
            flex-grow: 0;
            white-space: nowrap;
            margin-right: 5px;
        }
        .student-info-left {
            display: flex;
            width: 70%;
        }
        .student-info-right {
            display: flex;
            width: 25%;
            margin-left: 5%;
        }
        .section-title {
            font-size: 18px;
            font-weight: 700;
            margin-top: 25px;
            margin-bottom: 15px;
        }
        .question-item {
            margin-bottom: 10px;
            padding-left: 20px;
            position: relative;
        }
        .question-item .q-num {
            position: absolute;
            left: 0;
            top: 0;
        }
        .answer-blank {
            font-weight: bold;
            text-decoration: underline;
        }
        .matching-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .matching-table th, .matching-table td {
            border: 1px solid #000;
            padding: 8px 12px;
            text-align: left;
        }
        .matching-table th {
            text-align: center;
            font-weight: 700;
        }
        .matching-answers {
            margin-top: 20px;
        }
        .matching-answers p {
            margin: 5px 0;
        }

        /* Non-print controls */
        .no-print {
            text-align: center;
            padding: 20px;
            background: #f3f4f6;
            border-bottom: 1px solid #e5e7eb;
        }
        .no-print button {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            font-family: inherit;
        }
        .no-print button:hover {
            background: #4338ca;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white;
            }
            .print-container {
                padding: 0;
                margin: 0;
                width: 100%;
                max-width: 100%;
            }
            /* A4 size optimization */
            @page {
                size: A4;
                margin: 20mm;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button onclick="window.print()">Print Question Paper / Save as PDF</button>
        <p style="margin-top: 10px; color: #4b5563; font-size: 14px;">Tip: When saving as PDF, ensure "Background graphics" is enabled if you want to keep styles intact.</p>
    </div>

    <div class="print-container">
        <!-- Header -->
        <div class="header">
            @if($sheet->school_name)
                <h1 class="school-name">{{ $sheet->school_name }}</h1>
            @endif
            <h2 class="exam-title">{{ $sheet->exam_title }}</h2>
            <p class="class-subject">
                {{ $sheet->version === 'Bangla' ? 'শ্রেণী' : 'Class' }}: {{ $sheet->class_name }}, 
                {{ $sheet->version === 'Bangla' ? 'বিষয়' : 'Subject' }}: {{ $sheet->subject }}
                @if($sheet->chapter)
                    , {{ $sheet->version === 'Bangla' ? 'অধ্যায়' : 'Chapter' }}: {{ $sheet->chapter }}
                @endif
            </p>
        </div>

        <!-- Student Info -->
        <div class="student-info">
            <div class="student-info-left">
                <span class="label">{{ $sheet->version === 'Bangla' ? 'নাম' : 'Name' }}:</span>
                <div></div>
            </div>
            <div class="student-info-right">
                <span class="label">{{ $sheet->version === 'Bangla' ? 'তারিখ' : 'Date' }}:</span>
                <div></div>
            </div>
        </div>

        @php
            $isBangla = $sheet->version === 'Bangla';
            
            $bengaliNumbers = ['১', '২', '৩', '৪', '৫', '৬', '৭', '৮'];
            $englishNumbers = ['1', '2', '3', '4', '5', '6', '7', '8'];
            $numbers = $isBangla ? $bengaliNumbers : $englishNumbers;

            $bengaliLetters = ['ক', 'খ', 'গ', 'ঘ', 'ঙ', 'চ', 'ছ', 'জ', 'ঝ', 'ঞ', 'ট', 'ঠ'];
            $englishLetters = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l'];
            $letters = $isBangla ? $bengaliLetters : $englishLetters;

            $romanNumerals = ['i', 'ii', 'iii', 'iv', 'v', 'vi', 'vii', 'viii'];
            $sectionCounter = 0;

            $labels = [
                'mcq' => $isBangla ? 'সঠিক উত্তরটি খাতায় লিখ:' : 'Choose the correct answer:',
                'fib' => $isBangla ? 'শূন্যস্থান পূরণ:' : 'Fill in the blanks:',
                'tf' => $isBangla ? 'নিচের বাক্যটিতে সত্য হলে সত্য লিখ এবং মিথ্যা হলে মিথ্যা লিখ।' : 'Write True or False for the following sentences.',
                'sa' => $isBangla ? 'নিচের সংক্ষিপ্ত প্রশ্নের উত্তর দাও।' : 'Answer the following short questions.',
                'matching' => $isBangla ? 'বাম ডান মিলকরণ' : 'Match the following items',
                'bq' => $isBangla ? 'বর্ণনামূলক প্রশ্নের উত্তর দাও:' : 'Answer the following broad questions:',
                'ans' => $isBangla ? 'উত্তর' : 'Ans',
                'left' => $isBangla ? 'বাম' : 'Left',
                'right' => $isBangla ? 'ডান' : 'Right',
            ];

            // Group questions
            $fillInBlanks = $sheet->questions->where('type', 'fill_in_blanks');
            $trueFalse = $sheet->questions->where('type', 'true_false');
            $shortAnswers = $sheet->questions->where('type', 'short_answer');
            $matching = $sheet->questions->where('type', 'matching');
            $mcqs = $sheet->questions->where('type', 'mcq');
            $broadQuestions = $sheet->questions->where('type', 'broad_question');
        @endphp

        <!-- MCQ Section -->
        @if($mcqs->isNotEmpty())
            <div class="section-title">{{ $numbers[$sectionCounter++] }}) {{ $labels['mcq'] }}</div>
            @foreach($mcqs as $q)
                <div class="question-item" style="margin-bottom: 15px;">
                    <span class="q-num">{{ $letters[$loop->index] }})</span>
                    {{ $q->content['question'] }}
                    <div style="display: flex; flex-wrap: wrap; margin-top: 5px; padding-left: 10px;">
                        @foreach(($q->content['options'] ?? []) as $optIdx => $option)
                            <div style="width: 25%; min-width: 150px; font-size: 15px;">
                                {{ $romanNumerals[$optIdx] }}) {{ $option }}
                            </div>
                        @endforeach
                    </div>
                    <div style="margin-top: 5px; font-size: 14px; font-style: italic;">
                        @if($mode === 'sheet')
                            {{ $labels['ans'] }}: {{ $q->content['options'][$q->content['answer_index'] ?? 0] ?? '' }}
                        @endif
                    </div>
                </div>
            @endforeach
        @endif

        <!-- Fill in the Blanks -->
        @if($fillInBlanks->isNotEmpty())
            <div class="section-title">{{ $numbers[$sectionCounter++] }}) {{ $labels['fib'] }}</div>
            @foreach($fillInBlanks as $q)
                <div class="question-item">
                    <span class="q-num">{{ $letters[$loop->index] }})</span>
                    @php
                        $replacement = ($mode === 'sheet') ? '<span class="answer-blank">$1</span>' : '__________';
                        $text = preg_replace('/\[(.*?)\]/', $replacement, $q->content['text']);
                    @endphp
                    {!! $text !!}
                </div>
            @endforeach
        @endif

        <!-- True/False -->
        @if($trueFalse->isNotEmpty())
            <div class="section-title">{{ $numbers[$sectionCounter++] }}) {{ $labels['tf'] }}</div>
            @foreach($trueFalse as $q)
                <div class="question-item">
                    <span class="q-num">{{ $letters[$loop->index] }})</span>
                    {{ $q->content['statement'] }} 
                    @if($mode === 'sheet')
                        <b>({{ $q->content['is_true'] }})</b>
                    @endif
                </div>
            @endforeach
        @endif

        <!-- Short Answer -->
        @if($shortAnswers->isNotEmpty())
            <div class="section-title">{{ $numbers[$sectionCounter++] }}) {{ $labels['sa'] }}</div>
            @foreach($shortAnswers as $q)
                <div class="question-item" style="margin-bottom: 20px;">
                    <span class="q-num">{{ $letters[$loop->index] }})</span>
                    {{ $q->content['question'] }}<br>
                    @if($mode === 'sheet')
                        <span style="font-weight: 600;">{{ $labels['ans'] }}:</span> {{ $q->content['answer'] }}
                    @endif
                </div>
            @endforeach
        @endif

        <!-- Matching -->
        @if($matching->isNotEmpty())
            <div class="section-title">{{ $numbers[$sectionCounter++] }}) {{ $labels['matching'] }}</div>
            
            @foreach($matching as $qIndex => $q)
                @php
                    $leftItems = $q->content['left'] ?? [];
                    $rightItems = $q->content['right'] ?? [];
                    
                    // The image showed a table with randomized right items, and then the answers below.
                    // We will shuffle the right array but keep a mapping to show answers.
                    
                    $rightWithOriginalIndex = [];
                    foreach($rightItems as $idx => $val) {
                        $rightWithOriginalIndex[] = ['val' => $val, 'orig_idx' => $idx];
                    }
                    
                    // Shuffle the right column items
                    shuffle($rightWithOriginalIndex);
                @endphp

                <table class="matching-table">
                    <thead>
                        <tr>
                            <th style="width: 50%;">{{ $labels['left'] }}</th>
                            <th style="width: 50%;">{{ $labels['right'] }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leftItems as $idx => $left)
                            <tr>
                                <td>{{ $letters[$loop->index] ?? '' }}) {{ $left }}</td>
                                <td>{{ $romanNumerals[$loop->index] ?? '' }}. {{ $rightWithOriginalIndex[$loop->index]['val'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($mode === 'sheet')
                    <div class="matching-answers">
                        <div style="font-weight: 600; margin-bottom: 5px;">উত্তর:</div>
                        @foreach($leftItems as $left)
                            @php
                                $idx = $loop->index;
                                // Find the current index of the correct right item
                                $correctRightCurrentIdx = -1;
                                foreach($rightWithOriginalIndex as $currIdx => $item) {
                                    if($item['orig_idx'] == $idx) {
                                        $correctRightCurrentIdx = $currIdx;
                                        break;
                                    }
                                }
                            @endphp
                            <p>({{ $letters[$idx] }} + {{ $romanNumerals[$correctRightCurrentIdx] }}) {{ $left }} &#8594; {{ $rightItems[$idx] }}</p>
                        @endforeach
                    </div>
                @endif
            @endforeach
        @endif

        <!-- Broad Questions Section -->
        @if($broadQuestions->isNotEmpty())
            <div class="section-title">{{ $numbers[$sectionCounter++] }}) {{ $labels['bq'] }}</div>
            @foreach($broadQuestions as $q)
                <div class="question-item" style="margin-bottom: 25px;">
                    <span class="q-num">{{ $letters[$loop->index] }})</span>
                    <span style="font-weight: 600;">{{ $q->content['question'] }}</span>
                    @if($mode === 'sheet')
                        <div style="margin-top: 10px; border-left: 2px solid #eee; padding-left: 15px; color: #444;">
                            <span style="font-weight: 700;">{{ $labels['ans'] }}:</span><br>
                            {!! nl2br(e($q->content['answer'])) !!}
                        </div>
                    @else
                        {{-- Standard margin from .question-item is enough --}}
                    @endif
                </div>
            @endforeach
        @endif

    </div>
</body>
</html>
