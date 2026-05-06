<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Question Paper') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('sheets.update', $sheet->id) }}">
                        @csrf
                        @method('PATCH')

                        <!-- School Name -->
                        <div class="mt-4">
                            <x-input-label for="school_name" :value="__('School Name')" />
                            <x-text-input id="school_name" class="block mt-1 w-full" type="text" name="school_name" :value="old('school_name', $sheet->school_name)" placeholder="e.g. শেল্টার গ্লোবাল স্কুল এন্ড কলেজ" />
                            <x-input-error :messages="$errors->get('school_name')" class="mt-2" />
                        </div>

                        <!-- Exam Title -->
                        <div class="mt-4">
                            <x-input-label for="exam_title" :value="__('Exam Title *')" />
                            <x-text-input id="exam_title" class="block mt-1 w-full" type="text" name="exam_title" :value="old('exam_title', $sheet->exam_title)" required placeholder="e.g. ২য় সাময়িক পরীক্ষা প্রস্তুতি - ২০২৬" />
                            <x-input-error :messages="$errors->get('exam_title')" class="mt-2" />
                        </div>

                        <!-- Class Name -->
                        <div class="mt-4">
                            <x-input-label for="class_name" :value="__('Class')" />
                            <x-text-input id="class_name" class="block mt-1 w-full" type="text" name="class_name" :value="old('class_name', $sheet->class_name)" placeholder="e.g. ৩য়" />
                            <x-input-error :messages="$errors->get('class_name')" class="mt-2" />
                        </div>

                        <!-- Subject -->
                        <div class="mt-4">
                            <x-input-label for="subject" :value="__('Subject')" />
                            <x-text-input id="subject" class="block mt-1 w-full" type="text" name="subject" :value="old('subject', $sheet->subject)" placeholder="e.g. কম্পিউটার" />
                            <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                        </div>

                        <!-- Chapter -->
                        <div class="mt-4">
                            <x-input-label for="chapter" :value="__('Chapter')" />
                            <x-text-input id="chapter" class="block mt-1 w-full" type="text" name="chapter" :value="old('chapter', $sheet->chapter)" placeholder="e.g. ১ম ও ২য় অধ্যায়" />
                            <x-input-error :messages="$errors->get('chapter')" class="mt-2" />
                        </div>

                        <!-- Version -->
                        <div class="mt-4">
                            <x-input-label :value="__('Version')" />
                            <div class="flex gap-4 mt-1">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="version" value="Bangla" {{ old('version', $sheet->version) == 'Bangla' ? 'checked' : '' }} class="border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-600">{{ __('Bangla') }}</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="version" value="English" {{ old('version', $sheet->version) == 'English' ? 'checked' : '' }} class="border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-600">{{ __('English') }}</span>
                                </label>
                            </div>
                            <x-input-error :messages="$errors->get('version')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-4" href="{{ route('dashboard') }}">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('Update Sheet') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
