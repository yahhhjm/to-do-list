<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task.cm | All Task</title>

      <!-- Favicons -->
  <link href="img/fcon.png" rel="icon">
  </head>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // You can customize your colors here


                    }
                }
            }
        }
    </script>
    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-white">
    <div class="flex h-screen bg-white">


        <!-- Sidebar -->
        <div class="w-64 border-r border-gray-200 flex flex-col bg-white fixed top-0 left-0 h-screen">
            <div class="p-3 flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-amber-600 flex items-center justify-center text-white">

                    <!-- Check if the user has a profile picture -->
                @if ($user->profile_picture)
                <!-- Show the user's profile picture -->
                <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile">
                @else
                <!-- Show the default avatar if the user doesn't have a profile picture -->
                <img src="{{ asset('img/avatar.jpg') }}" alt="Profile">
                @endif
                </div>
               <!-- Display the logged-in user's name -->
               <span class="font-medium">{{ $user->name }}</span>
                {{-- setting and logout --}}
                <div class="relative">
                    <!-- SVG Icon -->
                    <svg  onclick="toggleDropdown()" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-auto text-gray-500 cursor-pointer">
                      <path d="m6 9 6 6 6-6"/>
                    </svg>

                    <!-- Dropdown Menu -->
                    <div id="dropdownMenu" class="hidden absolute left-0 mt-2 w-40 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                      <ul class="py-1">
                        <li>
                          <button class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-200">
                          <a href="profile">Settings</a>
                          </button>
                        </li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-200">
                                    Logout
                                </button>
                            </form>

                        </li>
                      </ul>
                    </div>
                  </div>

                  <script>
                    function toggleDropdown() {
                      const menu = document.getElementById('dropdownMenu');
                      menu.classList.toggle('hidden');
                    }

                    // Close dropdown when clicking outside
                    document.addEventListener('click', function (event) {
                      const menu = document.getElementById('dropdownMenu');
                      const svgIcon = document.querySelector('svg');

                      if (!menu.contains(event.target) && !svgIcon.contains(event.target)) {
                        menu.classList.add('hidden');
                      }
                    });


                  </script>

            </div>


            {{-- add task button --}}

            <div class="px-3 py-2">
                <!-- Button to toggle the form -->
                <button id="addTaskButton" class="flex items-center gap-2 text-red-500 font-medium py-1.5 w-full" onclick="toggleForm()">
                  <div id="iconCircle" class="w-5 h-5 rounded-full bg-red-500 flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M5 12h14"/>
                      <path d="M12 5v14"/>
                    </svg>
                  </div>
                  Add Task
                </button>


                <!-- Hidden form for task details -->
                <div id="taskForm" class="mt-4 hidden">
                    <form class="space-y-4" action="{{ route('task.store') }}" method="POST">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Title</label>
                            <input type="text" name="title" class="mt-1 block w-full border border-gray-300 rounded-md p-2" placeholder="Task Title" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" class="mt-1 block w-full border border-gray-300 rounded-md p-2" rows="3" placeholder="Task Description"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Due Date</label>
                            <input type="date" name="due_date" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Priority</label>
                            <select name="priority" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                                <option value="pending" selected>Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md">Save Task</button>
                    </form>
                </div>

              </div>

              <script>
                function toggleForm() {
                  const form = document.getElementById('taskForm');
                  form.classList.toggle('hidden'); // Show/hide form

                  const button = document.getElementById('addTaskButton');
                  button.innerHTML = form.classList.contains('hidden')
                    ? `<div id="iconCircle" class="w-5 h-5 rounded-full bg-red-500 flex items-center justify-center text-white">
                         <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                           <path d="M5 12h14"/>
                           <path d="M12 5v14"/>
                         </svg>
                       </div> Add Task`
                    : `<div id="iconCircle" class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center text-white">
                         <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                           <path d="M5 12h14"/>
                           <path d="M12 5v14"/>
                         </svg>
                       </div> Cancel`;
                }
              </script>
 {{-- /add task button --}}


