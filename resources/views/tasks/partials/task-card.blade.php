<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>


<div class="task-card border rounded-lg shadow-sm {{ $task->status === 'completed' ? 'bg-gray-50' : 'bg-white' }}"
    data-id="{{ $task->task_id }}"
    data-priority="{{ $task->priority }}"
    data-status="{{ $task->status }}"
    data-due-date="{{ $task->due_date }}"
    data-project="{{ $task->project }}">
   <div class="p-4">
       <div class="flex items-start justify-between">
           <div class="flex items-start gap-2">

            {{-- <input
            type="checkbox"
            class="mt-1 h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500"
            {{ $task->status === 'completed' ? 'checked' : '' }}
            onchange="toggleTaskCompletion01({{ $task->task_id }}, this)"> --}}

            <form id="toggle-task-form-{{ $task->task_id }}" method="POST" action="{{ route('task.toggleCompletion', $task->task_id) }}">
                @csrf
                @method('POST')
                <input
                    type="checkbox"
                    class="mt-1 h-4 w-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500"
                    {{ $task->status === 'completed' ? 'checked' : '' }}
                    onchange="submitTaskCompletion({{ $task->task_id }}, this)">
            </form>


        <script>
function submitTaskCompletion(taskId, checkbox) {
    const form = document.getElementById('toggle-task-form-' + taskId);
    const status = checkbox.checked ? 'completed' : 'pending';

    // Update the status value before submitting the form
    const inputStatus = document.createElement('input');
    inputStatus.type = 'hidden';
    inputStatus.name = 'status';
    inputStatus.value = status;

    // Append the hidden input to the form
    form.appendChild(inputStatus);

    // Submit the form using AJAX
    fetch(form.action, {
        method: form.method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
        body: JSON.stringify({
            status: status
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
           // Reload the current page after successful task status update
           location.reload();
        } else {
            console.log('Error updating task status');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
        </script>
               <div>
                   <h4 class="task-title font-medium {{ $task->status === 'completed' ? 'line-through text-gray-500' : '' }}">
                       {{ $task->title }}
                   </h4>
                   <div class="flex items-center gap-2 mt-1 flex-wrap">
                       <span class="text-xs text-gray-500">📅 {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}</span>

                       @if($task->priority === 'high')
                           <span class="px-2 py-0.5 text-xs rounded-full bg-red-100 text-red-800">High</span>
                       @elseif($task->priority === 'medium')
                           <span class="px-2 py-0.5 text-xs rounded-full bg-blue-100 text-blue-800">Medium</span>
                       @elseif($task->priority === 'low')
                           <span class="px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-800">Low</span>
                       @endif

                       @php
                           $emoji = '';
                           if ($task->project == 'Home') $emoji = '🏡';
                           elseif ($task->project == 'Work') $emoji = '💼';
                           elseif ($task->project == 'Shopping') $emoji = '🛒';
                       @endphp
                       <span class="px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-800">{{ $task->project }} {{ $emoji }}</span>

                       @if($task->status === 'in_progress')
                           <span class="px-2 py-0.5 text-xs rounded-full bg-blue-100 text-blue-800">In Progress</span>
                       @endif
                   </div>
               </div>
           </div>
           <div class="flex items-center gap-1">
               <button
                   class="p-1 rounded-md hover:bg-gray-100"
                   data-starred="{{ $task->starred ?? false }}"
                   onclick="toggleStarred(this, {{ $task->id }})"
               >
                   @if($task->starred ?? false)
                       <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-yellow-400 h-4 w-4">
                           <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                       </svg>
                   @else
                       <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 h-4 w-4">
                           <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                       </svg>
                   @endif
               </button>

               <div class="relative" x-data="{ open: false }">
                   <button @click="open = !open" class="p-1 rounded-md hover:bg-gray-100">
                       <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                           <path d="m6 9 6 6 6-6"/>
                       </svg>
                   </button>
                   <div
                       x-show="open"
                       @click.away="open = false"
                       class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-10"
                   >
                       <ul class="py-1">
                           <li>
                               <button
                                   onclick="editTask({{ $task->task_id }}, '{{ addslashes($task->title) }}', '{{ addslashes($task->description) }}', '{{ $task->due_date }}', '{{ $task->priority }}', '{{ $task->status }}', '{{ $task->project }}')"
                                   class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100"
                               >
                                   Edit Task
                               </button>
                           </li>
                           <li>
                               <form action="{{ route('task.destroy', $task->task_id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?')">
                                   @csrf
                                   @method('DELETE')
                                   <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                       Delete Task
                                   </button>
                               </form>
                           </li>
                       </ul>
                   </div>
               </div>
           </div>
       </div>

       @if($task->description)
           <p class="task-description mt-2 text-sm text-gray-600">{{ $task->description }}</p>
       @endif

       @if($task->status !== 'completed')
           <div class="mt-3 flex justify-end">
               <select
                   class="text-sm border border-gray-300 rounded-md p-1"
                   onchange="updateTaskStatus({{ $task->task_id }}, this)"
               >
                   <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Pending</option>
                   <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                   <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Completed</option>
               </select>
           </div>
       @endif
   </div>
</div>

</body>
</html>
