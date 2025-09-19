<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task.cm | Task Today</title>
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

        /* Dropdown animation */
        .dropdown-enter {
            opacity: 0;
            transform: translateY(-10px);
        }

        .dropdown-enter-active {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        /* Modal animation */
        .modal-backdrop {
            backdrop-filter: blur(4px);
        }

        /* Progress bar animation */
        .progress-bar {
            transition: width 0.3s ease;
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

        /* Hide scrollbar but keep functionality */
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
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

            <!-- Add task button -->
            <div class="px-3 py-2">
                <!-- Button to toggle the form -->
                <button id="sidebarAddTaskButton" class="flex items-center gap-2 text-red-500 font-medium py-1.5 w-full" onclick="toggleSidebarForm()">
                    <div id="sidebarIconCircle" class="w-5 h-5 rounded-full bg-red-500 flex items-center justify-center text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="M12 5v14"/>
                        </svg>
                    </div>
                    Add Task
                </button>

                <!-- Hidden form for task details -->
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
                            <label class="block text-sm font-medium text-gray-700">Time</label>
                            <input type="time" id="sidebarTaskTime" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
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

                    <!-- Search input -->
                    <input id="sidebarSearchInput" type="text" class="transition-all duration-300 ease-in-out border border-gray-300 rounded-md px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hidden w-full" placeholder="Search tasks..." oninput="handleSidebarSearch()">

                    <!-- Search label/button -->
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
                            <span class="text-xs text-gray-500" id="sidebar-all-tasks-count">3</span>
                        </div>
                    </li>

                    <!-- Today (Active) -->
                    <li class="px-3 py-1 bg-orange-600 rounded">
                        <div class="flex items-center justify-between py-1.5">
                            <div class="flex items-center gap-2">
                                <div class="w-5 h-5 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                        <line x1="16" x2="16" y1="2" y2="6" />
                                        <line x1="8" x2="8" y1="2" y2="6" />
                                        <line x1="3" x2="21" y1="10" y2="10" />
                                    </svg>
                                </div>
                                <span class="text-white">Today</span>
                            </div>
                            <span class="text-xs text-white" id="sidebar-today-count">1</span>
                        </div>
                    </li>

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
                            <a href="upcoming">Upcoming</a>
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
            <div class="max-w-4xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
                                <i data-lucide="calendar" class="text-orange-600 w-8 h-8"></i>
                                Today
                            </h1>
                            <p class="text-gray-600 mt-1" id="current-date"></p>
                        </div>

                        <div class="flex items-center gap-3">
                            <!-- Filter Dropdown -->
                            <div class="relative">
                                <button
                                    id="filter-button"
                                    class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                                >
                                    <i data-lucide="filter" class="w-4 h-4"></i>
                                    <span id="filter-label">All Tasks</span>
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </button>

                                <div id="filter-dropdown" class="hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                                    <div class="py-1">
                                        <button onclick="setFilter('all')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">All Tasks</button>
                                        <button onclick="setFilter('pending')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">Pending</button>
                                        <button onclick="setFilter('completed')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">Completed</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Add Task Button -->
                            <button
                                id="add-task-button"
                                class="flex items-center gap-2 px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors"
                            >
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                Add Task
                            </button>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">Progress</span>
                            <span class="text-sm text-gray-600" id="progress-text">0 of 0 completed</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div id="progress-bar" class="bg-orange-600 h-2 rounded-full progress-bar" style="width: 0%"></div>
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
                        <i data-lucide="calendar" class="mx-auto text-gray-400 mb-4 w-12 h-12"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2" id="empty-title">No tasks for today</h3>
                        <p class="text-gray-600" id="empty-description">Add a task to get started!</p>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div id="stats-container" class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                        <div class="p-4 text-center">
                            <div class="text-2xl font-bold text-orange-600" id="total-count">0</div>
                            <div class="text-sm text-gray-600">Total Tasks</div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                        <div class="p-4 text-center">
                            <div class="text-2xl font-bold text-green-600" id="completed-count">0</div>
                            <div class="text-sm text-gray-600">Completed</div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                        <div class="p-4 text-center">
                            <div class="text-2xl font-bold text-blue-600" id="remaining-count">0</div>
                            <div class="text-sm text-gray-600">Remaining</div>
                        </div>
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
                    <input
                        type="text"
                        id="task-title"
                        placeholder="Enter task title"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                        required
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea
                        id="task-description"
                        placeholder="Enter task description"
                        rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                    ></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                        <select
                            id="task-priority"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                        >
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Time</label>
                        <input
                            type="time"
                            id="task-time"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                        />
                    </div>
                </div>

                <div class="flex gap-2 pt-4">
                    <button
                        type="button"
                        id="cancel-task"
                        class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="flex-1 px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors"
                    >
                        Add Task
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Sample tasks data
        let tasks = [
            {
                id: 1,
                title: "Review project proposal",
                description: "Go through the client's requirements and prepare feedback",
                completed: false,
                priority: "high",
                time: "09:00",
                project: "Home",
                starred: true,
            },
            {
                id: 2,
                title: "Team standup meeting",
                description: "Daily sync with the development team",
                completed: true,
                priority: "medium",
                time: "10:30",
                project: "Work",
                starred: false,
            },
            {
                id: 3,
                title: "Update documentation",
                description: "Add new API endpoints to the documentation",
                completed: false,
                priority: "low",
                time: "14:00",
                project: "Home",
                starred: false,
            },
            {
                id: 4,
                title: "Grocery shopping",
                description: "Buy ingredients for dinner",
                completed: false,
                priority: "medium",
                time: "18:00",
                project: "Personal",
                starred: false,
            },
        ];

        let currentFilter = 'all';
        let openDropdown = null;

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Lucide icons
            lucide.createIcons();

            // Set current date
            const today = new Date().toLocaleDateString("en-US", {
                weekday: "long",
                year: "numeric",
                month: "long",
                day: "numeric",
            });
            document.getElementById('current-date').textContent = today;

            // Event listeners
            setupEventListeners();

            // Initial render
            renderTasks();
            updateStats();
            updateSidebarCounts();
        });

        function setupEventListeners() {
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
            const time = document.getElementById('sidebarTaskTime').value;

            if (!title) return;

            const newTask = {
                id: Date.now(),
                title,
                description,
                completed: false,
                priority: "medium",
                time,
                project: "Home",
                starred: false,
            };

            tasks.push(newTask);
            renderTasks();
            updateStats();
            updateSidebarCounts();

            // Reset form
            document.getElementById('sidebarTaskTitle').value = '';
            document.getElementById('sidebarTaskDescription').value = '';
            document.getElementById('sidebarTaskTime').value = '';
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

        // Main content functions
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
                'pending': 'Pending',
                'completed': 'Completed'
            };
            document.getElementById('filter-label').textContent = labels[filter];
            closeFilterDropdown();
            renderTasks();
        }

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
            const priority = document.getElementById('task-priority').value;
            const time = document.getElementById('task-time').value;

            if (!title) return;

            const newTask = {
                id: Date.now(),
                title,
                description,
                completed: false,
                priority,
                time,
                project: "Home",
                starred: false,
            };

            tasks.push(newTask);
            renderTasks();
            updateStats();
            updateSidebarCounts();
            closeAddTaskModal();
        }

        function renderTasks() {
            const container = document.getElementById('tasks-container');
            const emptyState = document.getElementById('empty-state');

            // Filter tasks
            const filteredTasks = tasks.filter(task => {
                if (currentFilter === 'completed') return task.completed;
                if (currentFilter === 'pending') return !task.completed;
                return true;
            });

            if (filteredTasks.length === 0) {
                container.innerHTML = '';
                emptyState.classList.remove('hidden');

                // Update empty state text
                const titles = {
                    'completed': 'No completed tasks',
                    'pending': 'No pending tasks',
                    'all': 'No tasks for today'
                };
                const descriptions = {
                    'completed': 'Complete some tasks to see them here.',
                    'pending': 'All tasks are completed!',
                    'all': 'Add a task to get started!'
                };

                document.getElementById('empty-title').textContent = titles[currentFilter];
                document.getElementById('empty-description').textContent = descriptions[currentFilter];
            } else {
                emptyState.classList.add('hidden');
                container.innerHTML = filteredTasks.map(task => createTaskHTML(task)).join('');

                // Re-initialize Lucide icons for new content
                lucide.createIcons();
            }
        }

        function createTaskHTML(task) {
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

            return `
                <div class="task-card bg-white rounded-lg border border-gray-200 shadow-sm transition-all duration-200 ${task.completed ? 'bg-gray-50' : ''}">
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

        function toggleTaskCompletion(id) {
            const task = tasks.find(t => t.id === id);
            if (task) {
                task.completed = !task.completed;
                renderTasks();
                updateStats();
                updateSidebarCounts();
            }
        }

        function toggleTaskStar(id) {
            const task = tasks.find(t => t.id === id);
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
                tasks = tasks.filter(t => t.id !== id);
                renderTasks();
                updateStats();
                updateSidebarCounts();
            }
            closeTaskDropdown();
        }

        function updateStats() {
            const totalCount = tasks.length;
            const completedCount = tasks.filter(t => t.completed).length;
            const remainingCount = totalCount - completedCount;

            document.getElementById('total-count').textContent = totalCount;
            document.getElementById('completed-count').textContent = completedCount;
            document.getElementById('remaining-count').textContent = remainingCount;

            // Update progress
            const progressPercent = totalCount > 0 ? (completedCount / totalCount) * 100 : 0;
            document.getElementById('progress-bar').style.width = `${progressPercent}%`;
            document.getElementById('progress-text').textContent = `${completedCount} of ${totalCount} completed`;

            // Show/hide stats
            const statsContainer = document.getElementById('stats-container');
            if (totalCount > 0) {
                statsContainer.classList.remove('hidden');
            } else {
                statsContainer.classList.add('hidden');
            }
        }

        function updateSidebarCounts() {
            const totalCount = tasks.length;
            const todayCount = tasks.filter(t => !t.completed).length;

            document.getElementById('sidebar-all-tasks-count').textContent = totalCount;
            document.getElementById('sidebar-today-count').textContent = todayCount;
        }

        function formatTime(time) {
            if (!time) return '';
            const [hours, minutes] = time.split(':');
            const hour = parseInt(hours);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const displayHour = hour % 12 || 12;
            return `${displayHour}:${minutes} ${ampm}`;
        }
    </script>
</body>
</html>