{{-- search button --}}
<div class="px-3 py-1">
    <div class="flex items-center gap-2 py-1.5 text-gray-700">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
        <circle cx="11" cy="11" r="8"/>
        <path d="m21 21-4.3-4.3"/>
      </svg>

      <!-- Search input -->
      <input id="searchInput" type="text" class="transition-all duration-300 ease-in-out border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hidden w-full" placeholder="Search tasks..." oninput="handleSearch()">

      <!-- Search label/button -->
      <button id="searchButton" class="text-gray-700 font-medium" onclick="toggleSearch()">Search</button>
    </div>
  </div>

  <script>
    function toggleSearch() {
      const searchInput = document.getElementById('searchInput');
      const searchButton = document.getElementById('searchButton');

      // Toggle visibility of the search input
      searchInput.classList.toggle('hidden');

      // Focus on input if it's shown
      if (!searchInput.classList.contains('hidden')) {
        searchInput.focus();
        searchButton.textContent = 'Close';
      } else {
        searchButton.textContent = 'Search';
        searchInput.value = ''; // Clear input when closed
      }
    }

    function handleSearch() {
      const query = document.getElementById('searchInput').value;
      console.log('Search query:', query);
      // Implement your search logic here
    }
  </script>

  {{-- /search button --}}


            <nav class="flex-1">
                <ul>
                     {{-- Dashboard --}}
        <li class="px-3 py-1 hover:bg-gray-200 rounded">
            <div class="flex items-center justify-between py-1.5">
                <div class="flex items-center gap-2">
                <a href="dashboard"> <div class="w-5 h-5 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                        <path d="M3 13h8V3H3v10zM3 21h8v-6H3v6zM13 21h8V11h-8v10zM13 3v6h8V3h-8z" />
                    </svg>
                </div></a>
                <a href="dashboard">Dashboard</a>
                </div>
                <span class="text-xs text-gray-500">3</span>
            </div>
        </li>
        {{-- /Dashboard --}}

      {{-- all task button --}}
                    <li class="px-3 py-1 bg-orange-600 rouded">
                        <div class="flex items-center justify-between py-1.5">
                            <div class="flex items-center gap-2">
                                <div class="w-5 h-5 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                        <path d="M9 11l3 3L22 4" />
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                                    </svg>
                                </div>
                                <span class="text-white">All Task</span>
                            </div>

                        </div>
                    </li>
         {{-- /all task  button --}}



                    <li class="px-3 py-1 hover:bg-gray-200 rounded ">
                        <div class="flex items-center justify-between py-1.5">
                            <div class="flex items-center gap-2">
                               <a href="today"> <div class="w-5 h-5 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                        <line x1="16" x2="16" y1="2" y2="6" />
                                        <line x1="8" x2="8" y1="2" y2="6" />
                                        <line x1="3" x2="21" y1="10" y2="10" />
                                    </svg>
                                </div></a>
                               <a href="today">Today</a>
                            </div>
                            <span class="text-xs text-gray-500">1</span>
                        </div>
                    </li>
                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
                        <div class="flex items-center gap-2 py-1.5">
                           <a href="#"> <div class="w-5 h-5 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                    <line x1="16" x2="16" y1="2" y2="6" />
                                    <line x1="8" x2="8" y1="2" y2="6" />
                                    <line x1="3" x2="21" y1="10" y2="10" />
                                    <path d="M8 14h.01" />
                                    <path d="M12 14h.01" />
                                    <path d="M16 14h.01" />
                                    <path d="M8 18h.01" />
                                    <path d="M12 18h.01" />
                                    <path d="M16 18h.01" />
                                </svg>
                            </div></a>
                            <a href="upcoming">Upcoming</a>
                        </div>
                    </li>
                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
                        <div class="flex items-center gap-2 py-1.5">
                           <a href="#"> <div class="w-5 h-5 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                    <path d="M9 5H2v7l6.29 6.29c.94.94 2.48.94 3.42 0l3.58-3.58c.94-.94.94-2.48 0-3.42L9 5Z" />
                                    <path d="M6 9.01V9" />
                                </svg>
                            </div></a>
                           <a href="filters_labels">Filters & Labels</a>
                        </div>
                    </li>
                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
                        <div class="flex items-center gap-2 py-1.5">
                          <a href="#">  <div class="w-5 h-5 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                    <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                            </div></a>
                          <a href="completed">Completed</a>
                        </div>
                    </li>
                </ul>
                <div class="mt-4 px-3">
                    <div class="flex items-center justify-between py-1.5">
                        <div class="flex items-center gap-2 font-medium">My Projects</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-gray-500">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </div>

                    <ul class="mt-1">
                        <li class="px-3 py-1 bg-orange-50">
                            <div class="flex items-center justify-between py-1.5">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-gray-500">
                                        <line x1="4" y1="9" x2="20" y2="9" />
                                        <line x1="4" y1="15" x2="20" y2="15" />
                                        <line x1="10" y1="3" x2="8" y2="21" />
                                        <line x1="16" y1="3" x2="14" y2="21" />
                                    </svg>
                                    <span>Home</span>
                                    <span class="text-green-600">🏡</span>
                                </div>
                                <span class="text-xs text-gray-500">5</span>
                            </div>
                        </li>
                        <li class="px-3 py-1">
                            <div class="flex items-center justify-between py-1.5">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-gray-500">
                                        <line x1="4" y1="9" x2="20" y2="9" />
                                        <line x1="4" y1="15" x2="20" y2="15" />
                                        <line x1="10" y1="3" x2="8" y2="21" />
                                        <line x1="16" y1="3" x2="14" y2="21" />
                                    </svg>
                                    <span>Work</span>
                                    <span class="text-blue-600">💼</span>
                                </div>
                                <span class="text-xs text-gray-500">8</span>
                            </div>
                        </li>
                        <li class="px-3 py-1">
                            <div class="flex items-center justify-between py-1.5">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-gray-500">
                                        <line x1="4" y1="9" x2="20" y2="9" />
                                        <line x1="4" y1="15" x2="20" y2="15" />
                                        <line x1="10" y1="3" x2="8" y2="21" />
                                        <line x1="16" y1="3" x2="14" y2="21" />
                                    </svg>
                                    <span>Shopping</span>
                                    <span class="text-amber-600">🛒</span>
                                </div>
                                <span class="text-xs text-gray-500">3</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="mt-auto border-t border-gray-200 p-3">
                <button class="flex items-center gap-2 text-gray-700 py-1.5 w-full">
                    <div class="w-5 h-5 rounded-full border border-gray-300 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="M12 5v14"/>
                        </svg>
                    </div>
                    Add a team
                </button>

                <button class="flex items-center gap-2 text-gray-700 py-1.5 w-full mt-2">
                    <div class="w-5 h-5 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <path d="M3 9h18" />
                            <path d="M9 21V9" />
                        </svg>
                    </div>
                    Browse templates
                </button>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <main class="flex-1 max-w-3xl mx-auto w-full py-10 px-4">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold mb-1">Task List</h1>
                    <p class="text-gray-600">Free plan</p>
                </div>

                <div class="relative mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input
                        type="text"
                        class="w-full pl-10 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200"
                        placeholder="Search projects"
                    />
                </div>

                <div class="mb-6 flex justify-between items-center">
                    <div class="relative">
                        <button class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white">
                            Active projects
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                    </div>

                    <button class="p-2 text-gray-500 hover:bg-gray-100 rounded-md">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="M12 5v14"/>
                        </svg>
                    </button>
                </div>
                <p class="text-sm text-white mb-3 bg-orange-500 border border-orange-600 p-1 rounded">
                    1 task
                  </p>

                  <div class="p-2 hover:bg-gray-50 rounded-md cursor-pointer">
                    <!-- Main Row: Checkbox, Task, Details, Buttons -->
                    @foreach ($tasks as $task)
                    <div class="flex items-center justify-between border p-3 rounded-md shadow-sm">
                        <!-- Left Section: Checkbox & Task -->
                        <div class="flex items-start gap-2">
                            <input type="checkbox" class="cursor-pointer mt-1" {{ $task->status == 'completed' ? 'checked' : '' }}>
                            <div class="flex flex-col">
                                <span class="text-sm text-gray-700 {{ $task->status == 'completed' ? 'line-through text-gray-500' : '' }}">
                                    {{ $task->title }}
                                </span>
                                <span class="text-xs text-gray-500">📅 {{ $task->due_date }}</span>
                            </div>
                        </div>

                        <!-- Center Section: Task Details -->
                        <p class="text-xs text-gray-500">{{ $task->description }}</p>

                        <!-- Right Section: Edit & Delete Buttons -->
                        <div class="flex items-center gap-2">
                            <button onclick="editTask({{ $task->id }}, '{{ $task->title }}', '{{ $task->description }}', '{{ $task->due_date }}', '{{ $task->priority }}', '{{ $task->status }}')" class="text-gray-500 hover:text-gray-700">
                                ✏️
                            </button>
                            <form action="{{ route('task.destroy', $task->task_id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-500 hover:text-red-600">🗑️</button>
                            </form>
                        </div>
                    </div>
                @endforeach



                    {{-- <!-- Task Date (Centered Below) -->
                    <p class="text-green-600 text-xs text-center mt-1">📅 09/22/2025</p>--}}
                </div>


                <!-- Task Date -->
                {{-- <p class="text-green-600 text-xs pl-6">📅 Today</p> --}}

                <!-- Separation Line -->
                {{-- <hr class="my-4 border-t border-gray-200"> --}}

                <div>

                    <script>
                        function editTask(id, title, description, dueDate, priority, status) {
                            document.getElementById('taskForm').classList.remove('hidden'); // Show form
                            document.querySelector('input[name="title"]').value = title;
                            document.querySelector('textarea[name="description"]').value = description;
                            document.querySelector('input[name="due_date"]').value = dueDate;
                            document.querySelector('select[name="priority"]').value = priority;
                            document.querySelector('select[name="status"]').value = status;

                            let form = document.querySelector('form');
                            form.action = "/task/" + id;
                            form.insertAdjacentHTML('beforeend', '<input type="hidden" name="_method" value="PUT">');
                        }
                    </script>

                    <p class="text-sm text-white mb-3 bg-orange-500 border border-orange-600 p-1 rounded">
                        3 project
                      </p>

                    <div class="flex items-center gap-2 p-3 hover:bg-gray-50 rounded-md cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                            <line x1="4" y1="9" x2="20" y2="9" />
                            <line x1="4" y1="15" x2="20" y2="15" />
                            <line x1="10" y1="3" x2="8" y2="21" />
                            <line x1="16" y1="3" x2="14" y2="21" />
                        </svg>
                        <span>Home</span>
                        <span class="text-green-600">🏡</span>

                    </div>
                    <div class="flex items-center gap-2 p-3 hover:bg-gray-50 rounded-md cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                            <line x1="4" y1="9" x2="20" y2="9" />
                            <line x1="4" y1="15" x2="20" y2="15" />
                            <line x1="10" y1="3" x2="8" y2="21" />
                            <line x1="16" y1="3" x2="14" y2="21" />
                        </svg>
                        <span>Work</span>
                        <span class="text-blue-600">💼</span>

                    </div>
                    <div class="flex items-center gap-2 p-3 hover:bg-gray-50 rounded-md cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                            <line x1="4" y1="9" x2="20" y2="9" />
                            <line x1="4" y1="15" x2="20" y2="15" />
                            <line x1="10" y1="3" x2="8" y2="21" />
                            <line x1="16" y1="3" x2="14" y2="21" />
                        </svg>
                        <span>Shopping</span>
                       <span class="text-amber-600">🛒</span>

                    </div>
                </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Add your JavaScript functionality here
        document.addEventListener('DOMContentLoaded', function() {
            // Example: Toggle dropdown for "Active projects"
            const dropdownButton = document.querySelector('button:contains("Active projects")');
            if (dropdownButton) {
                dropdownButton.addEventListener('click', function() {
                    // Toggle dropdown logic here
                    console.log('Dropdown clicked');
                });
            }

            // Example: Handle project click
            const projectItems = document.querySelectorAll('.hover\\:bg-gray-50');
            projectItems.forEach(item => {
                item.addEventListener('click', function() {
                    // Handle project click
                    console.log('Project clicked');
                    // You can redirect to project details page
                    // window.location.href = '/projects/' + projectId;
                });
            });
        });
    </script>
</body>
</html>
