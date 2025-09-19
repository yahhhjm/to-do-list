<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task.cm | Upcoming Tasks</title>
    <!-- Favicons -->
    <link href="img/fcon.png" rel="icon">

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
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom checkbox styling */
        .custom-checkbox {
            appearance: none;
            width: 1rem;
            height: 1rem;
            border: 2px solid #d1d5db;
            border-radius: 0.25rem;
            background-color: #f9fafb;
            cursor: pointer;
            position: relative;
        }

        .custom-checkbox:checked {
            background-color: #ea580c;
            border-color: #ea580c;
        }

        .custom-checkbox:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .custom-checkbox:focus {
            outline: none;
            box-shadow: 0 0 0 2px #ea580c;
        }

        /* Calendar styling */
        .calendar-day {
            transition: all 0.2s ease;
        }

        .calendar-day:hover {
            background-color: #f3f4f6;
        }

        .calendar-day.today {
            background-color: #ea580c;
            color: white;
        }

        .calendar-day.has-tasks {
            background-color: #fef3c7;
            color: #92400e;
        }

        .calendar-day.selected {
            background-color: #fb923c;
            color: white;
        }

        /* Task hover effects */
        .task-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        /* Star animation */
        .star-button:hover {
            transform: scale(1.1);
        }

        /* Overdue task styling */
        .overdue-task {
            border-left: 4px solid #ef4444;
            background-color: #fef2f2;
        }

        /* Due soon styling */
        .due-soon-task {
            border-left: 4px solid #f59e0b;
            background-color: #fffbeb;
        }

        /* Modal animation */
        .modal-backdrop {
            backdrop-filter: blur(4px);
        }
    </style>
