<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task.cm | Dashboard</title>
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
                        // Using your previous amber/orange accent colors
                    }
                }
            }
        }
    </script>
    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom checkbox styles */
        .task-checkbox {
            position: relative;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid #d1d5db;
            cursor: pointer;
            transition: all 0.2s;
        }

        .task-checkbox.completed {
            background-color: #10b981;
            border-color: #10b981;
        }

        .task-checkbox.completed::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 6px;
            width: 4px;
            height: 8px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .task-item.completed .task-text {
            text-decoration: line-through;
            color: #9ca3af;
        }

        /* Progress bar animation */
        @keyframes progress {
            0% { width: 0; }
            100% { width: var(--progress-width); }
        }

        .progress-bar {
            animation: progress 1s ease-in-out;
        }

    </style>
</head>
<body class="bg-white">
    <div class="flex h-screen bg-white">
       <!-- Sidebar -->
       <div class="w-64 border-r border-gray-200 flex flex-col bg-white fixed top-0 left-0 h-screen">

        <div class="p-3 flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-amber-600 flex items-center justify-center text-white">
                @if ($user->profile_picture)
                <!-- Show the user's profile picture -->
                <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile">
                @else
                <!-- Show the default avatar if the user doesn't have a profile picture -->
                <img src="{{ asset('img/avatar.jpg') }}" alt="Profile">
                @endif
            </div>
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
              <form class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Title</label>
                  <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md p-2" placeholder="Task Title">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Description</label>
                  <textarea class="mt-1 block w-full border border-gray-300 rounded-md p-2" rows="3" placeholder="Task Description"></textarea>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Date</label>
                  <input type="date" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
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
                 <li class="px-3 py-1 bg-orange-600 rouded">
                    <div class="flex items-center justify-between py-1.5">
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                    <path d="M3 13h8V3H3v10zM3 21h8v-6H3v6zM13 21h8V11h-8v10zM13 3v6h8V3h-8z" />
                                </svg>
                            </div>
                            <span class="text-white">Dashboard </span>
                        </div>
                    </div>
                </li>
     {{-- /Dashboard  --}}

        {{-- all task button --}}
        <li class="px-3 py-1 hover:bg-gray-200 rounded">
            <div class="flex items-center justify-between py-1.5">
                <div class="flex items-center gap-2">
                <a href="task"> <div class="w-5 h-5 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                            <path d="M9 11l3 3L22 4" />
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>
                    </div></a>
                <a href="task">All Task</a>
                </div>
                <span class="text-xs text-gray-500">3</span>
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

        <!-- Main Content -->

        {{-- <div class="flex-1 flex flex-col">
            <main class="flex-1 max-w-5xl mx-auto w-full py-10 px-4">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold mb-1">My Tasks</h1>
                    <p class="text-gray-600">Free plan</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-gray-500 text-sm font-medium">Total Tasks</h3>
                            <span class="p-2 bg-amber-100 rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-amber-600">
                                    <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                            </span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="text-3xl font-bold">{{ $totalTasks }}</span>
                            <span class="ml-2 text-green-500 text-sm font-medium flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m5 12 7-7 7 7"/>
                                    <path d="M12 19V5"/>
                                </svg>
                                {{ $percentageIncrease }}%
                            </span>
                        </div>
                        <div class="text-gray-500 text-sm mt-1">from last week</div>
                    </div>

                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-gray-500 text-sm font-medium">Completed</h3>
                            <span class="p-2 bg-green-100 rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600">
                                    <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                            </span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="text-3xl font-bold">{{ $totalCompleted }}</span>
                            <span class="ml-2 text-green-500 text-sm font-medium flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m5 12 7-7 7 7"/>
                                    <path d="M12 19V5"/>
                                </svg>
                                {{ $completionRate }}%
                            </span>
                        </div>
                        <div class="text-gray-500 text-sm mt-1">from last week</div>
                    </div>

                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-gray-500 text-sm font-medium">In Progress</h3>
                            <span class="p-2 bg-yellow-100 rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-yellow-600">
                                    <path d="M12 2v4"/>
                                    <path d="M12 18v4"/>
                                    <path d="M4.93 4.93l2.83 2.83"/>
                                    <path d="M16.24 16.24l2.83 2.83"/>
                                    <path d="M2 12h4"/>
                                    <path d="M18 12h4"/>
                                    <path d="M4.93 19.07l2.83-2.83"/>
                                    <path d="M16.24 7.76l2.83-2.83"/>
                                </svg>
                            </span>
                        </div>
                        @php
                        $isIncrease = $inProgressChange >= 0;
                        $changeColor = $isIncrease ? 'text-green-500' : 'text-red-500';
                    @endphp

                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold">{{ $inProgressThisWeek }}</span>

                        <span class="ml-2 {{ $changeColor }} text-sm font-medium flex items-center">
                            @if ($isIncrease)
                                <!-- Up Arrow -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1">
                                    <path d="m5 12 7-7 7 7"/>
                                    <path d="M12 19V5"/>
                                </svg>
                            @else
                                <!-- Down Arrow -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1">
                                    <path d="m19 12-7 7-7-7"/>
                                    <path d="M12 5v14"/>
                                </svg>
                            @endif

                            {{ abs($inProgressChange) }}%
                        </span>
                    </div>

                        <div class="text-gray-500 text-sm mt-1">from last week</div>
                    </div>

                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-gray-500 text-sm font-medium">Overdue</h3>
                            <span class="p-2 bg-red-100 rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-600">
                                    <path d="M12 8v4l3 3"/>
                                    <circle cx="12" cy="12" r="10"/>
                                </svg>
                            </span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="text-3xl font-bold">{{ $overdueThisWeek }}</span>
                            <span class="ml-2 text-green-500 text-sm font-medium flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m19 12-7 7-7-7"/>
                                    <path d="M12 5v14"/>
                                </svg>
                                {{$overdueChange }}%
                            </span>
                        </div>
                        <div class="text-gray-500 text-sm mt-1">from last week</div>
                    </div>
                </div>

                <!-- Tasks by Status Chart -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-semibold text-gray-800">Tasks by Status</h2>
                            <button class="text-gray-500 hover:text-gray-700">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="1"/>
                                    <circle cx="19" cy="12" r="1"/>
                                    <circle cx="5" cy="12" r="1"/>
                                </svg>
                            </button>
                        </div>
                        <div class="relative" style="height: 250px;">
                            <canvas id="taskStatusChart"></canvas>
                        </div>
                        <div class="flex justify-center mt-4 space-x-6">
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full bg-amber-400 mr-2"></span>
                                <span class="text-sm text-gray-600">Working on it: 33.3%</span>
                            </div>
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full bg-green-500 mr-2"></span>
                                <span class="text-sm text-gray-600">Done: 33.3%</span>
                            </div>
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full bg-red-500 mr-2"></span>
                                <span class="text-sm text-gray-600">Stuck: 33.3%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Project Progress -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-semibold text-gray-800">Project Progress</h2>
                            <button class="text-gray-500 hover:text-gray-700">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="1"/>
                                    <circle cx="19" cy="12" r="1"/>
                                    <circle cx="5" cy="12" r="1"/>
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                        <span class="text-sm font-medium text-gray-700">Home</span>
                                        <span class="text-green-600">🏡</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">3/5</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-green-600 h-2.5 rounded-full progress-bar" style="--progress-width: 60%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                        <span class="text-sm font-medium text-gray-700">Work</span>
                                        <span class="text-blue-600">💼</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">5/8</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-blue-600 h-2.5 rounded-full progress-bar" style="--progress-width: 62%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                        <span class="text-sm font-medium text-gray-700">Shopping</span>
                                        <span class="text-amber-600">🛒</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">3/3</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-amber-600 h-2.5 rounded-full progress-bar" style="--progress-width: 100%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input
                        type="text"
                        class="w-full pl-10 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200"
                        placeholder="Search tasks"
                    />
                </div>

                <div class="mb-6 flex justify-between items-center">
                    <div class="relative">
                        <button class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white">
                            All tasks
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

                <!-- Today's Tasks -->
                <div class="bg-white rounded-lg border border-gray-200 mb-6">
                    <div class="p-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-800">Today's Tasks</h2>
                    </div>

                    <div class="divide-y divide-gray-100">
                        <div class="task-item flex items-start p-4 hover:bg-gray-50">
                            <div class="task-checkbox mr-3 mt-0.5"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900 task-text">Complete project proposal</p>
                                    <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                        Work
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">Due today at 5:00 PM</p>
                            </div>
                        </div>

                        <div class="task-item flex items-start p-4 hover:bg-gray-50">
                            <div class="task-checkbox mr-3 mt-0.5"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900 task-text">Call with client</p>
                                    <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                        Work
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">Meeting at 2:00 PM</p>
                            </div>
                        </div>

                        <div class="task-item flex items-start p-4 hover:bg-gray-50">
                            <div class="task-checkbox mr-3 mt-0.5 completed"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900 task-text completed">Send weekly report</p>
                                    <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                        Work
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">Completed at 10:30 AM</p>
                            </div>
                        </div>

                        <div class="task-item flex items-start p-4 hover:bg-gray-50">
                            <div class="task-checkbox mr-3 mt-0.5"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900 task-text">Buy groceries</p>
                                    <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                        Personal
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">Due today at 7:00 PM</p>
                            </div>
                        </div>

                        <div class="task-item flex items-start p-4 hover:bg-gray-50">
                            <div class="task-checkbox mr-3 mt-0.5"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900 task-text">Gym workout</p>
                                    <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-purple-100 text-purple-800">
                                        Health
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">Due today at 6:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Tasks -->
                <div class="bg-white rounded-lg border border-gray-200">
                    <div class="p-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-800">Upcoming Tasks</h2>
                    </div>

                    <div class="divide-y divide-gray-100">
                        <div class="task-item flex items-start p-4 hover:bg-gray-50">
                            <div class="task-checkbox mr-3 mt-0.5"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900 task-text">Team meeting</p>
                                    <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                        Work
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">Tomorrow at 10:00 AM</p>
                            </div>
                        </div>

                        <div class="task-item flex items-start p-4 hover:bg-gray-50">
                            <div class="task-checkbox mr-3 mt-0.5"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900 task-text">Dentist appointment</p>
                                    <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-purple-100 text-purple-800">
                                        Health
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">Mar 22, 2:30 PM</p>
                            </div>
                        </div>

                        <div class="task-item flex items-start p-4 hover:bg-gray-50">
                            <div class="task-checkbox mr-3 mt-0.5"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900 task-text">Review project deliverables</p>
                                    <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                        Work
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">Mar 23, 11:00 AM</p>
                            </div>
                        </div>

                        <div class="task-item flex items-start p-4 hover:bg-gray-50">
                            <div class="task-checkbox mr-3 mt-0.5"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900 task-text">Pay bills</p>
                                    <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                        Personal
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">Mar 25</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Task checkbox functionality
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.task-checkbox');

            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('click', function() {
                    this.classList.toggle('completed');
                    const taskItem = this.closest('.task-item');
                    const taskText = taskItem.querySelector('.task-text');

                    if (this.classList.contains('completed')) {
                        taskItem.classList.add('completed');
                        taskText.classList.add('completed');
                    } else {
                        taskItem.classList.remove('completed');
                        taskText.classList.remove('completed');
                    }
                });
            });

            // Initialize progress bars
            const progressBars = document.querySelectorAll('.progress-bar');
            progressBars.forEach(bar => {
                const width = bar.style.getPropertyValue('--progress-width');
                bar.style.width = width;
            });

            // Initialize Task Status Chart
            const ctx = document.getElementById('taskStatusChart').getContext('2d');
            const taskStatusChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Working on it', 'Done', 'Stuck'],
                    datasets: [{
                        data: [33.3, 33.3, 33.3],
                        backgroundColor: [
                            '#fbbf24', // amber-400
                            '#10b981', // green-500
                            '#ef4444', // red-500
                        ],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.formattedValue;
                                    const dataIndex = context.dataIndex;
                                    const count = Math.round(context.dataset.data[dataIndex] * 28 / 100);
                                    return `${label}: Count: ${count} (${value}%)`;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
 --}}

 <!DOCTYPE html>
 <html lang="en">
 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>To-Do List Dashboard</title>
     <!-- Tailwind CSS -->
     <script src="https://cdn.tailwindcss.com"></script>
     <script>
         tailwind.config = {
             theme: {
                 extend: {
                     colors: {
                         // Using your previous amber/orange accent colors
                     }
                 }
             }
         }
     </script>
     <!-- Inter Font -->
     <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
     <!-- Chart.js -->
     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     <style>
         body {
             font-family: 'Inter', sans-serif;
         }

         /* Custom checkbox styles */
         .task-checkbox {
             position: relative;
             width: 18px;
             height: 18px;
             border-radius: 50%;
             border: 2px solid #d1d5db;
             cursor: pointer;
             transition: all 0.2s;
         }

         .task-checkbox.completed {
             background-color: #10b981;
             border-color: #10b981;
         }

         .task-checkbox.completed::after {
             content: '';
             position: absolute;
             top: 3px;
             left: 6px;
             width: 4px;
             height: 8px;
             border: solid white;
             border-width: 0 2px 2px 0;
             transform: rotate(45deg);
         }

         .task-item.completed .task-text {
             text-decoration: line-through;
             color: #9ca3af;
         }

         /* Progress bar animation */
         @keyframes progress {
             0% { width: 0; }
             100% { width: var(--progress-width); }
         }

         .progress-bar {
             animation: progress 1s ease-in-out;
         }
     </style>
 </head>
 <body class="bg-white">
     <div class="flex h-screen bg-white">
         <!-- Sidebar - Using your previous sidebar style -->
         <div class="w-64 border-r border-gray-200 flex flex-col">
             <div class="p-3 flex items-center gap-2">
                 <div class="w-8 h-8 rounded-full bg-amber-600 flex items-center justify-center text-white">J</div>
                 <span class="font-medium">Jeffrey</span>
                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 ml-auto text-gray-500">
                     <path d="m6 9 6 6 6-6"/>
                 </svg>
             </div>

             <div class="px-3 py-2">
                 <button class="flex items-center gap-2 text-red-500 font-medium py-1.5 w-full">
                     <div class="w-5 h-5 rounded-full bg-red-500 flex items-center justify-center text-white">
                         <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                             <path d="M5 12h14"/>
                             <path d="M12 5v14"/>
                         </svg>
                     </div>
                     Add task
                 </button>
             </div>

             <div class="px-3 py-1">
                 <div class="flex items-center gap-2 py-1.5 text-gray-700">
                     <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-gray-500">
                         <circle cx="11" cy="11" r="8"/>
                         <path d="m21 21-4.3-4.3"/>
                     </svg>
                     Search
                 </div>
             </div>

             <nav class="flex-1">
                 <ul>
                     <li class="px-3 py-1">
                         <div class="flex items-center justify-between py-1.5">
                             <div class="flex items-center gap-2">
                                 <div class="w-5 h-5 flex items-center justify-center">
                                     <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                         <rect width="20" height="16" x="2" y="4" rx="2" />
                                         <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                     </svg>
                                 </div>
                                 Inbox
                             </div>
                             <span class="text-xs text-gray-500">3</span>
                         </div>
                     </li>
                     <li class="px-3 py-1 bg-gray-100">
                         <div class="flex items-center justify-between py-1.5">
                             <div class="flex items-center gap-2">
                                 <div class="w-5 h-5 flex items-center justify-center">
                                     <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                         <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                         <line x1="16" x2="16" y1="2" y2="6" />
                                         <line x1="8" x2="8" y1="2" y2="6" />
                                         <line x1="3" x2="21" y1="10" y2="10" />
                                     </svg>
                                 </div>
                                 Today
                             </div>
                             <span class="text-xs text-gray-500">5</span>
                         </div>
                     </li>
                     <li class="px-3 py-1">
                         <div class="flex items-center gap-2 py-1.5">
                             <div class="w-5 h-5 flex items-center justify-center">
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
                             </div>
                             Upcoming
                         </div>
                     </li>
                     <li class="px-3 py-1">
                         <div class="flex items-center gap-2 py-1.5">
                             <div class="w-5 h-5 flex items-center justify-center">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                     <path d="M9 5H2v7l6.29 6.29c.94.94 2.48.94 3.42 0l3.58-3.58c.94-.94.94-2.48 0-3.42L9 5Z" />
                                     <path d="M6 9.01V9" />
                                 </svg>
                             </div>
                             Filters & Labels
                         </div>
                     </li>
                     <li class="px-3 py-1">
                         <div class="flex items-center gap-2 py-1.5">
                             <div class="w-5 h-5 flex items-center justify-center">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                     <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                     <path d="m9 12 2 2 4-4" />
                                 </svg>
                             </div>
                             Completed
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
             <main class="flex-1 max-w-5xl mx-auto w-full py-10 px-4">
                 <div class="mb-6">
                     <h1 class="text-2xl font-bold mb-1">My Tasks</h1>
                     <p class="text-gray-600">Free plan</p>
                 </div>

                 <!-- Stats Cards -->
                 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                     <div class="bg-white rounded-lg border border-gray-200 p-6">
                         <div class="flex items-center justify-between mb-4">
                             <h3 class="text-gray-500 text-sm font-medium">Total Tasks</h3>
                             <span class="p-2 bg-amber-100 rounded-md">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-amber-600">
                                     <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                     <path d="m9 12 2 2 4-4" />
                                 </svg>
                             </span>
                         </div>
                         <div class="flex items-baseline">
                             <span class="text-3xl font-bold">28</span>
                             <span class="ml-2 text-green-500 text-sm font-medium flex items-center">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                     <path d="m5 12 7-7 7 7"/>
                                     <path d="M12 19V5"/>
                                 </svg>
                                 12%
                             </span>
                         </div>
                         <div class="text-gray-500 text-sm mt-1">from last week</div>
                     </div>

                     <div class="bg-white rounded-lg border border-gray-200 p-6">
                         <div class="flex items-center justify-between mb-4">
                             <h3 class="text-gray-500 text-sm font-medium">Completed</h3>
                             <span class="p-2 bg-green-100 rounded-md">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600">
                                     <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                     <path d="m9 12 2 2 4-4" />
                                 </svg>
                             </span>
                         </div>
                         <div class="flex items-baseline">
                             <span class="text-3xl font-bold">17</span>
                             <span class="ml-2 text-green-500 text-sm font-medium flex items-center">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                     <path d="m5 12 7-7 7 7"/>
                                     <path d="M12 19V5"/>
                                 </svg>
                                 8%
                             </span>
                         </div>
                         <div class="text-gray-500 text-sm mt-1">from last week</div>
                     </div>

                     <div class="bg-white rounded-lg border border-gray-200 p-6">
                         <div class="flex items-center justify-between mb-4">
                             <h3 class="text-gray-500 text-sm font-medium">In Progress</h3>
                             <span class="p-2 bg-yellow-100 rounded-md">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-yellow-600">
                                     <path d="M12 2v4"/>
                                     <path d="M12 18v4"/>
                                     <path d="M4.93 4.93l2.83 2.83"/>
                                     <path d="M16.24 16.24l2.83 2.83"/>
                                     <path d="M2 12h4"/>
                                     <path d="M18 12h4"/>
                                     <path d="M4.93 19.07l2.83-2.83"/>
                                     <path d="M16.24 7.76l2.83-2.83"/>
                                 </svg>
                             </span>
                         </div>
                         <div class="flex items-baseline">
                             <span class="text-3xl font-bold">8</span>
                             <span class="ml-2 text-red-500 text-sm font-medium flex items-center">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                     <path d="M19 12H5"/>
                                     <path d="M12 5v14"/>
                                 </svg>
                                 2%
                             </span>
                         </div>
                         <div class="text-gray-500 text-sm mt-1">from last week</div>
                     </div>

                     <div class="bg-white rounded-lg border border-gray-200 p-6">
                         <div class="flex items-center justify-between mb-4">
                             <h3 class="text-gray-500 text-sm font-medium">Overdue</h3>
                             <span class="p-2 bg-red-100 rounded-md">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-600">
                                     <path d="M12 8v4l3 3"/>
                                     <circle cx="12" cy="12" r="10"/>
                                 </svg>
                             </span>
                         </div>
                         <div class="flex items-baseline">
                             <span class="text-3xl font-bold">3</span>
                             <span class="ml-2 text-green-500 text-sm font-medium flex items-center">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                     <path d="m19 12-7 7-7-7"/>
                                     <path d="M12 5v14"/>
                                 </svg>
                                 5%
                             </span>
                         </div>
                         <div class="text-gray-500 text-sm mt-1">from last week</div>
                     </div>
                 </div>

                 <!-- Tasks by Status Chart -->
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                     <div class="bg-white rounded-lg border border-gray-200 p-6">
                         <div class="flex items-center justify-between mb-4">
                             <h2 class="text-lg font-semibold text-gray-800">Tasks by Status</h2>
                             <button class="text-gray-500 hover:text-gray-700">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                     <circle cx="12" cy="12" r="1"/>
                                     <circle cx="19" cy="12" r="1"/>
                                     <circle cx="5" cy="12" r="1"/>
                                 </svg>
                             </button>
                         </div>
                         <div class="relative" style="height: 250px;">
                             <canvas id="taskStatusChart"></canvas>
                         </div>
                         <div class="flex justify-center mt-4 space-x-6">
                             <div class="flex items-center">
                                 <span class="w-3 h-3 rounded-full bg-amber-400 mr-2"></span>
                                 <span class="text-sm text-gray-600">Working on it: 33.3%</span>
                             </div>
                             <div class="flex items-center">
                                 <span class="w-3 h-3 rounded-full bg-green-500 mr-2"></span>
                                 <span class="text-sm text-gray-600">Done: 33.3%</span>
                             </div>
                             <div class="flex items-center">
                                 <span class="w-3 h-3 rounded-full bg-red-500 mr-2"></span>
                                 <span class="text-sm text-gray-600">Stuck: 33.3%</span>
                             </div>
                         </div>
                     </div>

                     <!-- Project Progress -->
                     <div class="bg-white rounded-lg border border-gray-200 p-6">
                         <div class="flex items-center justify-between mb-4">
                             <h2 class="text-lg font-semibold text-gray-800">Project Progress</h2>
                             <button class="text-gray-500 hover:text-gray-700">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                     <circle cx="12" cy="12" r="1"/>
                                     <circle cx="19" cy="12" r="1"/>
                                     <circle cx="5" cy="12" r="1"/>
                                 </svg>
                             </button>
                         </div>

                         <div class="space-y-4">
                             <div>
                                 <div class="flex items-center justify-between mb-1">
                                     <div class="flex items-center gap-2">
                                         <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                         <span class="text-sm font-medium text-gray-700">Home</span>
                                         <span class="text-green-600">🏡</span>
                                     </div>
                                     <span class="text-sm font-medium text-gray-700">3/5</span>
                                 </div>
                                 <div class="w-full bg-gray-200 rounded-full h-2.5">
                                     <div class="bg-green-600 h-2.5 rounded-full progress-bar" style="--progress-width: 60%"></div>
                                 </div>
                             </div>

                             <div>
                                 <div class="flex items-center justify-between mb-1">
                                     <div class="flex items-center gap-2">
                                         <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                         <span class="text-sm font-medium text-gray-700">Work</span>
                                         <span class="text-blue-600">💼</span>
                                     </div>
                                     <span class="text-sm font-medium text-gray-700">5/8</span>
                                 </div>
                                 <div class="w-full bg-gray-200 rounded-full h-2.5">
                                     <div class="bg-blue-600 h-2.5 rounded-full progress-bar" style="--progress-width: 62%"></div>
                                 </div>
                             </div>

                             <div>
                                 <div class="flex items-center justify-between mb-1">
                                     <div class="flex items-center gap-2">
                                         <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                         <span class="text-sm font-medium text-gray-700">Shopping</span>
                                         <span class="text-amber-600">🛒</span>
                                     </div>
                                     <span class="text-sm font-medium text-gray-700">3/3</span>
                                 </div>
                                 <div class="w-full bg-gray-200 rounded-full h-2.5">
                                     <div class="bg-amber-600 h-2.5 rounded-full progress-bar" style="--progress-width: 100%"></div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>

                 <div class="relative mb-6">
                     <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                         <circle cx="11" cy="11" r="8"/>
                         <path d="m21 21-4.3-4.3"/>
                     </svg>
                     <input
                         type="text"
                         class="w-full pl-10 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200"
                         placeholder="Search tasks"
                     />
                 </div>

                 <div class="mb-6 flex justify-between items-center">
                     <div class="relative">
                         <button class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white">
                             All tasks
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

                 <!-- Today's Tasks -->
                 <div class="bg-white rounded-lg border border-gray-200 mb-6">
                     <div class="p-4 border-b border-gray-200">
                         <h2 class="text-lg font-semibold text-gray-800">Today's Tasks</h2>
                     </div>

                     <div class="divide-y divide-gray-100">
                         <div class="task-item flex items-start p-4 hover:bg-gray-50">
                             <div class="task-checkbox mr-3 mt-0.5"></div>
                             <div class="flex-1 min-w-0">
                                 <div class="flex items-center justify-between">
                                     <p class="text-sm font-medium text-gray-900 task-text">Complete project proposal</p>
                                     <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                         Work
                                     </span>
                                 </div>
                                 <p class="text-sm text-gray-500 mt-0.5">Due today at 5:00 PM</p>
                             </div>
                         </div>

                         <div class="task-item flex items-start p-4 hover:bg-gray-50">
                             <div class="task-checkbox mr-3 mt-0.5"></div>
                             <div class="flex-1 min-w-0">
                                 <div class="flex items-center justify-between">
                                     <p class="text-sm font-medium text-gray-900 task-text">Call with client</p>
                                     <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                         Work
                                     </span>
                                 </div>
                                 <p class="text-sm text-gray-500 mt-0.5">Meeting at 2:00 PM</p>
                             </div>
                         </div>

                         <div class="task-item flex items-start p-4 hover:bg-gray-50">
                             <div class="task-checkbox mr-3 mt-0.5 completed"></div>
                             <div class="flex-1 min-w-0">
                                 <div class="flex items-center justify-between">
                                     <p class="text-sm font-medium text-gray-900 task-text completed">Send weekly report</p>
                                     <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                         Work
                                     </span>
                                 </div>
                                 <p class="text-sm text-gray-500 mt-0.5">Completed at 10:30 AM</p>
                             </div>
                         </div>

                         <div class="task-item flex items-start p-4 hover:bg-gray-50">
                             <div class="task-checkbox mr-3 mt-0.5"></div>
                             <div class="flex-1 min-w-0">
                                 <div class="flex items-center justify-between">
                                     <p class="text-sm font-medium text-gray-900 task-text">Buy groceries</p>
                                     <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                         Personal
                                     </span>
                                 </div>
                                 <p class="text-sm text-gray-500 mt-0.5">Due today at 7:00 PM</p>
                             </div>
                         </div>

                         <div class="task-item flex items-start p-4 hover:bg-gray-50">
                             <div class="task-checkbox mr-3 mt-0.5"></div>
                             <div class="flex-1 min-w-0">
                                 <div class="flex items-center justify-between">
                                     <p class="text-sm font-medium text-gray-900 task-text">Gym workout</p>
                                     <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-purple-100 text-purple-800">
                                         Health
                                     </span>
                                 </div>
                                 <p class="text-sm text-gray-500 mt-0.5">Due today at 6:00 PM</p>
                             </div>
                         </div>
                     </div>
                 </div>

                 <!-- Upcoming Tasks -->
                 <div class="bg-white rounded-lg border border-gray-200">
                     <div class="p-4 border-b border-gray-200">
                         <h2 class="text-lg font-semibold text-gray-800">Upcoming Tasks</h2>
                     </div>

                     <div class="divide-y divide-gray-100">
                         <div class="task-item flex items-start p-4 hover:bg-gray-50">
                             <div class="task-checkbox mr-3 mt-0.5"></div>
                             <div class="flex-1 min-w-0">
                                 <div class="flex items-center justify-between">
                                     <p class="text-sm font-medium text-gray-900 task-text">Team meeting</p>
                                     <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                         Work
                                     </span>
                                 </div>
                                 <p class="text-sm text-gray-500 mt-0.5">Tomorrow at 10:00 AM</p>
                             </div>
                         </div>

                         <div class="task-item flex items-start p-4 hover:bg-gray-50">
                             <div class="task-checkbox mr-3 mt-0.5"></div>
                             <div class="flex-1 min-w-0">
                                 <div class="flex items-center justify-between">
                                     <p class="text-sm font-medium text-gray-900 task-text">Dentist appointment</p>
                                     <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-purple-100 text-purple-800">
                                         Health
                                     </span>
                                 </div>
                                 <p class="text-sm text-gray-500 mt-0.5">Mar 22, 2:30 PM</p>
                             </div>
                         </div>

                         <div class="task-item flex items-start p-4 hover:bg-gray-50">
                             <div class="task-checkbox mr-3 mt-0.5"></div>
                             <div class="flex-1 min-w-0">
                                 <div class="flex items-center justify-between">
                                     <p class="text-sm font-medium text-gray-900 task-text">Review project deliverables</p>
                                     <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                         Work
                                     </span>
                                 </div>
                                 <p class="text-sm text-gray-500 mt-0.5">Mar 23, 11:00 AM</p>
                             </div>
                         </div>

                         <div class="task-item flex items-start p-4 hover:bg-gray-50">
                             <div class="task-checkbox mr-3 mt-0.5"></div>
                             <div class="flex-1 min-w-0">
                                 <div class="flex items-center justify-between">
                                     <p class="text-sm font-medium text-gray-900 task-text">Pay bills</p>
                                     <span class="ml-2 flex-shrink-0 inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                         Personal
                                     </span>
                                 </div>
                                 <p class="text-sm text-gray-500 mt-0.5">Mar 25</p>
                             </div>
                         </div>
                     </div>
                 </div>
             </main>
         </div>
     </div>

     <script>
         // Task checkbox functionality
         document.addEventListener('DOMContentLoaded', function() {
             const checkboxes = document.querySelectorAll('.task-checkbox');

             checkboxes.forEach(checkbox => {
                 checkbox.addEventListener('click', function() {
                     this.classList.toggle('completed');
                     const taskItem = this.closest('.task-item');
                     const taskText = taskItem.querySelector('.task-text');

                     if (this.classList.contains('completed')) {
                         taskItem.classList.add('completed');
                         taskText.classList.add('completed');
                     } else {
                         taskItem.classList.remove('completed');
                         taskText.classList.remove('completed');
                     }
                 });
             });

             // Initialize progress bars
             const progressBars = document.querySelectorAll('.progress-bar');
             progressBars.forEach(bar => {
                 const width = bar.style.getPropertyValue('--progress-width');
                 bar.style.width = width;
             });

             // Initialize Task Status Chart
             const ctx = document.getElementById('taskStatusChart').getContext('2d');
             const taskStatusChart = new Chart(ctx, {
                 type: 'pie',
                 data: {
                     labels: ['Working on it', 'Done', 'Stuck'],
                     datasets: [{
                         data: [33.3, 33.3, 33.3],
                         backgroundColor: [
                             '#fbbf24', // amber-400
                             '#10b981', // green-500
                             '#ef4444', // red-500
                         ],
                         borderWidth: 0,
                         hoverOffset: 4
                     }]
                 },
                 options: {
                     responsive: true,
                     maintainAspectRatio: false,
                     plugins: {
                         legend: {
                             display: false
                         },
                         tooltip: {
                             callbacks: {
                                 label: function(context) {
                                     const label = context.label || '';
                                     const value = context.formattedValue;
                                     const dataIndex = context.dataIndex;
                                     const count = Math.round(context.dataset.data[dataIndex] * 28 / 100);
                                     return `${label}: Count: ${count} (${value}%)`;
                                 }
                             }
                         }
                     }
                 }
             });
         });
     </script>
 </body>
 </html>


