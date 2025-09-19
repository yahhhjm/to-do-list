<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task.cm | Task List</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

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
<body class="bg-gray-50">
<div class="ml-64 flex-1 flex flex-col">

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

              {{-- <script>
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


              </script> --}}

              <script>
                function toggleTaskCompletion(taskId, checkbox) {
                    let status = checkbox.checked ? 'completed' : 'pending';
                    console.log("Task ID:", taskId, "New Status:", status); // Debugging log

                    fetch(`/task/${taskId}/toggle-completion`, {
                        method: "PUT",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ status: status })
                    })
                    .then(response => {
                        console.log("Response received:", response);
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            console.log("Task status updated successfully");
                        } else {
                            console.error("Failed to update task status");
                        }
                    })
                    .catch(error => console.error("Error:", error));
                }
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
                       <a href="filter">Filters & Labels</a>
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
                <a href="team">Add a team</a>
            </button>

            <button class="flex items-center gap-2 text-gray-700 py-1.5 w-full mt-2">
                <div class="w-5 h-5 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                        <rect width="18" height="18" x="3" y="3" rx="2" />
                        <path d="M3 9h18" />
                        <path d="M9 21V9" />
                    </svg>
                </div>
               <a href="templates">Browse templates</a>
            </button>
        </div>
    </div>
    <main class="flex-1 max-w-5xl mx-auto w-full py-10 px-4">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold mb-1">Task List</h1>
                <p class="text-gray-600">Manage your tasks efficiently</p>
            </div>
            <button
                onclick="document.getElementById('addTaskModal').classList.remove('hidden')"
                class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-md flex items-center gap-2"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1">
                    <path d="M5 12h14"/>
                    <path d="M12 5v14"/>
                </svg>
                Add New Task
            </button>
        </div>



        <div class="mb-6 flex flex-col md:flex-row gap-4">
            <div class="relative flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input
                    id="searchInput"
                    type="text"
                    class="w-full pl-10 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200"
                    placeholder="Search tasks..."
                    oninput="filterTasks()"
                />
            </div>

            <div class="flex gap-2">
                <div class="relative" x-data="{ open: false }">
                    <button
                        @click="open = !open"
                        class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                        </svg>
                        Filter
                    </button>
                    <div
                        x-show="open"
                        @click.away="open = false"
                        class="absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-md shadow-lg z-10"
                    >
                        <div class="p-2">
                            <p class="text-sm font-medium mb-2">Priority</p>
                            <select id="priorityFilter" onchange="filterTasks()" class="w-full border border-gray-300 rounded-md p-2">
                                <option value="all">All Priorities</option>
                                <option value="high">High</option>
                                <option value="medium">Medium</option>
                                <option value="low">Low</option>
                            </select>
                        </div>
                        <hr class="border-gray-200">
                        <div class="p-2">
                            <p class="text-sm font-medium mb-2">Status</p>
                            <select id="statusFilter" onchange="filterTasks()" class="w-full border border-gray-300 rounded-md p-2">
                                <option value="all">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="relative" x-data="{ open: false }">
                    <button
                        @click="open = !open"
                        class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 16 4 4 4-4"/>
                            <path d="M7 20V4"/>
                            <path d="m21 8-4-4-4 4"/>
                            <path d="M17 4v16"/>
                        </svg>
                        Sort
                    </button>
                    <div
                        x-show="open"
                        @click.away="open = false"
                        class="absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-md shadow-lg z-10"
                    >
                        <ul class="py-1">
                            <li>
                                <button onclick="sortTasks('date-asc')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Due Date (Ascending)
                                </button>
                            </li>
                            <li>
                                <button onclick="sortTasks('date-desc')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Due Date (Descending)
                                </button>
                            </li>
                            <li>
                                <button onclick="sortTasks('priority-high')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Priority (High to Low)
                                </button>
                            </li>
                            <li>
                                <button onclick="sortTasks('priority-low')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Priority (Low to High)
                                </button>
                            </li>
                            <li>
                                <button onclick="sortTasks('alpha')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Alphabetical (A-Z)
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <div class="border-b border-gray-200">
                <nav class="flex -mb-px">
                    <button
                        onclick="showTab('all')"
                        id="tab-all"
                        class="tab-button text-orange-600 border-orange-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                    >
                        All Tasks ({{ count($tasks) }})
                    </button>
                    <button
                        onclick="showTab('pending')"
                        id="tab-pending"
                        class="tab-button text-gray-500 hover:text-gray-700 whitespace-nowrap py-4 px-1 border-b-2 border-transparent font-medium text-sm ml-8"
                    >
                        Pending ({{ $tasks->where('status', 'pending')->count() }})
                    </button>
                    <button
                        onclick="showTab('in_progress')"
                        id="tab-in_progress"
                        class="tab-button text-gray-500 hover:text-gray-700 whitespace-nowrap py-4 px-1 border-b-2 border-transparent font-medium text-sm ml-8"
                    >
                        In Progress ({{ $tasks->where('status', 'in_progress')->count() }})
                    </button>
                    <button
                        onclick="showTab('completed')"
                        id="tab-completed"
                        class="tab-button text-gray-500 hover:text-gray-700 whitespace-nowrap py-4 px-1 border-b-2 border-transparent font-medium text-sm ml-8"
                    >
                        Completed ({{ $tasks->where('status', 'completed')->count() }})
                    </button>
                </nav>
            </div>

            <div id="tab-content-all" class="tab-content mt-4 space-y-4">
                @php
                    $tasksByProject = $tasks->groupBy('project');
                @endphp

                @foreach($tasksByProject as $project => $projectTasks)
                    <div class="space-y-2 task-group" data-project="{{ $project }}">
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg font-semibold">{{ $project }}</h3>
                            @php
                                $emoji = '';
                                if ($project == 'Home') $emoji = '🏡';
                                elseif ($project == 'Work') $emoji = '💼';
                                elseif ($project == 'Shopping') $emoji = '🛒';
                            @endphp
                            <span>{{ $emoji }}</span>
                            <span class="px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-800">{{ count($projectTasks) }}</span>
                        </div>

                        <div class="space-y-2">
                            @foreach($projectTasks as $task)
                                @include('tasks.partials.task-card', ['task' => $task])
                            @endforeach
                        </div>
                    </div>
                @endforeach

                @if(count($tasks) == 0)
                    <div class="text-center py-10">
                        <p class="text-gray-500">No tasks found. Try adjusting your filters or add a new task.</p>
                    </div>
                @endif
            </div>

            <div id="tab-content-pending" class="tab-content mt-4 space-y-4 hidden">
                @foreach($tasks->where('status', 'pending') as $task)
                    @include('tasks.partials.task-card', ['task' => $task])
                @endforeach

                @if($tasks->where('status', 'pending')->count() == 0)
                    <div class="text-center py-10">
                        <p class="text-gray-500">No pending tasks found.</p>
                    </div>
                @endif
            </div>

            <div id="tab-content-in_progress" class="tab-content mt-4 space-y-4 hidden">
                @foreach($tasks->where('status', 'in_progress') as $task)
                    @include('tasks.partials.task-card', ['task' => $task])
                @endforeach

                @if($tasks->where('status', 'in_progress')->count() == 0)
                    <div class="text-center py-10">
                        <p class="text-gray-500">No tasks in progress.</p>
                    </div>
                @endif
            </div>

            <div id="tab-content-completed" class="tab-content mt-4 space-y-4 hidden">
                @foreach($tasks->where('status', 'completed') as $task)
                    @include('tasks.partials.task-card', ['task' => $task])
                @endforeach

                @if($tasks->where('status', 'completed')->count() == 0)
                    <div class="text-center py-10">
                        <p class="text-gray-500">No completed tasks.</p>
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>