</head>
<body class="bg-white">
    <div class="flex h-screen bg-white">

        <!-- Sidebar (Same as your existing sidebar) -->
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

            <!-- Add task button -->
            <div class="px-3 py-2">
                <button id="sidebarAddTaskButton" class="flex items-center gap-2 text-red-500 font-medium py-1.5 w-full" onclick="toggleSidebarForm()">
                    <div id="sidebarIconCircle" class="w-5 h-5 rounded-full bg-red-500 flex items-center justify-center text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="M12 5v14"/>
                        </svg>
                    </div>
                    Add Task
                </button>

                <div id="sidebarTaskForm" class="mt-4 hidden">
                    <form class="space-y-4" onsubmit="handleSidebarTaskSubmit(event)">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Title</label>
                            <input type="text" id="sidebarTaskTitle" class="mt-1 block w-full border border-gray-300 rounded-md p-2" placeholder="Task Title" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea id="sidebarTaskDescription" class="mt-1 block w-full border border-gray-300 rounded-md p-2" rows="3" placeholder="Task Description"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Due Date</label>
                            <input type="date" id="sidebarTaskDate" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required>
                        </div>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md w-full">Save Task</button>
                    </form>
                </div>
            </div>

            <!-- Search button -->
            <div class="px-3 py-1">
                <div class="flex items-center gap-2 py-1.5 text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input id="sidebarSearchInput" type="text" class="transition-all duration-300 ease-in-out border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hidden w-full" placeholder="Search tasks..." oninput="handleSidebarSearch()">
                    <button id="sidebarSearchButton" class="text-gray-700 font-medium" onclick="toggleSidebarSearch()">Search</button>
                </div>
            </div>

            <nav class="flex-1">
                <ul>
                    <!-- Dashboard -->
                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
                        <div class="flex items-center justify-between py-1.5">
                            <div class="flex items-center gap-2">
                                <a href="dashboard">
                                    <div class="w-5 h-5 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                            <path d="M3 13h8V3H3v10zM3 21h8v-6H3v6zM13 21h8V11h-8v10zM13 3v6h8V3h-8z" />
                                        </svg>
                                    </div>
                                </a>
                                <a href="dashboard">Dashboard</a>
                            </div>
                        </div>
                    </li>

                    <!-- All task button -->
                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
                        <div class="flex items-center justify-between py-1.5">
                            <div class="flex items-center gap-2">
                                <a href="task">
                                    <div class="w-5 h-5 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                            <path d="M9 11l3 3L22 4" />
                                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                                        </svg>
                                    </div>
                                </a>
                                <a href="task">All Task</a>
                            </div>
                            <span class="text-xs text-gray-500" id="sidebar-all-tasks-count">8</span>
                        </div>
                    </li>

                    <!-- Today -->
                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
                        <div class="flex items-center justify-between py-1.5">
                            <div class="flex items-center gap-2">
                                <a href="today">
                                    <div class="w-5 h-5 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                            <line x1="16" x2="16" y1="2" y2="6" />
                                            <line x1="8" x2="8" y1="2" y2="6" />
                                            <line x1="3" x2="21" y1="10" y2="10" />
                                        </svg>
                                    </div>
                                </a>
                                <a href="today" class="text-gray-700">Today</a>
                            </div>
                            <span class="text-xs text-gray-500" id="sidebar-today-count">4</span>
                        </div>
                    </li>

                    <!-- Upcoming (Active) -->
                    <li class="px-3 py-1 bg-orange-600 rounded">
                        <div class="flex items-center gap-2 py-1.5">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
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
                            <span class="text-white">Upcoming</span>
                        </div>
                    </li>

                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
                        <div class="flex items-center gap-2 py-1.5">
                            <a href="filters_labels">
                                <div class="w-5 h-5 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                        <path d="M9 5H2v7l6.29 6.29c.94.94 2.48.94 3.42 0l3.58-3.58c.94-.94.94-2.48 0-3.42L9 5Z" />
                                        <path d="M6 9.01V9" />
                                    </svg>
                                </div>
                            </a>
                            <a href="filter">Filters & Labels</a>
                        </div>
                    </li>

                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
                        <div class="flex items-center gap-2 py-1.5">
                            <a href="completed">
                                <div class="w-5 h-5 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                        <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                </div>
                            </a>
                            <a href="completed">Completed</a>
                        </div>
                    </li>
                </ul>

                <div class="mt-4 px-3">
                    <div class="flex items-center justify-between py-1.5">
                        <div class="flex items-center gap-2 font-medium">
                            My Projects
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </div>

                    <ul class="mt-1">
                        <li class="px-3 py-1 bg-orange-50">
                            <div class="flex items-center justify-between py-1.5">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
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

        <!-- Main Content Area -->
        <div class="ml-64 flex-1 min-h-screen bg-gray-50 p-6">
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
                                <i data-lucide="calendar-days" class="text-orange-600 w-8 h-8"></i>
                                Upcoming Tasks
                            </h1>
                            <p class="text-gray-600 mt-1">Plan and organize your future tasks</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <!-- View Toggle -->
                            <div class="flex bg-gray-100 rounded-lg p-1">
                                <button id="list-view-btn" onclick="setView('list')" class="px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm">
                                    <i data-lucide="list" class="w-4 h-4 mr-1 inline"></i>
                                    List
                                </button>
                                <button id="calendar-view-btn" onclick="setView('calendar')" class="px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900">
                                    <i data-lucide="calendar" class="w-4 h-4 mr-1 inline"></i>
                                    Calendar
                                </button>
                            </div>

                            <!-- Filter Dropdown -->
                            <div class="relative">
                                <button id="filter-button" class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                                    <i data-lucide="filter" class="w-4 h-4"></i>
                                    <span id="filter-label">All Tasks</span>
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </button>

                                <div id="filter-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                                    <div class="py-1">
                                        <button onclick="setFilter('all')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">All Tasks</button>
                                        <button onclick="setFilter('overdue')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Overdue</button>
                                        <button onclick="setFilter('due-soon')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Due Soon (7 days)</button>
                                        <button onclick="setFilter('this-week')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">This Week</button>
                                        <button onclick="setFilter('next-week')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Next Week</button>
                                        <button onclick="setFilter('this-month')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">This Month</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Add Task Button -->
                            <button id="add-task-button" class="flex items-center gap-2 px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                Add Task
                            </button>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Overdue</p>
                                    <p class="text-2xl font-bold text-red-600" id="overdue-count">0</p>
                                </div>
                                <i data-lucide="alert-circle" class="w-8 h-8 text-red-500"></i>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Due Soon</p>
                                    <p class="text-2xl font-bold text-yellow-600" id="due-soon-count">0</p>
                                </div>
                                <i data-lucide="clock" class="w-8 h-8 text-yellow-500"></i>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">This Week</p>
                                    <p class="text-2xl font-bold text-blue-600" id="this-week-count">0</p>
                                </div>
                                <i data-lucide="calendar-days" class="w-8 h-8 text-blue-500"></i>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Total Upcoming</p>
                                    <p class="text-2xl font-bold text-green-600" id="total-upcoming-count">0</p>
                                </div>
                                <i data-lucide="calendar-check" class="w-8 h-8 text-green-500"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- List View -->
                <div id="list-view" class="space-y-6">
                    <!-- Overdue Section -->
                    <div id="overdue-section" class="hidden">
                        <h2 class="text-lg font-semibold text-red-600 mb-3 flex items-center gap-2">
                            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                            Overdue Tasks
                        </h2>
                        <div id="overdue-tasks" class="space-y-3"></div>
                    </div>

                    <!-- Due Soon Section -->
                    <div id="due-soon-section" class="hidden">
                        <h2 class="text-lg font-semibold text-yellow-600 mb-3 flex items-center gap-2">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                            Due Soon (Next 7 Days)
                        </h2>
                        <div id="due-soon-tasks" class="space-y-3"></div>
                    </div>

                    <!-- Grouped by Date -->
                    <div id="grouped-tasks"></div>
                </div>

                <!-- Calendar View -->
                <div id="calendar-view" class="hidden">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <!-- Calendar Header -->
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-semibold text-gray-900" id="calendar-month-year"></h2>
                            <div class="flex items-center gap-2">
                                <button onclick="previousMonth()" class="p-2 hover:bg-gray-100 rounded-md">
                                    <i data-lucide="chevron-left" class="w-5 h-5"></i>
                                </button>
                                <button onclick="nextMonth()" class="p-2 hover:bg-gray-100 rounded-md">
                                    <i data-lucide="chevron-right" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Calendar Grid -->
                        <div class="grid grid-cols-7 gap-1 mb-4">
                            <div class="p-3 text-center text-sm font-medium text-gray-500">Sun</div>
                            <div class="p-3 text-center text-sm font-medium text-gray-500">Mon</div>
                            <div class="p-3 text-center text-sm font-medium text-gray-500">Tue</div>
                            <div class="p-3 text-center text-sm font-medium text-gray-500">Wed</div>
                            <div class="p-3 text-center text-sm font-medium text-gray-500">Thu</div>
                            <div class="p-3 text-center text-sm font-medium text-gray-500">Fri</div>
                            <div class="p-3 text-center text-sm font-medium text-gray-500">Sat</div>
                        </div>
                        <div id="calendar-grid" class="grid grid-cols-7 gap-1"></div>

                        <!-- Selected Date Tasks -->
                        <div id="selected-date-tasks" class="mt-6 hidden">
                            <h3 class="text-lg font-medium text-gray-900 mb-3" id="selected-date-title"></h3>
                            <div id="selected-date-task-list" class="space-y-2"></div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div id="empty-state" class="hidden bg-white rounded-lg border border-gray-200 shadow-sm">
                    <div class="p-8 text-center">
                        <i data-lucide="calendar-x" class="mx-auto text-gray-400 mb-4 w-12 h-12"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No upcoming tasks</h3>
                        <p class="text-gray-600 mb-4">You're all caught up! Add a new task to get started.</p>
                        <button onclick="openAddTaskModal()" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700">
                            Add Your First Task
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Task Modal -->
    <div id="add-task-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 modal-backdrop flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4 transform transition-all">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Add New Task</h2>
                <button id="close-modal" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="add-task-form" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" id="task-title" placeholder="Enter task title" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors" required />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="task-description" placeholder="Enter task description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                        <input type="date" id="task-date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors" required />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                        <select id="task-priority" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Time (Optional)</label>
                    <input type="time" id="task-time" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors" />
                </div>

                <div class="flex gap-2 pt-4">
                    <button type="button" id="cancel-task" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors">
                        Add Task
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Sample upcoming tasks data
        let upcomingTasks = [
            {
                id: 1,
                title: "Client presentation",
                description: "Present the new project proposal to the client",
                dueDate: "2024-01-15",
                time: "14:00",
                priority: "high",
                project: "Work",
                completed: false,
                starred: true,
            },
            {
                id: 2,
                title: "Doctor appointment",
                description: "Annual health checkup",
                dueDate: "2024-01-12",
                time: "10:30",
                priority: "medium",
                project: "Personal",
                completed: false,
                starred: false,
            },
            {
                id: 3,
                title: "Submit tax documents",
                description: "Gather and submit all required tax documents",
                dueDate: "2024-01-20",
                time: "",
                priority: "high",
                project: "Personal",
                completed: false,
                starred: false,
            },
            {
                id: 4,
                title: "Team building event",
                description: "Company team building activities",
                dueDate: "2024-01-18",
                time: "09:00",
                priority: "low",
                project: "Work",
                completed: false,
                starred: false,
            },
            {
                id: 5,
                title: "Website redesign review",
                description: "Review the new website design mockups",
                dueDate: "2024-01-08",
                time: "15:30",
                priority: "medium",
                project: "Work",
                completed: false,
                starred: true,
            },
            {
                id: 6,
                title: "Grocery shopping",
                description: "Weekly grocery shopping",
                dueDate: "2024-01-14",
                time: "11:00",
                priority: "low",
                project: "Personal",
                completed: false,
                starred: false,
            },
        ];

        let currentView = 'list';
        let currentFilter = 'all';
        let currentDate = new Date();
        let selectedDate = null;
        let openDropdown = null;

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Lucide icons
            lucide.createIcons();

            // Set minimum date for new tasks to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('task-date').min = today;
            document.getElementById('sidebarTaskDate').min = today;

            // Event listeners
            setupEventListeners();

            // Initial render
            renderTasks();
            updateStats();
            renderCalendar();
        });

        function setupEventListeners() {
            // View toggle
            document.getElementById('list-view-btn').addEventListener('click', () => setView('list'));
            document.getElementById('calendar-view-btn').addEventListener('click', () => setView('calendar'));

            // Filter dropdown
            document.getElementById('filter-button').addEventListener('click', toggleFilterDropdown);

            // Add task modal
            document.getElementById('add-task-button').addEventListener('click', openAddTaskModal);
            document.getElementById('close-modal').addEventListener('click', closeAddTaskModal);
            document.getElementById('cancel-task').addEventListener('click', closeAddTaskModal);
            document.getElementById('add-task-form').addEventListener('submit', handleAddTask);

            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('#filter-button') && !e.target.closest('#filter-dropdown')) {
                    closeFilterDropdown();
                }

                if (!e.target.closest('#userDropdownMenu') && !e.target.closest('svg[onclick="toggleUserDropdown()"]')) {
                    closeUserDropdown();
                }

                if (openDropdown && !e.target.closest('.task-actions')) {
                    closeTaskDropdown();
                }
            });
        }

        // Sidebar functions
        function toggleUserDropdown() {
            const menu = document.getElementById('userDropdownMenu');
            menu.classList.toggle('hidden');
        }

        function closeUserDropdown() {
            document.getElementById('userDropdownMenu').classList.add('hidden');
        }

        function toggleSidebarForm() {
            const form = document.getElementById('sidebarTaskForm');
            form.classList.toggle('hidden');

            const button = document.getElementById('sidebarAddTaskButton');
            button.innerHTML = form.classList.contains('hidden')
                ? `<div id="sidebarIconCircle" class="w-5 h-5 rounded-full bg-red-500 flex items-center justify-center text-white">
                     <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                       <path d="M5 12h14"/>
                       <path d="M12 5v14"/>
                     </svg>
                   </div> Add Task`
                : `<div id="sidebarIconCircle" class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center text-white">
                     <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                       <path d="M5 12h14"/>
                       <path d="M12 5v14"/>
                     </svg>
                   </div> Cancel`;
        }

        function handleSidebarTaskSubmit(e) {
            e.preventDefault();

            const title = document.getElementById('sidebarTaskTitle').value.trim();
            const description = document.getElementById('sidebarTaskDescription').value.trim();
            const dueDate = document.getElementById('sidebarTaskDate').value;

            if (!title || !dueDate) return;

            const newTask = {
                id: Date.now(),
                title,
                description,
                dueDate,
                time: "",
                priority: "medium",
                project: "Home",
                completed: false,
                starred: false,
            };

            upcomingTasks.push(newTask);
            renderTasks();
            updateStats();
            renderCalendar();

            // Reset form
            document.getElementById('sidebarTaskTitle').value = '';
            document.getElementById('sidebarTaskDescription').value = '';
            document.getElementById('sidebarTaskDate').value = '';
            toggleSidebarForm();
        }

        function toggleSidebarSearch() {
            const searchInput = document.getElementById('sidebarSearchInput');
            const searchButton = document.getElementById('sidebarSearchButton');

            searchInput.classList.toggle('hidden');

            if (!searchInput.classList.contains('hidden')) {
                searchInput.focus();
                searchButton.textContent = 'Close';
            } else {
                searchButton.textContent = 'Search';
                searchInput.value = '';
            }
        }

        function handleSidebarSearch() {
            const query = document.getElementById('sidebarSearchInput').value;
            console.log('Search query:', query);
            // Implement your search logic here
        }

        // View functions
        function setView(view) {
            currentView = view;

            // Update buttons
            const listBtn = document.getElementById('list-view-btn');
            const calendarBtn = document.getElementById('calendar-view-btn');

            if (view === 'list') {
                listBtn.className = 'px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm';
                calendarBtn.className = 'px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900';
                document.getElementById('list-view').classList.remove('hidden');
                document.getElementById('calendar-view').classList.add('hidden');
            } else {
                calendarBtn.className = 'px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm';
                listBtn.className = 'px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900';
                document.getElementById('calendar-view').classList.remove('hidden');
                document.getElementById('list-view').classList.add('hidden');
                renderCalendar();
            }
        }

        // Filter functions
        function toggleFilterDropdown() {
            const dropdown = document.getElementById('filter-dropdown');
            dropdown.classList.toggle('hidden');
        }

        function closeFilterDropdown() {
            document.getElementById('filter-dropdown').classList.add('hidden');
        }

        function setFilter(filter) {
            currentFilter = filter;
            const labels = {
                'all': 'All Tasks',
                'overdue': 'Overdue',
                'due-soon': 'Due Soon (7 days)',
                'this-week': 'This Week',
                'next-week': 'Next Week',
                'this-month': 'This Month'
            };
            document.getElementById('filter-label').textContent = labels[filter];
            closeFilterDropdown();
            renderTasks();
        }

        // Modal functions
        function openAddTaskModal() {
            document.getElementById('add-task-modal').classList.remove('hidden');
            document.getElementById('task-title').focus();
        }

        function closeAddTaskModal() {
            document.getElementById('add-task-modal').classList.add('hidden');
            document.getElementById('add-task-form').reset();
        }

        function handleAddTask(e) {
            e.preventDefault();

            const title = document.getElementById('task-title').value.trim();
            const description = document.getElementById('task-description').value.trim();
            const dueDate = document.getElementById('task-date').value;
            const priority = document.getElementById('task-priority').value;
            const time = document.getElementById('task-time').value;

            if (!title || !dueDate) return;

            const newTask = {
                id: Date.now(),
                title,
                description,
                dueDate,
                time,
                priority,
                project: "Home",
                completed: false,
                starred: false,
            };

            upcomingTasks.push(newTask);
            renderTasks();
            updateStats();
            renderCalendar();
            closeAddTaskModal();
        }

        // Task functions
        function getFilteredTasks() {
            const today = new Date();
            const todayStr = today.toISOString().split('T')[0];

            return upcomingTasks.filter(task => {
                if (task.completed) return false;

                const taskDate = new Date(task.dueDate);
                const daysDiff = Math.ceil((taskDate - today) / (1000 * 60 * 60 * 24));

                switch (currentFilter) {
                    case 'overdue':
                        return task.dueDate < todayStr;
                    case 'due-soon':
                        return daysDiff >= 0 && daysDiff <= 7;
                    case 'this-week':
                        const startOfWeek = new Date(today);
                        startOfWeek.setDate(today.getDate() - today.getDay());
                        const endOfWeek = new Date(startOfWeek);
                        endOfWeek.setDate(startOfWeek.getDate() + 6);
                        return taskDate >= startOfWeek && taskDate <= endOfWeek;
                    case 'next-week':
                        const nextWeekStart = new Date(today);
                        nextWeekStart.setDate(today.getDate() + (7 - today.getDay()));
                        const nextWeekEnd = new Date(nextWeekStart);
                        nextWeekEnd.setDate(nextWeekStart.getDate() + 6);
                        return taskDate >= nextWeekStart && taskDate <= nextWeekEnd;
                    case 'this-month':
                        return taskDate.getMonth() === today.getMonth() && taskDate.getFullYear() === today.getFullYear();
                    default:
                        return task.dueDate >= todayStr;
                }
            });
        }

        function renderTasks() {
            const filteredTasks = getFilteredTasks();

            if (filteredTasks.length === 0) {
                document.getElementById('list-view').innerHTML = '';
                document.getElementById('empty-state').classList.remove('hidden');
                return;
            }

            document.getElementById('empty-state').classList.add('hidden');

            // Group tasks
            const today = new Date().toISOString().split('T')[0];
            const overdueTasks = filteredTasks.filter(task => task.dueDate < today);
            const dueSoonTasks = filteredTasks.filter(task => {
                const daysDiff = Math.ceil((new Date(task.dueDate) - new Date()) / (1000 * 60 * 60 * 24));
                return daysDiff >= 0 && daysDiff <= 7;
            });

            // Render overdue section
            const overdueSection = document.getElementById('overdue-section');
            const overdueContainer = document.getElementById('overdue-tasks');
            if (overdueTasks.length > 0) {
                overdueSection.classList.remove('hidden');
                overdueContainer.innerHTML = overdueTasks.map(task => createTaskHTML(task, true)).join('');
            } else {
                overdueSection.classList.add('hidden');
            }

            // Render due soon section
            const dueSoonSection = document.getElementById('due-soon-section');
            const dueSoonContainer = document.getElementById('due-soon-tasks');
            if (dueSoonTasks.length > 0 && currentFilter === 'all') {
                dueSoonSection.classList.remove('hidden');
                dueSoonContainer.innerHTML = dueSoonTasks.map(task => createTaskHTML(task, false, true)).join('');
            } else {
                dueSoonSection.classList.add('hidden');
            }

            // Group remaining tasks by date
            const remainingTasks = filteredTasks.filter(task => {
                const daysDiff = Math.ceil((new Date(task.dueDate) - new Date()) / (1000 * 60 * 60 * 24));
                return !(task.dueDate < today) && !(daysDiff >= 0 && daysDiff <= 7 && currentFilter === 'all');
            });

            const groupedTasks = groupTasksByDate(remainingTasks);
            const groupedContainer = document.getElementById('grouped-tasks');
            groupedContainer.innerHTML = Object.keys(groupedTasks)
                .sort()
                .map(date => createDateGroupHTML(date, groupedTasks[date]))
                .join('');

            // Re-initialize Lucide icons
            lucide.createIcons();
        }

        function groupTasksByDate(tasks) {
            return tasks.reduce((groups, task) => {
                const date = task.dueDate;
                if (!groups[date]) {
                    groups[date] = [];
                }
                groups[date].push(task);
                return groups;
            }, {});
        }

        function createDateGroupHTML(date, tasks) {
            const dateObj = new Date(date);
            const formattedDate = dateObj.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            return `
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3 flex items-center gap-2">
                        <i data-lucide="calendar" class="w-5 h-5 text-orange-600"></i>
                        ${formattedDate}
                    </h2>
                    <div class="space-y-3">
                        ${tasks.map(task => createTaskHTML(task)).join('')}
                    </div>
                </div>
            `;
        }

        function createTaskHTML(task, isOverdue = false, isDueSoon = false) {
            const priorityColors = {
                'high': 'bg-red-100 text-red-800 border-red-200',
                'medium': 'bg-yellow-100 text-yellow-800 border-yellow-200',
                'low': 'bg-green-100 text-green-800 border-green-200'
            };

            const timeDisplay = task.time ?
                `<div class="flex items-center gap-1 text-sm text-gray-500">
                    <i data-lucide="clock" class="w-3 h-3"></i>
                    ${formatTime(task.time)}
                </div>` : '';

            const cardClass = isOverdue ? 'overdue-task' : isDueSoon ? 'due-soon-task' : '';

            return `
                <div class="task-card bg-white rounded-lg border border-gray-200 shadow-sm transition-all duration-200 ${cardClass}">
                    <div class="p-4">
                        <div class="flex items-start gap-4">
                            <div class="mt-1">
                                <input
                                    type="checkbox"
                                    ${task.completed ? 'checked' : ''}
                                    onchange="toggleTaskCompletion(${task.id})"
                                    class="custom-checkbox"
                                />
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h3 class="font-medium ${task.completed ? 'line-through text-gray-500' : 'text-gray-900'}">
                                            ${task.title}
                                        </h3>
                                        ${task.description ?
                                            `<p class="text-sm mt-1 ${task.completed ? 'line-through text-gray-400' : 'text-gray-600'}">
                                                ${task.description}
                                            </p>` : ''
                                        }

                                        <div class="flex items-center gap-3 mt-3">
                                            <div class="flex items-center gap-1 text-sm text-gray-500">
                                                <i data-lucide="calendar" class="w-3 h-3"></i>
                                                ${formatDate(task.dueDate)}
                                            </div>

                                            ${timeDisplay}

                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium border ${priorityColors[task.priority]}">
                                                <i data-lucide="flag" class="w-3 h-3 mr-1"></i>
                                                ${task.priority}
                                            </span>

                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                                ${task.project}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 ml-4">
                                        <button
                                            onclick="toggleTaskStar(${task.id})"
                                            class="star-button p-1 rounded hover:bg-gray-100 transition-all ${task.starred ? 'text-yellow-500' : 'text-gray-400'}"
                                        >
                                            <i data-lucide="star" class="w-4 h-4 ${task.starred ? 'fill-current' : ''}"></i>
                                        </button>

                                        <div class="relative task-actions">
                                            <button
                                                onclick="toggleTaskDropdown(${task.id})"
                                                class="p-1 rounded hover:bg-gray-100 text-gray-400 transition-colors"
                                            >
                                                <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                                            </button>

                                            <div id="dropdown-${task.id}" class="hidden absolute right-0 mt-2 w-32 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                                                <div class="py-1">
                                                    <button onclick="editTask(${task.id})" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 flex items-center gap-2 transition-colors">
                                                        <i data-lucide="edit-3" class="w-3 h-3"></i>
                                                        Edit
                                                    </button>
                                                    <button onclick="deleteTask(${task.id})" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100 flex items-center gap-2 transition-colors">
                                                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                        Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        // Calendar functions
        function renderCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();

            // Update header
            document.getElementById('calendar-month-year').textContent =
                currentDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

            // Get first day of month and number of days
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            const daysInMonth = lastDay.getDate();
            const startingDayOfWeek = firstDay.getDay();

            // Create calendar grid
            const grid = document.getElementById('calendar-grid');
            grid.innerHTML = '';

            // Add empty cells for days before the first day of the month
            for (let i = 0; i < startingDayOfWeek; i++) {
                const cell = document.createElement('div');
                cell.className = 'p-3 h-24 border border-gray-100';
                grid.appendChild(cell);
            }

            // Add days of the month
            for (let day = 1; day <= daysInMonth; day++) {
                const cell = document.createElement('div');
                const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const tasksForDay = upcomingTasks.filter(task => task.dueDate === dateStr && !task.completed);

                cell.className = 'p-2 h-24 border border-gray-100 calendar-day cursor-pointer relative';

                // Check if it's today
                const today = new Date();
                if (year === today.getFullYear() && month === today.getMonth() && day === today.getDate()) {
                    cell.classList.add('today');
                }

                // Check if it has tasks
                if (tasksForDay.length > 0) {
                    cell.classList.add('has-tasks');
                }

                cell.innerHTML = `
                    <div class="text-sm font-medium">${day}</div>
                    ${tasksForDay.length > 0 ? `<div class="text-xs mt-1">${tasksForDay.length} task${tasksForDay.length > 1 ? 's' : ''}</div>` : ''}
                `;

                cell.addEventListener('click', () => selectDate(dateStr, tasksForDay));
                grid.appendChild(cell);
            }
        }

        function selectDate(dateStr, tasks) {
            selectedDate = dateStr;

            // Update selected styling
            document.querySelectorAll('.calendar-day').forEach(cell => {
                cell.classList.remove('selected');
            });
            event.target.closest('.calendar-day').classList.add('selected');

            // Show tasks for selected date
            const container = document.getElementById('selected-date-tasks');
            const title = document.getElementById('selected-date-title');
            const taskList = document.getElementById('selected-date-task-list');

            if (tasks.length > 0) {
                container.classList.remove('hidden');
                title.textContent = `Tasks for ${formatDate(dateStr)}`;
                taskList.innerHTML = tasks.map(task => `
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-md">
                        <div>
                            <h4 class="font-medium text-gray-900">${task.title}</h4>
                            ${task.time ? `<p class="text-sm text-gray-600">${formatTime(task.time)}</p>` : ''}
                        </div>
                        <span class="text-xs px-2 py-1 rounded-md ${getPriorityBadgeClass(task.priority)}">
                            ${task.priority}
                        </span>
                    </div>
                `).join('');
            } else {
                container.classList.add('hidden');
            }
        }

        function previousMonth() {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar();
        }

        function nextMonth() {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar();
        }

        // Task action functions
        function toggleTaskCompletion(id) {
            const task = upcomingTasks.find(t => t.id === id);
            if (task) {
                task.completed = !task.completed;
                renderTasks();
                updateStats();
                renderCalendar();
            }
        }

        function toggleTaskStar(id) {
            const task = upcomingTasks.find(t => t.id === id);
            if (task) {
                task.starred = !task.starred;
                renderTasks();
            }
        }

        function toggleTaskDropdown(id) {
            if (openDropdown === id) {
                closeTaskDropdown();
            } else {
                closeTaskDropdown();
                openDropdown = id;
                document.getElementById(`dropdown-${id}`).classList.remove('hidden');
            }
        }

        function closeTaskDropdown() {
            if (openDropdown) {
                document.getElementById(`dropdown-${openDropdown}`).classList.add('hidden');

                document.getElementById(`dropdown-${openDropdown}`).classList.add('hidden');
                openDropdown = null;
            }
        }

        function editTask(id) {
            // Implement edit functionality
            console.log('Edit task:', id);
            closeTaskDropdown();
        }

        function deleteTask(id) {
            if (confirm('Are you sure you want to delete this task?')) {
                upcomingTasks = upcomingTasks.filter(t => t.id !== id);
                renderTasks();
                updateStats();
                renderCalendar();
            }
            closeTaskDropdown();
        }

        // Stats functions
        function updateStats() {
            const today = new Date();
            const todayStr = today.toISOString().split('T')[0];

            const overdue = upcomingTasks.filter(task => !task.completed && task.dueDate < todayStr).length;
            const dueSoon = upcomingTasks.filter(task => {
                if (task.completed) return false;
                const daysDiff = Math.ceil((new Date(task.dueDate) - today) / (1000 * 60 * 60 * 24));
                return daysDiff >= 0 && daysDiff <= 7;
            }).length;

            const thisWeek = upcomingTasks.filter(task => {
                if (task.completed) return false;
                const taskDate = new Date(task.dueDate);
                const startOfWeek = new Date(today);
                startOfWeek.setDate(today.getDate() - today.getDay());
                const endOfWeek = new Date(startOfWeek);
                endOfWeek.setDate(startOfWeek.getDate() + 6);
                return taskDate >= startOfWeek && taskDate <= endOfWeek;
            }).length;

            const totalUpcoming = upcomingTasks.filter(task => !task.completed && task.dueDate >= todayStr).length;

            document.getElementById('overdue-count').textContent = overdue;
            document.getElementById('due-soon-count').textContent = dueSoon;
            document.getElementById('this-week-count').textContent = thisWeek;
            document.getElementById('total-upcoming-count').textContent = totalUpcoming;
        }

        // Utility functions
        function formatDate(dateStr) {
            const date = new Date(dateStr);
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(today.getDate() + 1);

            if (dateStr === today.toISOString().split('T')[0]) {
                return 'Today';
            } else if (dateStr === tomorrow.toISOString().split('T')[0]) {
                return 'Tomorrow';
            } else {
                return date.toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    year: date.getFullYear() !== today.getFullYear() ? 'numeric' : undefined
                });
            }
        }

        function formatTime(time) {
            if (!time) return '';
            const [hours, minutes] = time.split(':');
            const hour = parseInt(hours);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const displayHour = hour % 12 || 12;
            return `${displayHour}:${minutes} ${ampm}`;
        }

        function getPriorityBadgeClass(priority) {
            switch (priority) {
                case 'high':
                    return 'bg-red-100 text-red-800';
                case 'medium':
                    return 'bg-yellow-100 text-yellow-800';
                case 'low':
                    return 'bg-green-100 text-green-800';
                default:
                    return 'bg-gray-100 text-gray-800';
            }
        }
    </script>
</body>
</html>
