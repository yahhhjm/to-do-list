<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task.cm | Completed Tasks</title>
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
            background-color: #10b981;
            border-color: #10b981;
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
            box-shadow: 0 0 0 2px #10b981;
        }

        /* Task hover effects */
        .task-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        /* Completed task styling */
        .completed-task {
            background-color: #f0fdf4;
            border-left: 4px solid #10b981;
        }

        /* Archive styling */
        .archived-task {
            background-color: #f9fafb;
            border-left: 4px solid #6b7280;
            opacity: 0.7;
        }

        /* Modal animation */
        .modal-backdrop {
            backdrop-filter: blur(4px);
        }

        /* Progress bar animation */
        .progress-bar {
            transition: width 0.3s ease;
        }

        /* Selection styling */
        .task-selected {
            background-color: #fef3c7;
            border-color: #f59e0b;
        }

        /* Bulk actions bar */
        .bulk-actions {
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .bulk-actions.show {
            transform: translateY(0);
        }

        /* Chart container */
        .chart-container {
            position: relative;
            height: 200px;
        }

        /* Date range picker styling */
        .date-range-picker {
            display: none;
        }

        .date-range-picker.show {
            display: block;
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
                            <input type="date" id="sidebarTaskDate" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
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
                    <input id="sidebarSearchInput" type="text" class="transition-all duration-300 ease-in-out border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hidden w-full" placeholder="Search completed tasks..." oninput="handleSidebarSearch()">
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
                            <span class="text-xs text-gray-500" id="sidebar-all-tasks-count">15</span>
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
                            <span class="text-xs text-gray-500" id="sidebar-today-count">3</span>
                        </div>
                    </li>

                    <!-- Upcoming -->
                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
                        <div class="flex items-center gap-2 py-1.5">
                            <a href="upcoming">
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
                            </a>
                            <a href="upcoming" class="text-gray-700">Upcoming</a>
                        </div>
                    </li>

                    <!-- Filters & Labels -->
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

                    <!-- Completed (Active) -->
                    <li class="px-3 py-1 bg-orange-600 rounded">
                        <div class="flex items-center justify-between py-1.5">
                            <div class="flex items-center gap-2">
                                <div class="w-5 h-5 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                        <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                </div>
                                <span class="text-white">Completed</span>
                            </div>
                            <span class="text-xs text-white" id="sidebar-completed-count">8</span>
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

        <!-- Main Content Area -->
        <div class="ml-64 flex-1 min-h-screen bg-gray-50 p-6">
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
                                <i data-lucide="check-circle" class="text-green-600 w-8 h-8"></i>
                                Completed Tasks
                            </h1>
                            <p class="text-gray-600 mt-1">Review and manage your completed tasks</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <!-- View Toggle -->
                            <div class="flex bg-gray-100 rounded-lg p-1">
                                <button id="list-view-btn" onclick="setView('list')" class="px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm">
                                    <i data-lucide="list" class="w-4 h-4 mr-1 inline"></i>
                                    List
                                </button>
                                <button id="analytics-view-btn" onclick="setView('analytics')" class="px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900">
                                    <i data-lucide="bar-chart-3" class="w-4 h-4 mr-1 inline"></i>
                                    Analytics
                                </button>
                            </div>

                            <!-- Filter Dropdown -->
                            <div class="relative">
                                <button id="filter-button" class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                                    <i data-lucide="filter" class="w-4 h-4"></i>
                                    <span id="filter-label">All Completed</span>
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </button>

                                <div id="filter-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                                    <div class="py-1">
                                        <button onclick="setFilter('all')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">All Completed</button>
                                        <button onclick="setFilter('today')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Completed Today</button>
                                        <button onclick="setFilter('this-week')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">This Week</button>
                                        <button onclick="setFilter('this-month')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">This Month</button>
                                        <button onclick="setFilter('high-priority')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">High Priority</button>
                                        <button onclick="setFilter('archived')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Archived</button>
                                        <div class="border-t border-gray-100 my-1"></div>
                                        <button onclick="toggleDateRangePicker()" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 flex items-center gap-2">
                                            <i data-lucide="calendar-range" class="w-4 h-4"></i>
                                            Custom Date Range
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Bulk Actions -->
                            <div class="relative">
                                <button id="bulk-actions-btn" class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors disabled:opacity-50" disabled>
                                    <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                                    Actions
                                    <span id="selected-count" class="text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded-full hidden">0</span>
                                </button>

                                <div id="bulk-actions-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                                    <div class="py-1">
                                        <button onclick="bulkRestore()" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 flex items-center gap-2">
                                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                                            Restore Selected
                                        </button>
                                        <button onclick="bulkArchive()" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 flex items-center gap-2">
                                            <i data-lucide="archive" class="w-4 h-4"></i>
                                            Archive Selected
                                        </button>
                                        <button onclick="bulkDelete()" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100 flex items-center gap-2">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            Delete Selected
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Export Button -->
                            <button onclick="exportTasks()" class="flex items-center gap-2 px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors">
                                <i data-lucide="download" class="w-4 h-4"></i>
                                Export
                            </button>
                        </div>
                    </div>

                    <!-- Date Range Picker -->
                    <div id="date-range-picker" class="date-range-picker bg-white rounded-lg border border-gray-200 shadow-sm p-4 mb-4">
                        <div class="flex items-center gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                                <input type="date" id="from-date" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                                <input type="date" id="to-date" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>
                            <div class="flex items-end gap-2">
                                <button onclick="applyDateRange()" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700">Apply</button>
                                <button onclick="clearDateRange()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50">Clear</button>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Total Completed</p>
                                    <p class="text-2xl font-bold text-green-600" id="total-completed-count">0</p>
                                </div>
                                <i data-lucide="check-circle" class="w-8 h-8 text-green-500"></i>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">This Week</p>
                                    <p class="text-2xl font-bold text-blue-600" id="week-completed-count">0</p>
                                </div>
                                <i data-lucide="calendar-days" class="w-8 h-8 text-blue-500"></i>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Completion Rate</p>
                                    <p class="text-2xl font-bold text-purple-600" id="completion-rate">0%</p>
                                </div>
                                <i data-lucide="trending-up" class="w-8 h-8 text-purple-500"></i>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Archived</p>
                                    <p class="text-2xl font-bold text-gray-600" id="archived-count">0</p>
                                </div>
                                <i data-lucide="archive" class="w-8 h-8 text-gray-500"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- List View -->
                <div id="list-view">
                    <!-- Search and Sort -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                                    <input
                                        type="text"
                                        id="search-input"
                                        placeholder="Search completed tasks..."
                                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 w-64"
                                        oninput="searchTasks()"
                                    />
                                </div>
                                <select id="sort-select" onchange="sortTasks()" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">
                                    <option value="completion-date-desc">Completion Date (Newest)</option>
                                    <option value="completion-date-asc">Completion Date (Oldest)</option>
                                    <option value="title-asc">Title (A-Z)</option>
                                    <option value="title-desc">Title (Z-A)</option>
                                    <option value="priority-desc">Priority (High to Low)</option>
                                    <option value="priority-asc">Priority (Low to High)</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-2">
                                <label class="flex items-center gap-2 text-sm text-gray-600">
                                    <input type="checkbox" id="select-all" onchange="toggleSelectAll()" class="custom-checkbox">
                                    Select All
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Tasks List -->
                    <div id="tasks-container" class="space-y-3">
                        <!-- Tasks will be dynamically inserted here -->
                    </div>

                    <!-- Empty State -->
                    <div id="empty-state" class="hidden bg-white rounded-lg border border-gray-200 shadow-sm">
                        <div class="p-8 text-center">
                            <i data-lucide="check-circle" class="mx-auto text-gray-400 mb-4 w-12 h-12"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2" id="empty-title">No completed tasks</h3>
                            <p class="text-gray-600" id="empty-description">Complete some tasks to see them here!</p>
                        </div>
                    </div>
                </div>

                <!-- Analytics View -->
                <div id="analytics-view" class="hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Completion Trends -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <i data-lucide="trending-up" class="w-5 h-5 text-orange-600"></i>
                                Completion Trends
                            </h2>
                            <div class="chart-container">
                                <canvas id="completion-chart"></canvas>
                            </div>
                        </div>

                        <!-- Priority Distribution -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <i data-lucide="pie-chart" class="w-5 h-5 text-orange-600"></i>
                                Priority Distribution
                            </h2>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                        <span class="text-sm text-gray-700">High Priority</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900" id="high-priority-count">0</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                        <span class="text-sm text-gray-700">Medium Priority</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900" id="medium-priority-count">0</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                        <span class="text-sm text-gray-700">Low Priority</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900" id="low-priority-count">0</span>
                                </div>
                            </div>
                        </div>

                        <!-- Project Breakdown -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <i data-lucide="folder" class="w-5 h-5 text-orange-600"></i>
                                Project Breakdown
                            </h2>
                            <div id="project-breakdown" class="space-y-3">
                                <!-- Project stats will be populated dynamically -->
                            </div>
                        </div>

                        <!-- Recent Achievements -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <i data-lucide="trophy" class="w-5 h-5 text-orange-600"></i>
                                Recent Achievements
                            </h2>
                            <div id="achievements" class="space-y-3">
                                <!-- Achievements will be populated dynamically -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sample completed tasks data
        let completedTasks = [
            {
                id: 1,
                title: "Complete project proposal",
                description: "Finished the client project proposal with all requirements",
                completed: true,
                completedDate: "2024-01-09",
                priority: "high",
                dueDate: "2024-01-10",
                labels: ["Work", "Urgent"],
                project: "Work",
                starred: true,
                archived: false,
                selected: false
            },
            {
                id: 2,
                title: "Morning workout",
                description: "Completed 30-minute cardio session",
                completed: true,
                completedDate: "2024-01-09",
                priority: "medium",
                dueDate: "2024-01-09",
                labels: ["Personal", "Health"],
                project: "Personal",
                starred: false,
                archived: false,
                selected: false
            },
            {
                id: 3,
                title: "Team meeting preparation",
                description: "Prepared agenda and materials for weekly team meeting",
                completed: true,
                completedDate: "2024-01-08",
                priority: "medium",
                dueDate: "2024-01-08",
                labels: ["Work"],
                project: "Work",
                starred: false,
                archived: false,
                selected: false
            },
            {
                id: 4,
                title: "Read React documentation",
                description: "Studied new React 18 features and hooks",
                completed: true,
                completedDate: "2024-01-07",
                priority: "low",
                dueDate: "2024-01-12",
                labels: ["Learning", "Work"],
                project: "Learning",
                starred: true,
                archived: false,
                selected: false
            },
            {
                id: 5,
                title: "Grocery shopping",
                description: "Bought weekly groceries and household items",
                completed: true,
                completedDate: "2024-01-06",
                priority: "low",
                dueDate: "2024-01-06",
                labels: ["Personal"],
                project: "Personal",
                starred: false,
                archived: true,
                selected: false
            },
            {
                id: 6,
                title: "Code review",
                description: "Reviewed pull requests from team members",
                completed: true,
                completedDate: "2024-01-05",
                priority: "high",
                dueDate: "2024-01-05",
                labels: ["Work", "Development"],
                project: "Work",
                starred: false,
                archived: false,
                selected: false
            },
            {
                id: 7,
                title: "Update portfolio website",
                description: "Added new projects and updated design",
                completed: true,
                completedDate: "2024-01-04",
                priority: "medium",
                dueDate: "2024-01-10",
                labels: ["Personal", "Development"],
                project: "Personal",
                starred: true,
                archived: false,
                selected: false
            },
            {
                id: 8,
                title: "Client call",
                description: "Discussed project requirements and timeline",
                completed: true,
                completedDate: "2024-01-03",
                priority: "high",
                dueDate: "2024-01-03",
                labels: ["Work", "Client"],
                project: "Work",
                starred: false,
                archived: false,
                selected: false
            }
        ];

        let currentView = 'list';
        let currentFilter = 'all';
        let currentSort = 'completion-date-desc';
        let searchQuery = '';
        let selectedTasks = [];
        let openDropdown = null;

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
            setupEventListeners();
            renderTasks();
            updateStats();
            renderAnalytics();
        });

        function setupEventListeners() {
            // View toggle
            document.getElementById('list-view-btn').addEventListener('click', () => setView('list'));
            document.getElementById('analytics-view-btn').addEventListener('click', () => setView('analytics'));

            // Filter dropdown
            document.getElementById('filter-button').addEventListener('click', toggleFilterDropdown);

            // Bulk actions dropdown
            document.getElementById('bulk-actions-btn').addEventListener('click', toggleBulkActionsDropdown);

            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('#filter-button') && !e.target.closest('#filter-dropdown')) {
                    closeFilterDropdown();
                }

                if (!e.target.closest('#bulk-actions-btn') && !e.target.closest('#bulk-actions-dropdown')) {
                    closeBulkActionsDropdown();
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

            if (!title) return;

            // This would normally add to active tasks, not completed tasks
            console.log('New task created:', { title, description, dueDate });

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
                searchQuery = '';
                renderTasks();
            }
        }

        function handleSidebarSearch() {
            searchQuery = document.getElementById('sidebarSearchInput').value.toLowerCase();
            renderTasks();
        }

        // View functions
        function setView(view) {
            currentView = view;

            const listBtn = document.getElementById('list-view-btn');
            const analyticsBtn = document.getElementById('analytics-view-btn');

            if (view === 'list') {
                listBtn.className = 'px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm';
                analyticsBtn.className = 'px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900';
                document.getElementById('list-view').classList.remove('hidden');
                document.getElementById('analytics-view').classList.add('hidden');
            } else {
                analyticsBtn.className = 'px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm';
                listBtn.className = 'px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900';
                document.getElementById('analytics-view').classList.remove('hidden');
                document.getElementById('list-view').classList.add('hidden');
                renderAnalytics();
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
                'all': 'All Completed',
                'today': 'Completed Today',
                'this-week': 'This Week',
                'this-month': 'This Month',
                'high-priority': 'High Priority',
                'archived': 'Archived'
            };
            document.getElementById('filter-label').textContent = labels[filter];
            closeFilterDropdown();
            renderTasks();
        }

        function toggleDateRangePicker() {
            const picker = document.getElementById('date-range-picker');
            picker.classList.toggle('show');
            closeFilterDropdown();
        }

        function applyDateRange() {
            const fromDate = document.getElementById('from-date').value;
            const toDate = document.getElementById('to-date').value;

            if (fromDate && toDate) {
                currentFilter = 'date-range';
                document.getElementById('filter-label').textContent = `${fromDate} to ${toDate}`;
                renderTasks();
            }

            document.getElementById('date-range-picker').classList.remove('show');
        }

        function clearDateRange() {
            document.getElementById('from-date').value = '';
            document.getElementById('to-date').value = '';
            document.getElementById('date-range-picker').classList.remove('show');
        }

        // Bulk actions functions
        function toggleBulkActionsDropdown() {
            const dropdown = document.getElementById('bulk-actions-dropdown');
            dropdown.classList.toggle('hidden');
        }

        function closeBulkActionsDropdown() {
            document.getElementById('bulk-actions-dropdown').classList.add('hidden');
        }

        function toggleSelectAll() {
            const selectAll = document.getElementById('select-all').checked;
            const filteredTasks = getFilteredTasks();

            filteredTasks.forEach(task => {
                task.selected = selectAll;
            });

            updateSelectedTasks();
            renderTasks();
        }

        function toggleTaskSelection(id) {
            const task = completedTasks.find(t => t.id === id);
            if (task) {
                task.selected = !task.selected;
                updateSelectedTasks();
                updateSelectAllState();
            }
        }

        function updateSelectedTasks() {
            selectedTasks = completedTasks.filter(t => t.selected);
            const count = selectedTasks.length;

            const bulkBtn = document.getElementById('bulk-actions-btn');
            const countBadge = document.getElementById('selected-count');

            if (count > 0) {
                bulkBtn.disabled = false;
                countBadge.textContent = count;
                countBadge.classList.remove('hidden');
            } else {
                bulkBtn.disabled = true;
                countBadge.classList.add('hidden');
            }
        }

        function updateSelectAllState() {
            const filteredTasks = getFilteredTasks();
            const selectedCount = filteredTasks.filter(t => t.selected).length;
            const selectAllCheckbox = document.getElementById('select-all');

            if (selectedCount === 0) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            } else if (selectedCount === filteredTasks.length) {
                selectAllCheckbox.checked = true;
                selectAllCheckbox.indeterminate = false;
            } else {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = true;
            }
        }

        function bulkRestore() {
            if (confirm(`Are you sure you want to restore ${selectedTasks.length} task(s)?`)) {
                selectedTasks.forEach(task => {
                    task.completed = false;
                    task.selected = false;
                });

                // In a real app, these would be moved back to active tasks
                completedTasks = completedTasks.filter(t => !selectedTasks.includes(t));

                selectedTasks = [];
                updateSelectedTasks();
                renderTasks();
                updateStats();
            }
            closeBulkActionsDropdown();
        }

        function bulkArchive() {
            if (confirm(`Are you sure you want to archive ${selectedTasks.length} task(s)?`)) {
                selectedTasks.forEach(task => {
                    task.archived = true;
                    task.selected = false;
                });

                selectedTasks = [];
                updateSelectedTasks();
                renderTasks();
                updateStats();
            }
            closeBulkActionsDropdown();
        }

        function bulkDelete() {
            if (confirm(`Are you sure you want to permanently delete ${selectedTasks.length} task(s)? This action cannot be undone.`)) {
                completedTasks = completedTasks.filter(t => !selectedTasks.includes(t));

                selectedTasks = [];
                updateSelectedTasks();
                renderTasks();
                updateStats();
            }
            closeBulkActionsDropdown();
        }

        // Search and sort functions
        function searchTasks() {
            searchQuery = document.getElementById('search-input').value.toLowerCase();
            renderTasks();
        }

        function sortTasks() {
            currentSort = document.getElementById('sort-select').value;
            renderTasks();
        }

        // Task functions
        function getFilteredTasks() {
            let filtered = completedTasks.filter(task => {
                // Search filter
                if (searchQuery) {
                    const searchMatch = task.title.toLowerCase().includes(searchQuery) ||
                                      task.description.toLowerCase().includes(searchQuery) ||
                                      task.labels.some(label => label.toLowerCase().includes(searchQuery));
                    if (!searchMatch) return false;
                }

                // Main filter
                switch (currentFilter) {
                    case 'today':
                        return task.completedDate === new Date().toISOString().split('T')[0];
                    case 'this-week':
                        const today = new Date();
                        const startOfWeek = new Date(today);
                        startOfWeek.setDate(today.getDate() - today.getDay());
                        const endOfWeek = new Date(startOfWeek);
                        endOfWeek.setDate(startOfWeek.getDate() + 6);
                        const taskDate = new Date(task.completedDate);
                        return taskDate >= startOfWeek && taskDate <= endOfWeek;
                    case 'this-month':
                        const taskMonth = new Date(task.completedDate);
                        const currentMonth = new Date();
                        return taskMonth.getMonth() === currentMonth.getMonth() &&
                               taskMonth.getFullYear() === currentMonth.getFullYear();
                    case 'high-priority':
                        return task.priority === 'high';
                    case 'archived':
                        return task.archived;
                    case 'date-range':
                        const fromDate = document.getElementById('from-date').value;
                        const toDate = document.getElementById('to-date').value;
                        if (fromDate && toDate) {
                            return task.completedDate >= fromDate && task.completedDate <= toDate;
                        }
                        return true;
                    default:
                        return true;
                }
            });

            // Sort
            filtered.sort((a, b) => {
                switch (currentSort) {
                    case 'completion-date-desc':
                        return new Date(b.completedDate) - new Date(a.completedDate);
                    case 'completion-date-asc':
                        return new Date(a.completedDate) - new Date(b.completedDate);
                    case 'title-asc':
                        return a.title.localeCompare(b.title);
                    case 'title-desc':
                        return b.title.localeCompare(a.title);
                    case 'priority-desc':
                        const priorityOrder = { 'high': 3, 'medium': 2, 'low': 1 };
                        return priorityOrder[b.priority] - priorityOrder[a.priority];
                    case 'priority-asc':
                        const priorityOrderAsc = { 'high': 3, 'medium': 2, 'low': 1 };
                        return priorityOrderAsc[a.priority] - priorityOrderAsc[b.priority];
                    default:
                        return 0;
                }
            });

            return filtered;
        }

        function renderTasks() {
            const container = document.getElementById('tasks-container');
            const emptyState = document.getElementById('empty-state');

            const filteredTasks = getFilteredTasks();

            if (filteredTasks.length === 0) {
                container.innerHTML = '';
                emptyState.classList.remove('hidden');

                // Update empty state text based on filter
                const titles = {
                    'today': 'No tasks completed today',
                    'this-week': 'No tasks completed this week',
                    'this-month': 'No tasks completed this month',
                    'high-priority': 'No high priority tasks completed',
                    'archived': 'No archived tasks',
                    'all': 'No completed tasks'
                };

                document.getElementById('empty-title').textContent = titles[currentFilter] || 'No tasks found';
                document.getElementById('empty-description').textContent = searchQuery ?
                    'Try adjusting your search terms.' : 'Complete some tasks to see them here!';
            } else {
                emptyState.classList.add('hidden');
                container.innerHTML = filteredTasks.map(task => createTaskHTML(task)).join('');
                lucide.createIcons();
            }

            updateSelectAllState();
        }

        function createTaskHTML(task) {
            const priorityColors = {
                'high': 'bg-red-100 text-red-800 border-red-200',
                'medium': 'bg-yellow-100 text-yellow-800 border-yellow-200',
                'low': 'bg-green-100 text-green-800 border-green-200'
            };

            const cardClass = task.archived ? 'archived-task' : 'completed-task';
            const selectionClass = task.selected ? 'task-selected' : '';

            return `
                <div class="task-card bg-white rounded-lg border border-gray-200 shadow-sm transition-all duration-200 ${cardClass} ${selectionClass}">
                    <div class="p-4">
                        <div class="flex items-start gap-4">
                            <div class="mt-1">
                                <input
                                    type="checkbox"
                                    ${task.selected ? 'checked' : ''}
                                    onchange="toggleTaskSelection(${task.id})"
                                    class="custom-checkbox"
                                />
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h3 class="font-medium text-gray-900 line-through">
                                            ${task.title}
                                            ${task.starred ? '<i data-lucide="star" class="w-4 h-4 text-yellow-500 fill-current inline ml-1"></i>' : ''}
                                        </h3>
                                        ${task.description ?
                                            `<p class="text-sm mt-1 text-gray-600 line-through">
                                                ${task.description}
                                            </p>` : ''
                                        }

                                        <div class="flex items-center gap-3 mt-3">
                                            <div class="flex items-center gap-1 text-sm text-gray-500">
                                                <i data-lucide="check-circle" class="w-3 h-3 text-green-500"></i>
                                                Completed ${formatDate(task.completedDate)}
                                            </div>

                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium border ${priorityColors[task.priority]}">
                                                <i data-lucide="flag" class="w-3 h-3 mr-1"></i>
                                                ${task.priority}
                                            </span>

                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                                ${task.project}
                                            </span>

                                            ${task.labels.map(label =>
                                                `<span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                                    ${label}
                                                </span>`
                                            ).join('')}

                                            ${task.archived ?
                                                '<span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">Archived</span>' : ''
                                            }
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 ml-4">
                                        <div class="relative task-actions">
                                            <button
                                                onclick="toggleTaskDropdown(${task.id})"
                                                class="p-1 rounded hover:bg-gray-100 text-gray-400 transition-colors"
                                            >
                                                <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                                            </button>

                                            <div id="dropdown-${task.id}" class="hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                                                <div class="py-1">
                                                    <button onclick="restoreTask(${task.id})" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 flex items-center gap-2 transition-colors">
                                                        <i data-lucide="rotate-ccw" class="w-3 h-3"></i>
                                                        Restore
                                                    </button>
                                                    ${!task.archived ?
                                                        `<button onclick="archiveTask(${task.id})" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 flex items-center gap-2 transition-colors">
                                                            <i data-lucide="archive" class="w-3 h-3"></i>
                                                            Archive
                                                        </button>` :
                                                        `<button onclick="unarchiveTask(${task.id})" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 flex items-center gap-2 transition-colors">
                                                            <i data-lucide="archive-restore" class="w-3 h-3"></i>
                                                            Unarchive
                                                        </button>`
                                                    }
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

        // Task action functions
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
                openDropdown = null;
            }
        }

        function restoreTask(id) {
            if (confirm('Are you sure you want to restore this task?')) {
                const task = completedTasks.find(t => t.id === id);
                if (task) {
                    task.completed = false;
                    // In a real app, this would be moved back to active tasks
                    completedTasks = completedTasks.filter(t => t.id !== id);
                    renderTasks();
                    updateStats();
                }
            }
            closeTaskDropdown();
        }

        function archiveTask(id) {
            const task = completedTasks.find(t => t.id === id);
            if (task) {
                task.archived = true;
                renderTasks();
                updateStats();
            }
            closeTaskDropdown();
        }

        function unarchiveTask(id) {
            const task = completedTasks.find(t => t.id === id);
            if (task) {
                task.archived = false;
                renderTasks();
                updateStats();
            }
            closeTaskDropdown();
        }

        function deleteTask(id) {
            if (confirm('Are you sure you want to permanently delete this task? This action cannot be undone.')) {
                completedTasks = completedTasks.filter(t => t.id !== id);
                renderTasks();
                updateStats();
            }
            closeTaskDropdown();
        }

        // Stats functions
        function updateStats() {
            const totalCompleted = completedTasks.length;
            const archivedCount = completedTasks.filter(t => t.archived).length;

            // This week completed
            const today = new Date();
            const startOfWeek = new Date(today);
            startOfWeek.setDate(today.getDate() - today.getDay());
            const endOfWeek = new Date(startOfWeek);
            endOfWeek.setDate(startOfWeek.getDate() + 6);

            const weekCompleted = completedTasks.filter(task => {
                const taskDate = new Date(task.completedDate);
                return taskDate >= startOfWeek && taskDate <= endOfWeek;
            }).length;

            // Completion rate (mock calculation)
            const totalTasks = 23; // This would come from your total task count
            const completionRate = totalTasks > 0 ? Math.round((totalCompleted / totalTasks) * 100) : 0;

            document.getElementById('total-completed-count').textContent = totalCompleted;
            document.getElementById('week-completed-count').textContent = weekCompleted;
            document.getElementById('completion-rate').textContent = `${completionRate}%`;
            document.getElementById('archived-count').textContent = archivedCount;
        }

        // Analytics functions
        function renderAnalytics() {
            renderPriorityDistribution();
            renderProjectBreakdown();
            renderAchievements();
        }

        function renderPriorityDistribution() {
            const highCount = completedTasks.filter(t => t.priority === 'high').length;
            const mediumCount = completedTasks.filter(t => t.priority === 'medium').length;
            const lowCount = completedTasks.filter(t => t.priority === 'low').length;

            document.getElementById('high-priority-count').textContent = highCount;
            document.getElementById('medium-priority-count').textContent = mediumCount;
            document.getElementById('low-priority-count').textContent = lowCount;
        }

        function renderProjectBreakdown() {
            const projects = {};
            completedTasks.forEach(task => {
                projects[task.project] = (projects[task.project] || 0) + 1;
            });

            const container = document.getElementById('project-breakdown');
            container.innerHTML = Object.entries(projects).map(([project, count]) => `
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                        <span class="text-sm text-gray-700">${project}</span>
                    </div>
                    <span class="text-sm font-medium text-gray-900">${count} tasks</span>
                </div>
            `).join('');
        }

        function renderAchievements() {
            const achievements = [
                { icon: 'trophy', title: 'Task Master', description: 'Completed 5+ tasks this week', earned: true },
                { icon: 'target', title: 'High Achiever', description: 'Completed 3 high priority tasks', earned: true },
                { icon: 'calendar-check', title: 'Consistent', description: 'Completed tasks 5 days in a row', earned: false },
                { icon: 'zap', title: 'Speed Demon', description: 'Completed 10 tasks in one day', earned: false }
            ];

            const container = document.getElementById('achievements');
            container.innerHTML = achievements.map(achievement => `
                <div class="flex items-center gap-3 p-3 rounded-md ${achievement.earned ? 'bg-green-50 border border-green-200' : 'bg-gray-50 border border-gray-200'}">
                    <i data-lucide="${achievement.icon}" class="w-5 h-5 ${achievement.earned ? 'text-green-600' : 'text-gray-400'}"></i>
                    <div class="flex-1">
                        <h4 class="font-medium ${achievement.earned ? 'text-green-900' : 'text-gray-700'}">${achievement.title}</h4>
                        <p class="text-xs ${achievement.earned ? 'text-green-600' : 'text-gray-500'}">${achievement.description}</p>
                    </div>
                    ${achievement.earned ? '<i data-lucide="check" class="w-4 h-4 text-green-600"></i>' : ''}
                </div>
            `).join('');

            lucide.createIcons();
        }

        // Export function
        function exportTasks() {
            const filteredTasks = getFilteredTasks();
            const csvContent = "data:text/csv;charset=utf-8," +
                "Title,Description,Priority,Completed Date,Due Date,Project,Labels,Archived\n" +
                filteredTasks.map(task =>
                    `"${task.title}","${task.description}","${task.priority}","${task.completedDate}","${task.dueDate}","${task.project}","${task.labels.join(', ')}","${task.archived}"`
                ).join("\n");

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `completed_tasks_${new Date().toISOString().split('T')[0]}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Utility functions
        function formatDate(dateStr) {
            const date = new Date(dateStr);
            const today = new Date();
            const yesterday = new Date(today);
            yesterday.setDate(today.getDate() - 1);

            if (dateStr === today.toISOString().split('T')[0]) {
                return 'today';
            } else if (dateStr === yesterday.toISOString().split('T')[0]) {
                return 'yesterday';
            } else {
                return date.toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    year: date.getFullYear() !== today.getFullYear() ? 'numeric' : undefined
                });
            }
        }
    </script>
</body>
</html>
