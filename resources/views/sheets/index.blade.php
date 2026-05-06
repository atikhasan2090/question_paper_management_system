<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Question Papers') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex justify-end">
                <a href="{{ route('sheets.create') }}" class="w-full sm:w-auto text-center inline-flex justify-center items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                    Create New Sheet
                </a>
            </div>

            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($sheets->isEmpty())
                        <p class="text-gray-500">You haven't created any question papers yet.</p>
                    @else
                        <!-- Mobile View (Cards) -->
                        <div class="block sm:hidden space-y-4">
                            @foreach($sheets as $sheet)
                                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $sheet->exam_title }}</h3>
                                            <p class="text-sm text-gray-500">{{ $sheet->school_name }}</p>
                                        </div>
                                        <span class="text-xs text-gray-400">{{ $sheet->created_at->format('M d') }}</span>
                                    </div>
                                    <div class="text-sm mb-4">
                                        <span class="font-medium text-gray-700">{{ $sheet->class_name }}</span> • {{ $sheet->subject }}
                                        @if($sheet->chapter)
                                            • <span class="text-gray-500">{{ $sheet->chapter }}</span>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('sheets.builder', $sheet->id) }}" class="flex-1 text-center py-2 bg-indigo-50 text-indigo-700 rounded text-xs font-bold hover:bg-indigo-100 transition">Builder</a>
                                        <a href="{{ route('sheets.edit', $sheet->id) }}" class="flex-1 text-center py-2 bg-amber-50 text-amber-700 rounded text-xs font-bold hover:bg-amber-100 transition">Edit</a>
                                        <div class="flex-1 flex flex-col gap-1">
                                            <a href="{{ route('sheets.print', $sheet->id) }}?mode=sheet" target="_blank" class="text-center py-1 bg-green-50 text-green-700 rounded text-[10px] font-bold hover:bg-green-100 transition">Print Sheet</a>
                                            <a href="{{ route('sheets.print', $sheet->id) }}?mode=paper" target="_blank" class="text-center py-1 bg-blue-50 text-blue-700 rounded text-[10px] font-bold hover:bg-blue-100 transition">Print Paper</a>
                                        </div>
                                        <form action="{{ route('sheets.destroy', $sheet->id) }}" method="POST" class="flex-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full text-center py-2 bg-red-50 text-red-700 rounded text-xs font-bold hover:bg-red-100 transition" onclick="return confirm('Delete?')">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Desktop View (Table) -->
                        <div class="hidden sm:block">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Exam Title</th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class & Subject</th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                        <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($sheets as $sheet)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $sheet->exam_title }}</div>
                                                <div class="text-sm text-gray-500">{{ $sheet->school_name }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $sheet->class_name }}</div>
                                                <div class="text-sm text-gray-500">{{ $sheet->subject }} @if($sheet->chapter) • {{ $sheet->chapter }} @endif</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $sheet->created_at->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <a href="{{ route('sheets.builder', $sheet->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Build</a>
                                                <a href="{{ route('sheets.edit', $sheet->id) }}" class="text-amber-600 hover:text-amber-900 mr-3">Edit</a>
                                                <a href="{{ route('sheets.print', $sheet->id) }}?mode=sheet" target="_blank" class="text-green-600 hover:text-green-900 mr-3">Print Sheet</a>
                                                <a href="{{ route('sheets.print', $sheet->id) }}?mode=paper" target="_blank" class="text-blue-600 hover:text-blue-900 mr-3">Print Paper</a>
                                                <form action="{{ route('sheets.destroy', $sheet->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this sheet?')">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
