<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Build: ') }} {{ $sheet->exam_title }}
            </h2>
            <div class="flex gap-2 w-full sm:w-auto">
                <a href="{{ route('sheets.print', $sheet->id) }}?mode=sheet" target="_blank" class="flex-1 text-center px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition font-bold shadow-md text-sm">
                    Print Sheet
                </a>
                <a href="{{ route('sheets.print', $sheet->id) }}?mode=paper" target="_blank" class="flex-1 text-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition font-bold shadow-md text-sm">
                    Print Paper
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row gap-6">
            
            <!-- Question Form -->
            <div class="w-full md:w-1/3">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold mb-4">Add New Question</h3>

                        @if ($errors->any())
                            <div class="mb-4 text-red-600 text-sm">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('questions.store', $sheet->id) }}">
                            @csrf
                            
                            <div class="mb-4">
                                <x-input-label for="type" :value="__('Question Type')" />
                                <select id="type" name="type" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" onchange="toggleForm()">
                                    <option value="fill_in_blanks">শূন্যস্থান পূরণ (Fill in the blanks)</option>
                                    <option value="true_false">সত্য/মিথ্যা (True/False)</option>
                                    <option value="short_answer">সংক্ষিপ্ত প্রশ্ন (Short Answer)</option>
                                    <option value="matching">বাম ডান মিলকরণ (Matching)</option>
                                    <option value="mcq">সঠিক উত্তরটি বেছে নাও (Choose the correct answer)</option>
                                    <option value="broad_question">বর্ণনামূলক প্রশ্ন (Broad Question)</option>
                                </select>
                            </div>

                            <!-- Fill in Blanks Form -->
                            <div id="form-fill_in_blanks" class="question-form">
                                <x-input-label for="fib_text" :value="__('Sentence (Use [answer] for the blank)')" />
                                <x-text-input id="fib_text" name="content[text]" class="block mt-1 w-full" type="text" placeholder="e.g. এক বাইট সমান [৮] বিট।" />
                                <p class="text-xs text-gray-500 mt-1">Place the answer inside square brackets [ ].</p>
                            </div>

                            <!-- True False Form -->
                            <div id="form-true_false" class="question-form hidden">
                                <x-input-label for="tf_statement" :value="__('Statement')" />
                                <x-text-input id="tf_statement" name="content[statement]" class="block mt-1 w-full" type="text" placeholder="e.g. হার্ডডিস্কে তথ্য স্থায়ীভাবে থাকে।" />
                                
                                <x-input-label for="tf_is_true" :value="__('Answer')" class="mt-4" />
                                <select id="tf_is_true" name="content[is_true]" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                                    <option value="সত্য">সত্য (True)</option>
                                    <option value="মিথ্যা">মিথ্যা (False)</option>
                                </select>
                            </div>

                            <!-- Short Answer Form -->
                            <div id="form-short_answer" class="question-form hidden">
                                <x-input-label for="sa_question" :value="__('Question')" />
                                <x-text-input id="sa_question" name="content[question]" class="block mt-1 w-full" type="text" placeholder="e.g. বিট কী?" />
                                
                                <x-input-label for="sa_answer" :value="__('Answer')" class="mt-4" />
                                <x-text-input id="sa_answer" name="content[answer]" class="block mt-1 w-full" type="text" placeholder="e.g. কম্পিউটারের সবচেয়ে ছোট একক।" />
                            </div>

                            <!-- Matching Form -->
                            <div id="form-matching" class="question-form hidden">
                                <p class="text-sm font-semibold mb-2">Enter pairs. They will be displayed randomized.</p>
                                <div id="matching_pairs">
                                    <div class="flex flex-col sm:flex-row gap-2 mb-2">
                                        <input type="text" name="content[left][]" class="border-gray-300 rounded-md sm:w-1/2 text-sm" placeholder="Left (e.g. র‍্যাম)" />
                                        <input type="text" name="content[right][]" class="border-gray-300 rounded-md sm:w-1/2 text-sm" placeholder="Right (e.g. অস্থায়ী মেমোরি)" />
                                    </div>
                                </div>
                                <button type="button" class="text-indigo-600 text-sm mt-2" onclick="addMatchingRow()">+ Add Row</button>
                            </div>

                            <!-- MCQ Form -->
                            <div id="form-mcq" class="question-form hidden">
                                <x-input-label for="mcq_question" :value="__('Question')" />
                                <x-text-input id="mcq_question" name="content[question]" class="block mt-1 w-full" type="text" placeholder="e.g. কম্পিউটার একটি কি যন্ত্র?" />
                                
                                <div class="grid grid-cols-2 gap-2 mt-4">
                                    <div>
                                        <x-input-label for="mcq_opt1" :value="__('Option 1')" />
                                        <input type="text" name="content[options][]" class="border-gray-300 rounded-md w-full text-sm" placeholder="Option 1" />
                                    </div>
                                    <div>
                                        <x-input-label for="mcq_opt2" :value="__('Option 2')" />
                                        <input type="text" name="content[options][]" class="border-gray-300 rounded-md w-full text-sm" placeholder="Option 2" />
                                    </div>
                                    <div>
                                        <x-input-label for="mcq_opt3" :value="__('Option 3')" />
                                        <input type="text" name="content[options][]" class="border-gray-300 rounded-md w-full text-sm" placeholder="Option 3" />
                                    </div>
                                    <div>
                                        <x-input-label for="mcq_opt4" :value="__('Option 4')" />
                                        <input type="text" name="content[options][]" class="border-gray-300 rounded-md w-full text-sm" placeholder="Option 4" />
                                    </div>
                                </div>

                                <x-input-label for="mcq_answer" :value="__('Correct Answer Index (1-4)')" class="mt-4" />
                                <select id="mcq_answer" name="content[answer_index]" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                                    <option value="0">Option 1</option>
                                    <option value="1">Option 2</option>
                                    <option value="2">Option 3</option>
                                    <option value="3">Option 4</option>
                                </select>
                            </div>

                            <!-- Broad Question Form -->
                            <div id="form-broad_question" class="question-form hidden">
                                <x-input-label for="broad_question_q" :value="__('Question')" />
                                <x-text-input id="broad_question_q" name="content[question]" class="block mt-1 w-full" type="text" placeholder="e.g. পরিবেশ দূষণের কারণগুলো বর্ণনা কর।" />
                                
                                <div class="mt-4">
                                    <x-input-label for="broad_question_a" :value="__('Answer')" />
                                    <textarea id="broad_question_a" name="content[answer]" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full h-32" placeholder="Enter the detailed answer..."></textarea>
                                </div>
                            </div>

                            <div class="mt-6">
                                <x-primary-button class="w-full justify-center">
                                    {{ __('Add Question') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Questions List -->
            <div class="w-full md:w-2/3">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold mb-4">Current Questions</h3>
                        
                        @if($sheet->questions->isEmpty())
                            <p class="text-gray-500">No questions added yet.</p>
                        @else
                            <div class="space-y-8">
                                @foreach($sheet->questions->groupBy('type') as $type => $groupedQuestions)
                                    <div>
                                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3 flex items-center">
                                            <span class="bg-gray-100 px-2 py-0.5 rounded">{{ str_replace('_', ' ', Str::title($type)) }}</span>
                                            <span class="ml-2 h-px bg-gray-100 flex-1"></span>
                                        </h4>
                                        <div class="space-y-4">
                                            @foreach($groupedQuestions as $question)
                                                <div class="p-4 border rounded relative group hover:bg-gray-50 bg-white transition shadow-sm">
                                                    <!-- Delete Button -->
                                                    <form action="{{ route('questions.destroy', $question->id) }}" method="POST" class="absolute top-2 right-2 sm:opacity-0 group-hover:opacity-100 transition-opacity">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="p-2 text-red-500 hover:text-red-700 bg-white sm:bg-transparent rounded-full shadow-sm sm:shadow-none" onclick="return confirm('Delete this question?')">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                                        </button>
                                                    </form>
            
                                                    @if($question->type === 'fill_in_blanks')
                                                        @php
                                                            $preview = preg_replace('/\[(.*?)\]/', '<u><b>$1</b></u>', $question->content['text'] ?? '');
                                                        @endphp
                                                        <p>{!! $preview !!}</p>
                                                    @elseif($question->type === 'true_false')
                                                        <p>{{ $question->content['statement'] ?? '' }} <b>({{ $question->content['is_true'] ?? '' }})</b></p>
                                                    @elseif($question->type === 'short_answer')
                                                        <p class="font-medium">Q: {{ $question->content['question'] ?? '' }}</p>
                                                        <p class="text-gray-600 mt-1 italic text-sm">A: {{ $question->content['answer'] ?? '' }}</p>
                                                    @elseif($question->type === 'matching')
                                                        <table class="w-full text-sm mt-2 border border-gray-100 rounded overflow-hidden">
                                                            @foreach(($question->content['left'] ?? []) as $i => $left)
                                                                <tr class="border-b last:border-b-0">
                                                                    <td class="p-2 border-r bg-gray-50 font-medium w-1/2">{{ $left }}</td>
                                                                    <td class="p-2 w-1/2">{{ $question->content['right'][$i] ?? '' }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </table>
                                                    @elseif($question->type === 'mcq')
                                                        <p class="font-medium">{{ $question->content['question'] ?? '' }}</p>
                                                        <div class="grid grid-cols-2 gap-2 mt-2 text-sm">
                                                            @foreach(($question->content['options'] ?? []) as $optIndex => $option)
                                                                <div class="{{ ($question->content['answer_index'] ?? -1) == $optIndex ? 'text-green-600 font-bold' : 'text-gray-600' }}">
                                                                    {{ chr(97 + $optIndex) }}) {{ $option }}
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @elseif($question->type === 'broad_question')
                                                        <p class="font-medium">Q: {{ $question->content['question'] ?? '' }}</p>
                                                        <div class="text-gray-600 mt-2 text-sm bg-gray-50 p-2 rounded border-l-4 border-indigo-200">
                                                            <span class="font-bold">Answer:</span><br>
                                                            {{ $question->content['answer'] ?? '' }}
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function toggleForm() {
            // Hide all forms
            document.querySelectorAll('.question-form').forEach(el => el.classList.add('hidden'));
            
            // Show selected form
            const type = document.getElementById('type').value;
            document.getElementById('form-' + type).classList.remove('hidden');
            
            // Clear inputs in hidden forms to prevent sending unnecessary data (optional, but good practice)
            // The controller validation handles it, so we can just leave them.
        }

        function addMatchingRow() {
            const container = document.getElementById('matching_pairs');
            const row = document.createElement('div');
            row.className = 'flex flex-col sm:flex-row gap-2 mb-2';
            row.innerHTML = `
                <input type="text" name="content[left][]" class="border-gray-300 rounded-md sm:w-1/2 text-sm" placeholder="Left" />
                <input type="text" name="content[right][]" class="border-gray-300 rounded-md sm:w-1/2 text-sm" placeholder="Right" />
            `;
            container.appendChild(row);
        }

        // Initialize on load
        toggleForm();
    </script>
</x-app-layout>
