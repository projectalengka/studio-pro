<div
    id="{{ $record->id }}"
    class="record bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm border border-gray-200 dark:border-gray-700 cursor-move space-y-2 hover:shadow-md transition group"
>
    <div class="font-bold text-gray-800 dark:text-white text-sm">
        {{ $record->title }}
    </div>

    <div class="text-xs text-gray-500 flex items-center gap-1">
        <span class="text-gray-400">👤</span>
        {{ $record->client_name }}
    </div>

    <div class="flex justify-between items-center pt-2 border-t border-gray-100 dark:border-gray-700 mt-2">
        <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded">
            Rp {{ number_format($record->price, 0, ',', '.') }}
        </span>
        
        <span class="text-xs text-red-500 font-medium flex items-center gap-1">
             <span class="text-[10px]">📅</span>
             {{ date('d M', strtotime($record->deadline)) }}
        </span>
    </div>
</div>