<!-- Add Task Modal -->
<div id="addTaskModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg max-w-md w-full">
        <div class="p-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold">Add New Task</h3>
                <button onclick="document.getElementById('addTaskModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
        </div>
        <form class="p-4 space-y-4" action="{{ route('task.store') }}" method="POST">
            @csrf

            <div class="space-y-2">
                <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                <input type="text" id="title" name="title" class="mt-1 block w-full border border-gray-300 rounded-md p-2" placeholder="Task title" required>
            </div>

            <div class="space-y-2">
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" class="mt-1 block w-full border border-gray-300 rounded-md p-2" rows="3" placeholder="Task description"></textarea>
            </div>

            <div class="space-y-2">
                <label for="due_date" class="block text-sm font-medium text-gray-700">Due Date</label>
                <input type="date" id="due_date" name="due_date" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
            </div>

            <div class="space-y-2">
                <label for="priority" class="block text-sm font-medium text-gray-700">Priority</label>
                <select id="priority" name="priority" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>
            </div>

            <div class="space-y-2">
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="status" name="status" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    <option value="pending" selected>Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

            <div class="space-y-2">
                <label for="project" class="block text-sm font-medium text-gray-700">Project</label>
                <select id="project" name="project" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    <option value="Home">Home 🏡</option>
                    <option value="Work">Work 💼</option>
                    <option value="Shopping">Shopping 🛒</option>
                </select>
            </div>

            <div class="flex justify-end pt-4">
                <button type="button" onclick="document.getElementById('addTaskModal').classList.add('hidden')" class="px-4 py-2 border border-gray-300 rounded-md mr-2">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700">
                    Save Task
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Task Modal -->
<div id="editTaskModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg max-w-md w-full">
        <div class="p-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold">Edit Task</h3>
                <button onclick="document.getElementById('editTaskModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
        </div>
        <form id="editTaskForm" class="p-4 space-y-4" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-2">
                <label for="edit_title" class="block text-sm font-medium text-gray-700">Title</label>
                <input type="text" id="edit_title" name="title" class="mt-1 block w-full border border-gray-300 rounded-md p-2" placeholder="Task title" required>
            </div>

            <div class="space-y-2">
                <label for="edit_description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="edit_description" name="description" class="mt-1 block w-full border border-gray-300 rounded-md p-2" rows="3" placeholder="Task description"></textarea>
            </div>

            <div class="space-y-2">
                <label for="edit_due_date" class="block text-sm font-medium text-gray-700">Due Date</label>
                <input type="date" id="edit_due_date" name="due_date" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
            </div>

            <div class="space-y-2">
                <label for="edit_priority" class="block text-sm font-medium text-gray-700">Priority</label>
                <select id="edit_priority" name="priority" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>
            </div>

            <div class="space-y-2">
                <label for="edit_status" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="edit_status" name="status" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

            <div class="space-y-2">
                <label for="edit_project" class="block text-sm font-medium text-gray-700">Project</label>
                <select id="edit_project" name="project" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    <option value="Home">Home 🏡</option>
                    <option value="Work">Work 💼</option>
                    <option value="Shopping">Shopping 🛒</option>
                </select>
            </div>

            <div class="flex justify-end pt-4">
                <button type="button" onclick="document.getElementById('editTaskModal').classList.add('hidden')" class="px-4 py-2 border border-gray-300 rounded-md mr-2">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Show tab content
    function showTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        // Show selected tab content
        document.getElementById(`tab-content-${tabName}`).classList.remove('hidden');

        // Update tab button styles
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('text-orange-600', 'border-orange-600');
            button.classList.add('text-gray-500', 'border-transparent');
        });

        document.getElementById(`tab-${tabName}`).classList.remove('text-gray-500', 'border-transparent');
        document.getElementById(`tab-${tabName}`).classList.add('text-orange-600', 'border-orange-600');
    }

    // Filter tasks
    function filterTasks() {
        const searchQuery = document.getElementById('searchInput').value.toLowerCase();
        const priorityFilter = document.getElementById('priorityFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;

        document.querySelectorAll('.task-card').forEach(card => {
            const title = card.querySelector('.task-title').textContent.toLowerCase();
            const description = card.querySelector('.task-description')?.textContent.toLowerCase() || '';
            const priority = card.getAttribute('data-priority');
            const status = card.getAttribute('data-status');

            const matchesSearch = title.includes(searchQuery) || description.includes(searchQuery);
            const matchesPriority = priorityFilter === 'all' || priority === priorityFilter;
            const matchesStatus = statusFilter === 'all' || status === statusFilter;

            if (matchesSearch && matchesPriority && matchesStatus) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });

        // Hide empty project groups
        document.querySelectorAll('.task-group').forEach(group => {
            const visibleTasks = group.querySelectorAll('.task-card:not(.hidden)').length;
            if (visibleTasks === 0) {
                group.classList.add('hidden');
            } else {
                group.classList.remove('hidden');
            }
        });

        // Show "no tasks found" message if all tasks are hidden
        const allTabContent = document.getElementById('tab-content-all');
        const visibleGroups = allTabContent.querySelectorAll('.task-group:not(.hidden)').length;

        if (visibleGroups === 0) {
            let noTasksMsg = allTabContent.querySelector('.no-tasks-message');
            if (!noTasksMsg) {
                noTasksMsg = document.createElement('div');
                noTasksMsg.className = 'text-center py-10 no-tasks-message';
                noTasksMsg.innerHTML = '<p class="text-gray-500">No tasks found. Try adjusting your filters or add a new task.</p>';
                allTabContent.appendChild(noTasksMsg);
            } else {
                noTasksMsg.classList.remove('hidden');
            }
        } else {
            const noTasksMsg = allTabContent.querySelector('.no-tasks-message');
            if (noTasksMsg) {
                noTasksMsg.classList.add('hidden');
            }
        }
    }

    // Sort tasks
    function sortTasks(sortBy) {
        const taskGroups = document.querySelectorAll('.task-group');

        taskGroups.forEach(group => {
            const tasks = Array.from(group.querySelectorAll('.task-card'));

            tasks.sort((a, b) => {
                if (sortBy === 'date-asc') {
                    return new Date(a.getAttribute('data-due-date')) - new Date(b.getAttribute('data-due-date'));
                } else if (sortBy === 'date-desc') {
                    return new Date(b.getAttribute('data-due-date')) - new Date(a.getAttribute('data-due-date'));
                } else if (sortBy === 'priority-high') {
                    const priorityOrder = { 'high': 0, 'medium': 1, 'low': 2 };
                    return priorityOrder[a.getAttribute('data-priority')] - priorityOrder[b.getAttribute('data-priority')];
                } else if (sortBy === 'priority-low') {
                    const priorityOrder = { 'high': 0, 'medium': 1, 'low': 2 };
                    return priorityOrder[b.getAttribute('data-priority')] - priorityOrder[a.getAttribute('data-priority')];
                } else if (sortBy === 'alpha') {
                    return a.querySelector('.task-title').textContent.localeCompare(b.querySelector('.task-title').textContent);
                }
                return 0;
            });

            const taskContainer = group.querySelector('.space-y-2');
            taskContainer.innerHTML = '';
            tasks.forEach(task => taskContainer.appendChild(task));
        });
    }

    // Edit task
    function editTask(id, title, description, dueDate, priority, status, project) {
        document.getElementById('edit_title').value = title;
        document.getElementById('edit_description').value = description;
        document.getElementById('edit_due_date').value = dueDate;
        document.getElementById('edit_priority').value = priority;
        document.getElementById('edit_status').value = status;
        document.getElementById('edit_project').value = project;

        const form = document.getElementById('editTaskForm');
        form.action = `/task/${id}`;

        document.getElementById('editTaskModal').classList.remove('hidden');
    }

    // Toggle task completion
    function toggleTaskCompletion(id, checkbox) {
        const status = checkbox.checked ? 'completed' : 'pending';
        const card = checkbox.closest('.task-card');

        // Update UI immediately
        card.setAttribute('data-status', status);
        if (status === 'completed') {
            card.querySelector('.task-title').classList.add('line-through', 'text-gray-500');
        } else {
            card.querySelector('.task-title').classList.remove('line-through', 'text-gray-500');
        }

        // Send AJAX request to update status
        fetch(`/task/${id}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status })
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                // Revert UI if update failed
                checkbox.checked = !checkbox.checked;
                card.setAttribute('data-status', checkbox.checked ? 'completed' : 'pending');
                if (checkbox.checked) {
                    card.querySelector('.task-title').classList.add('line-through', 'text-gray-500');
                } else {
                    card.querySelector('.task-title').classList.remove('line-through', 'text-gray-500');
                }
                console.error('Failed to update task status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Revert UI on error
            checkbox.checked = !checkbox.checked;
            card.setAttribute('data-status', checkbox.checked ? 'completed' : 'pending');
            if (checkbox.checked) {
                card.querySelector('.task-title').classList.add('line-through', 'text-gray-500');
            } else {
                card.querySelector('.task-title').classList.remove('line-through', 'text-gray-500');
            }
        });
    }

    // Update task status
    function updateTaskStatus(id, select) {
        const status = select.value;
        const card = select.closest('.task-card');

        // Update UI immediately
        card.setAttribute('data-status', status);

        // Send AJAX request to update status
        fetch(`/task/${id}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status })
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                console.error('Failed to update task status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // Star/unstar task
    function toggleStarred(button, id) {
        const isStarred = button.getAttribute('data-starred') === 'true';
        const newStarredState = !isStarred;

        // Update UI immediately
        button.setAttribute('data-starred', newStarredState);
        if (newStarredState) {
            button.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-yellow-400 h-4 w-4">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
        `;
        } else {
            button.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 h-4 w-4">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
            `;
        }

        // Send AJAX request to update starred status
        fetch(`/task/${id}/star`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ starred: newStarredState })
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                console.error('Failed to update starred status');
                // Revert UI if update failed
                button.setAttribute('data-starred', isStarred);
                toggleStarredUI(button, isStarred);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Revert UI on error
            button.setAttribute('data-starred', isStarred);
            toggleStarredUI(button, isStarred);
        });
    }

    // Initialize Alpine.js
    document.addEventListener('DOMContentLoaded', function() {
        // If you're using Alpine.js, it should auto-initialize
        // If not, you can remove this or add other initialization code
    });
</script>
</body>
</html>

