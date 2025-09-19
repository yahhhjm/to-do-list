<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task.cm | Filters & Labels</title>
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

        /* Color picker styling */
        .color-option {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s ease;
        }

        .color-option:hover {
            transform: scale(1.1);
            border-color: #374151;
        }

        .color-option.selected {
            border-color: #374151;
            box-shadow: 0 0 0 2px #f3f4f6;
        }

        /* Label styling */
        .label-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 500;
            border: 1px solid;
        }

        /* Filter card hover effects */
        .filter-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        /* Task hover effects */
        .task-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        /* Modal animation */
        .modal-backdrop {
            backdrop-filter: blur(4px);
        }

        /* Drag and drop styling */
        .dragging {
            opacity: 0.5;
        }

        .drop-zone {
            border: 2px dashed #d1d5db;
            background-color: #f9fafb;
        }

        .drop-zone.drag-over {
            border-color: #ea580c;
            background-color: #fff7ed;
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
                            <label class="block text-sm font-medium text-gray-700">Labels</label>
                            <select id="sidebarTaskLabels" multiple class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                                <!-- Labels will be populated dynamically -->
                            </select>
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
                            <span class="text-xs text-gray-500" id="sidebar-all-tasks-count">12</span>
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

                    <!-- Filters & Labels (Active) -->
                    <li class="px-3 py-1 bg-orange-600 rounded">
                        <div class="flex items-center gap-2 py-1.5">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                    <path d="M9 5H2v7l6.29 6.29c.94.94 2.48.94 3.42 0l3.58-3.58c.94-.94.94-2.48 0-3.42L9 5Z" />
                                    <path d="M6 9.01V9" />
                                </svg>
                            </div>
                            <span class="text-white">Filters & Labels</span>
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
                                <i data-lucide="tags" class="text-orange-600 w-8 h-8"></i>
                                Filters & Labels
                            </h1>
                            <p class="text-gray-600 mt-1">Organize and categorize your tasks with custom labels and filters</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <!-- View Toggle -->
                            <div class="flex bg-gray-100 rounded-lg p-1">
                                <button id="labels-view-btn" onclick="setView('labels')" class="px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm">
                                    <i data-lucide="tag" class="w-4 h-4 mr-1 inline"></i>
                                    Labels
                                </button>
                                <button id="filters-view-btn" onclick="setView('filters')" class="px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900">
                                    <i data-lucide="filter" class="w-4 h-4 mr-1 inline"></i>
                                    Filters
                                </button>
                            </div>

                            <!-- Add Button -->
                            <button id="add-item-button" class="flex items-center gap-2 px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                <span id="add-button-text">Add Label</span>
                            </button>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Total Labels</p>
                                    <p class="text-2xl font-bold text-blue-600" id="total-labels-count">0</p>
                                </div>
                                <i data-lucide="tag" class="w-8 h-8 text-blue-500"></i>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Active Filters</p>
                                    <p class="text-2xl font-bold text-green-600" id="active-filters-count">0</p>
                                </div>
                                <i data-lucide="filter" class="w-8 h-8 text-green-500"></i>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Labeled Tasks</p>
                                    <p class="text-2xl font-bold text-purple-600" id="labeled-tasks-count">0</p>
                                </div>
                                <i data-lucide="bookmark" class="w-8 h-8 text-purple-500"></i>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Filtered Tasks</p>
                                    <p class="text-2xl font-bold text-orange-600" id="filtered-tasks-count">0</p>
                                </div>
                                <i data-lucide="search" class="w-8 h-8 text-orange-500"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Labels View -->
                <div id="labels-view">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Labels Management -->
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                    <i data-lucide="tags" class="w-5 h-5 text-orange-600"></i>
                                    Manage Labels
                                </h2>

                                <!-- Labels List -->
                                <div id="labels-list" class="space-y-2 mb-4">
                                    <!-- Labels will be populated dynamically -->
                                </div>

                                <!-- Quick Add Label -->
                                <div class="border-t pt-4">
                                    <div class="flex gap-2">
                                        <input
                                            type="text"
                                            id="quick-label-input"
                                            placeholder="Quick add label..."
                                            class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm"
                                        />
                                        <button
                                            onclick="quickAddLabel()"
                                            class="px-3 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 text-sm"
                                        >
                                            <i data-lucide="plus" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tasks by Label -->
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                        <i data-lucide="list" class="w-5 h-5 text-orange-600"></i>
                                        Tasks by Label
                                    </h2>
                                    <div class="flex items-center gap-2">
                                        <select id="label-filter" onchange="filterTasksByLabel()" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                                            <option value="">All Labels</option>
                                            <!-- Options will be populated dynamically -->
                                        </select>
                                    </div>
                                </div>

                                <div id="tasks-by-label" class="space-y-4">
                                    <!-- Tasks will be populated dynamically -->
                                </div>

                                <!-- Empty State -->
                                <div id="labels-empty-state" class="hidden text-center py-8">
                                    <i data-lucide="tag" class="mx-auto text-gray-400 mb-4 w-12 h-12"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No labeled tasks</h3>
                                    <p class="text-gray-600">Start by adding labels to your tasks to organize them better.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters View -->
                <div id="filters-view" class="hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Filters Management -->
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                    <i data-lucide="filter" class="w-5 h-5 text-orange-600"></i>
                                    Saved Filters
                                </h2>

                                <!-- Filters List -->
                                <div id="filters-list" class="space-y-2 mb-4">
                                    <!-- Filters will be populated dynamically -->
                                </div>

                                <!-- Default Filters -->
                                <div class="border-t pt-4">
                                    <h3 class="text-sm font-medium text-gray-700 mb-2">Quick Filters</h3>
                                    <div class="space-y-1">
                                        <button onclick="applyQuickFilter('high-priority')" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md flex items-center gap-2">
                                            <i data-lucide="flag" class="w-4 h-4 text-red-500"></i>
                                            High Priority
                                        </button>
                                        <button onclick="applyQuickFilter('due-today')" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md flex items-center gap-2">
                                            <i data-lucide="calendar" class="w-4 h-4 text-orange-500"></i>
                                            Due Today
                                        </button>
                                        <button onclick="applyQuickFilter('overdue')" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md flex items-center gap-2">
                                            <i data-lucide="alert-circle" class="w-4 h-4 text-red-500"></i>
                                            Overdue
                                        </button>
                                        <button onclick="applyQuickFilter('starred')" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md flex items-center gap-2">
                                            <i data-lucide="star" class="w-4 h-4 text-yellow-500"></i>
                                            Starred
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Filtered Tasks -->
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                        <i data-lucide="search" class="w-5 h-5 text-orange-600"></i>
                                        Filtered Tasks
                                        <span id="active-filter-name" class="text-sm font-normal text-gray-500"></span>
                                    </h2>
                                    <button onclick="clearActiveFilter()" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1">
                                        <i data-lucide="x" class="w-4 h-4"></i>
                                        Clear Filter
                                    </button>
                                </div>

                                <div id="filtered-tasks" class="space-y-3">
                                    <!-- Filtered tasks will be populated dynamically -->
                                </div>

                                <!-- Empty State -->
                                <div id="filters-empty-state" class="hidden text-center py-8">
                                    <i data-lucide="filter" class="mx-auto text-gray-400 mb-4 w-12 h-12"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No filtered tasks</h3>
                                    <p class="text-gray-600">Apply a filter to see matching tasks here.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Label Modal -->
    <div id="add-label-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 modal-backdrop flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4 transform transition-all">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Add New Label</h2>
                <button id="close-label-modal" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="add-label-form" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Label Name</label>
                    <input type="text" id="label-name" placeholder="Enter label name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors" required />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                    <div class="grid grid-cols-8 gap-2" id="color-picker">
                        <!-- Color options will be populated dynamically -->
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                    <textarea id="label-description" placeholder="Enter label description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"></textarea>
                </div>

                <div class="flex gap-2 pt-4">
                    <button type="button" id="cancel-label" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors">
                        Add Label
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Filter Modal -->
    <div id="add-filter-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 modal-backdrop flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-lg mx-4 transform transition-all">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Create Custom Filter</h2>
                <button id="close-filter-modal" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="add-filter-form" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Filter Name</label>
                    <input type="text" id="filter-name" placeholder="Enter filter name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors" required />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Conditions</label>
                    <div id="filter-conditions" class="space-y-3">
                        <!-- Filter conditions will be added dynamically -->
                    </div>
                    <button type="button" onclick="addFilterCondition()" class="mt-2 text-sm text-orange-600 hover:text-orange-700 flex items-center gap-1">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Add Condition
                    </button>
                </div>

                <div class="flex gap-2 pt-4">
                    <button type="button" id="cancel-filter" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors">
                        Create Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Sample data
        let labels = [
            { id: 1, name: 'Work', color: '#3b82f6', description: 'Work-related tasks' },
            { id: 2, name: 'Personal', color: '#10b981', description: 'Personal tasks and activities' },
            { id: 3, name: 'Urgent', color: '#ef4444', description: 'High priority urgent tasks' },
            { id: 4, name: 'Learning', color: '#8b5cf6', description: 'Educational and learning tasks' },
            { id: 5, name: 'Health', color: '#f59e0b', description: 'Health and fitness related' },
        ];

        let customFilters = [
            { id: 1, name: 'Work High Priority', conditions: [{ field: 'labels', operator: 'contains', value: 'Work' }, { field: 'priority', operator: 'equals', value: 'high' }] },
            { id: 2, name: 'Personal This Week', conditions: [{ field: 'labels', operator: 'contains', value: 'Personal' }, { field: 'dueDate', operator: 'this-week', value: '' }] },
        ];

        let tasks = [
            { id: 1, title: 'Complete project proposal', description: 'Finish the client project proposal', completed: false, priority: 'high', dueDate: '2024-01-10', labels: ['Work', 'Urgent'], starred: true },
            { id: 2, title: 'Morning workout', description: 'Go for a 30-minute run', completed: true, priority: 'medium', dueDate: '2024-01-09', labels: ['Personal', 'Health'], starred: false },
            { id: 3, title: 'Read React documentation', description: 'Study new React features', completed: false, priority: 'low', dueDate: '2024-01-12', labels: ['Learning', 'Work'], starred: false },
            { id: 4, title: 'Grocery shopping', description: 'Buy weekly groceries', completed: false, priority: 'medium', dueDate: '2024-01-11', labels: ['Personal'], starred: false },
            { id: 5, title: 'Team meeting', description: 'Weekly team standup', completed: false, priority: 'high', dueDate: '2024-01-09', labels: ['Work'], starred: true },
        ];

        let currentView = 'labels';
        let activeFilter = null;
        let selectedColor = '#3b82f6';

        const colors = [
            '#3b82f6', '#10b981', '#ef4444', '#f59e0b',
            '#8b5cf6', '#ec4899', '#06b6d4', '#84cc16',
            '#f97316', '#6366f1', '#14b8a6', '#eab308'
        ];

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
            setupEventListeners();
            renderLabels();
            renderFilters();
            renderTasksByLabel();
            updateStats();
            populateLabelSelects();
        });

        function setupEventListeners() {
            // View toggle
            document.getElementById('labels-view-btn').addEventListener('click', () => setView('labels'));
            document.getElementById('filters-view-btn').addEventListener('click', () => setView('filters'));

            // Add item button
            document.getElementById('add-item-button').addEventListener('click', openAddModal);

            // Label modal
            document.getElementById('close-label-modal').addEventListener('click', closeAddLabelModal);
            document.getElementById('cancel-label').addEventListener('click', closeAddLabelModal);
            document.getElementById('add-label-form').addEventListener('submit', handleAddLabel);

            // Filter modal
            document.getElementById('close-filter-modal').addEventListener('click', closeAddFilterModal);
            document.getElementById('cancel-filter').addEventListener('click', closeAddFilterModal);
            document.getElementById('add-filter-form').addEventListener('submit', handleAddFilter);

            // Quick label input
            document.getElementById('quick-label-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    quickAddLabel();
                }
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('#userDropdownMenu') && !e.target.closest('svg[onclick="toggleUserDropdown()"]')) {
                    closeUserDropdown();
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
            const selectedLabels = Array.from(document.getElementById('sidebarTaskLabels').selectedOptions).map(option => option.value);

            if (!title) return;

            const newTask = {
                id: Date.now(),
                title,
                description,
                completed: false,
                priority: "medium",
                dueDate: new Date().toISOString().split('T')[0],
                labels: selectedLabels,
                starred: false,
            };

            tasks.push(newTask);
            renderTasksByLabel();
            updateStats();

            // Reset form
            document.getElementById('sidebarTaskTitle').value = '';
            document.getElementById('sidebarTaskDescription').value = '';
            document.getElementById('sidebarTaskLabels').selectedIndex = -1;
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
        }

        // View functions
        function setView(view) {
            currentView = view;

            const labelsBtn = document.getElementById('labels-view-btn');
            const filtersBtn = document.getElementById('filters-view-btn');
            const addButtonText = document.getElementById('add-button-text');

            if (view === 'labels') {
                labelsBtn.className = 'px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm';
                filtersBtn.className = 'px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900';
                document.getElementById('labels-view').classList.remove('hidden');
                document.getElementById('filters-view').classList.add('hidden');
                addButtonText.textContent = 'Add Label';
            } else {
                filtersBtn.className = 'px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm';
                labelsBtn.className = 'px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900';
                document.getElementById('filters-view').classList.remove('hidden');
                document.getElementById('labels-view').classList.add('hidden');
                addButtonText.textContent = 'Add Filter';
            }
        }

        // Label functions
        function renderLabels() {
            const container = document.getElementById('labels-list');

            if (labels.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-sm">No labels created yet.</p>';
                return;
            }

            container.innerHTML = labels.map(label => `
                <div class="flex items-center justify-between p-2 hover:bg-gray-50 rounded-md group">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full" style="background-color: ${label.color}"></div>
                        <span class="text-sm font-medium text-gray-900">${label.name}</span>
                        <span class="text-xs text-gray-500">(${getTaskCountForLabel(label.name)})</span>
                    </div>
                    <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button onclick="editLabel(${label.id})" class="p-1 text-gray-400 hover:text-gray-600 rounded">
                            <i data-lucide="edit-2" class="w-3 h-3"></i>
                        </button>
                        <button onclick="deleteLabel(${label.id})" class="p-1 text-gray-400 hover:text-red-600 rounded">
                            <i data-lucide="trash-2" class="w-3 h-3"></i>
                        </button>
                    </div>
                </div>
            `).join('');

            lucide.createIcons();
        }

        function renderTasksByLabel() {
            const container = document.getElementById('tasks-by-label');
            const selectedLabel = document.getElementById('label-filter').value;

            let filteredTasks = tasks;
            if (selectedLabel) {
                filteredTasks = tasks.filter(task => task.labels.includes(selectedLabel));
            }

            if (filteredTasks.length === 0) {
                document.getElementById('labels-empty-state').classList.remove('hidden');
                container.innerHTML = '';
                return;
            }

            document.getElementById('labels-empty-state').classList.add('hidden');

            // Group tasks by label
            const groupedTasks = {};
            filteredTasks.forEach(task => {
                task.labels.forEach(labelName => {
                    if (!selectedLabel || labelName === selectedLabel) {
                        if (!groupedTasks[labelName]) {
                            groupedTasks[labelName] = [];
                        }
                        if (!groupedTasks[labelName].find(t => t.id === task.id)) {
                            groupedTasks[labelName].push(task);
                        }
                    }
                });
            });

            container.innerHTML = Object.keys(groupedTasks).map(labelName => {
                const label = labels.find(l => l.name === labelName);
                const labelTasks = groupedTasks[labelName];

                return `
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-3 h-3 rounded-full" style="background-color: ${label?.color || '#6b7280'}"></div>
                            <h3 class="font-medium text-gray-900">${labelName}</h3>
                            <span class="text-xs text-gray-500">(${labelTasks.length} tasks)</span>
                        </div>
                        <div class="space-y-2">
                            ${labelTasks.map(task => createTaskHTML(task)).join('')}
                        </div>
                    </div>
                `;
            }).join('');

            lucide.createIcons();
        }

        function createTaskHTML(task) {
            const priorityColors = {
                'high': 'text-red-600',
                'medium': 'text-yellow-600',
                'low': 'text-green-600'
            };

            return `
                <div class="task-card flex items-center gap-3 p-3 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors">
                    <input
                        type="checkbox"
                        ${task.completed ? 'checked' : ''}
                        onchange="toggleTaskCompletion(${task.id})"
                        class="custom-checkbox"
                    />
                    <div class="flex-1 min-w-0">
                        <h4 class="font-medium text-gray-900 ${task.completed ? 'line-through' : ''}">${task.title}</h4>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs ${priorityColors[task.priority]}">${task.priority}</span>
                            <span class="text-xs text-gray-500">${task.dueDate}</span>
                            ${task.starred ? '<i data-lucide="star" class="w-3 h-3 text-yellow-500 fill-current"></i>' : ''}
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        ${task.labels.map(labelName => {
                            const label = labels.find(l => l.name === labelName);
                            return `<span class="label-badge text-xs" style="background-color: ${label?.color || '#6b7280'}20; color: ${label?.color || '#6b7280'}; border-color: ${label?.color || '#6b7280'}40;">${labelName}</span>`;
                        }).join('')}
                    </div>
                </div>
            `;
        }

        function quickAddLabel() {
            const input = document.getElementById('quick-label-input');
            const name = input.value.trim();

            if (!name) return;

            const newLabel = {
                id: Date.now(),
                name,
                color: colors[Math.floor(Math.random() * colors.length)],
                description: ''
            };

            labels.push(newLabel);
            input.value = '';
            renderLabels();
            populateLabelSelects();
            updateStats();
        }

        function filterTasksByLabel() {
            renderTasksByLabel();
        }

        // Filter functions
        function renderFilters() {
            const container = document.getElementById('filters-list');

            if (customFilters.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-sm">No custom filters created yet.</p>';
                return;
            }

            container.innerHTML = customFilters.map(filter => `
                <div class="filter-card p-3 border border-gray-200 rounded-md hover:bg-gray-50 cursor-pointer group" onclick="applyCustomFilter(${filter.id})">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-900">${filter.name}</h4>
                            <p class="text-xs text-gray-500">${filter.conditions.length} condition${filter.conditions.length > 1 ? 's' : ''}</p>
                        </div>
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button onclick="event.stopPropagation(); editFilter(${filter.id})" class="p-1 text-gray-400 hover:text-gray-600 rounded">
                                <i data-lucide="edit-2" class="w-3 h-3"></i>
                            </button>
                            <button onclick="event.stopPropagation(); deleteFilter(${filter.id})" class="p-1 text-gray-400 hover:text-red-600 rounded">
                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');

            lucide.createIcons();
        }

        function applyQuickFilter(filterType) {
            let filteredTasks = [];
            let filterName = '';

            switch (filterType) {
                case 'high-priority':
                    filteredTasks = tasks.filter(task => task.priority === 'high' && !task.completed);
                    filterName = 'High Priority';
                    break;
                case 'due-today':
                    const today = new Date().toISOString().split('T')[0];
                    filteredTasks = tasks.filter(task => task.dueDate === today && !task.completed);
                    filterName = 'Due Today';
                    break;
                case 'overdue':
                    const todayStr = new Date().toISOString().split('T')[0];
                    filteredTasks = tasks.filter(task => task.dueDate < todayStr && !task.completed);
                    filterName = 'Overdue';
                    break;
                case 'starred':
                    filteredTasks = tasks.filter(task => task.starred && !task.completed);
                    filterName = 'Starred';
                    break;
            }

            activeFilter = { type: 'quick', name: filterName, tasks: filteredTasks };
            renderFilteredTasks();
        }

        function applyCustomFilter(filterId) {
            const filter = customFilters.find(f => f.id === filterId);
            if (!filter) return;

            let filteredTasks = tasks.filter(task => {
                return filter.conditions.every(condition => {
                    switch (condition.field) {
                        case 'labels':
                            return condition.operator === 'contains' ?
                                task.labels.includes(condition.value) :
                                !task.labels.includes(condition.value);
                        case 'priority':
                            return condition.operator === 'equals' ?
                                task.priority === condition.value :
                                task.priority !== condition.value;
                        case 'dueDate':
                            if (condition.operator === 'this-week') {
                                const today = new Date();
                                const startOfWeek = new Date(today);
                                startOfWeek.setDate(today.getDate() - today.getDay());
                                const endOfWeek = new Date(startOfWeek);
                                endOfWeek.setDate(startOfWeek.getDate() + 6);
                                const taskDate = new Date(task.dueDate);
                                return taskDate >= startOfWeek && taskDate <= endOfWeek;
                            }
                            return true;
                        default:
                            return true;
                    }
                });
            });

            activeFilter = { type: 'custom', name: filter.name, tasks: filteredTasks };
            renderFilteredTasks();
        }

        function renderFilteredTasks() {
            const container = document.getElementById('filtered-tasks');
            const emptyState = document.getElementById('filters-empty-state');
            const filterName = document.getElementById('active-filter-name');

            if (!activeFilter || activeFilter.tasks.length === 0) {
                emptyState.classList.remove('hidden');
                container.innerHTML = '';
                filterName.textContent = activeFilter ? `(${activeFilter.name})` : '';
                return;
            }

            emptyState.classList.add('hidden');
            filterName.textContent = `(${activeFilter.name})`;

            container.innerHTML = activeFilter.tasks.map(task => createTaskHTML(task)).join('');
            lucide.createIcons();
        }

        function clearActiveFilter() {
            activeFilter = null;
            document.getElementById('active-filter-name').textContent = '';
            document.getElementById('filters-empty-state').classList.remove('hidden');
            document.getElementById('filtered-tasks').innerHTML = '';
        }

        // Modal functions
        function openAddModal() {
            if (currentView === 'labels') {
                openAddLabelModal();
            } else {
                openAddFilterModal();
            }
        }

        function openAddLabelModal() {
            document.getElementById('add-label-modal').classList.remove('hidden');
            document.getElementById('label-name').focus();
            renderColorPicker();
        }

        function closeAddLabelModal() {
            document.getElementById('add-label-modal').classList.add('hidden');
            document.getElementById('add-label-form').reset();
            selectedColor = '#3b82f6';
        }

        function openAddFilterModal() {
            document.getElementById('add-filter-modal').classList.remove('hidden');
            document.getElementById('filter-name').focus();
            addFilterCondition();
        }

        function closeAddFilterModal() {
            document.getElementById('add-filter-modal').classList.add('hidden');
            document.getElementById('add-filter-form').reset();
            document.getElementById('filter-conditions').innerHTML = '';
        }

        function renderColorPicker() {
            const container = document.getElementById('color-picker');
            container.innerHTML = colors.map(color => `
                <div
                    class="color-option ${color === selectedColor ? 'selected' : ''}"
                    style="background-color: ${color}"
                    onclick="selectColor('${color}')"
                ></div>
            `).join('');
        }

        function selectColor(color) {
            selectedColor = color;
            renderColorPicker();
        }

        function handleAddLabel(e) {
            e.preventDefault();

            const name = document.getElementById('label-name').value.trim();
            const description = document.getElementById('label-description').value.trim();

            if (!name) return;

            // Check if label already exists
            if (labels.find(l => l.name.toLowerCase() === name.toLowerCase())) {
                alert('A label with this name already exists!');
                return;
            }

            const newLabel = {
                id: Date.now(),
                name,
                color: selectedColor,
                description
            };

            labels.push(newLabel);
            renderLabels();
            populateLabelSelects();
            updateStats();
            closeAddLabelModal();
        }

        function addFilterCondition() {
            const container = document.getElementById('filter-conditions');
            const conditionId = Date.now();

            const conditionHTML = `
                <div class="filter-condition border border-gray-200 rounded-md p-3" data-condition-id="${conditionId}">
                    <div class="grid grid-cols-3 gap-2">
                        <select class="condition-field px-2 py-1 border border-gray-300 rounded text-sm">
                            <option value="labels">Labels</option>
                            <option value="priority">Priority</option>
                            <option value="dueDate">Due Date</option>
                            <option value="completed">Status</option>
                        </select>
                        <select class="condition-operator px-2 py-1 border border-gray-300 rounded text-sm">
                            <option value="contains">Contains</option>
                            <option value="not-contains">Does not contain</option>
                            <option value="equals">Equals</option>
                            <option value="not-equals">Does not equal</option>
                        </select>
                        <div class="flex gap-1">
                            <input type="text" class="condition-value flex-1 px-2 py-1 border border-gray-300 rounded text-sm" placeholder="Value">
                            <button type="button" onclick="removeFilterCondition(${conditionId})" class="px-2 py-1 text-red-600 hover:bg-red-50 rounded">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', conditionHTML);
            lucide.createIcons();
        }

        function removeFilterCondition(conditionId) {
            const condition = document.querySelector(`[data-condition-id="${conditionId}"]`);
            if (condition) {
                condition.remove();
            }
        }

        function handleAddFilter(e) {
            e.preventDefault();

            const name = document.getElementById('filter-name').value.trim();
            const conditionElements = document.querySelectorAll('.filter-condition');

            if (!name || conditionElements.length === 0) return;

            const conditions = Array.from(conditionElements).map(element => ({
                field: element.querySelector('.condition-field').value,
                operator: element.querySelector('.condition-operator').value,
                value: element.querySelector('.condition-value').value
            }));

            const newFilter = {
                id: Date.now(),
                name,
                conditions
            };

            customFilters.push(newFilter);
            renderFilters();
            updateStats();
            closeAddFilterModal();
        }

        // Utility functions
        function getTaskCountForLabel(labelName) {
            return tasks.filter(task => task.labels.includes(labelName)).length;
        }

        function populateLabelSelects() {
            const selects = [
                document.getElementById('sidebarTaskLabels'),
                document.getElementById('label-filter')
            ];

            selects.forEach(select => {
                if (select.id === 'label-filter') {
                    select.innerHTML = '<option value="">All Labels</option>' +
                        labels.map(label => `<option value="${label.name}">${label.name}</option>`).join('');
                } else {
                    select.innerHTML = labels.map(label => `<option value="${label.name}">${label.name}</option>`).join('');
                }
            });
        }

        function updateStats() {
            const totalLabels = labels.length;
            const activeFiltersCount = customFilters.length;
            const labeledTasks = tasks.filter(task => task.labels.length > 0).length;
            const filteredTasks = activeFilter ? activeFilter.tasks.length : 0;

            document.getElementById('total-labels-count').textContent = totalLabels;
            document.getElementById('active-filters-count').textContent = activeFiltersCount;
            document.getElementById('labeled-tasks-count').textContent = labeledTasks;
            document.getElementById('filtered-tasks-count').textContent = filteredTasks;
        }

        function toggleTaskCompletion(id) {
            const task = tasks.find(t => t.id === id);
            if (task) {
                task.completed = !task.completed;
                renderTasksByLabel();
                if (activeFilter) {
                    // Re-apply current filter
                    if (activeFilter.type === 'quick') {
                        applyQuickFilter(activeFilter.name.toLowerCase().replace(' ', '-'));
                    } else {
                        const filter = customFilters.find(f => f.name === activeFilter.name);
                        if (filter) applyCustomFilter(filter.id);
                    }
                }
                updateStats();
            }
        }

        function editLabel(id) {
            const label = labels.find(l => l.id === id);
            if (label) {
                document.getElementById('label-name').value = label.name;
                document.getElementById('label-description').value = label.description;
                selectedColor = label.color;
                openAddLabelModal();

                // Update form to edit mode
                const form = document.getElementById('add-label-form');
                form.onsubmit = function(e) {
                    e.preventDefault();

                    const name = document.getElementById('label-name').value.trim();
                    const description = document.getElementById('label-description').value.trim();

                    if (!name) return;

                    // Update label
                    label.name = name;
                    label.color = selectedColor;
                    label.description = description;

                    // Update tasks that use this label
                    tasks.forEach(task => {
                        const labelIndex = task.labels.findIndex(l => l === label.name);
                        if (labelIndex !== -1) {
                            task.labels[labelIndex] = name;
                        }
                    });

                    renderLabels();
                    renderTasksByLabel();
                    populateLabelSelects();
                    updateStats();
                    closeAddLabelModal();

                    // Reset form to add mode
                    form.onsubmit = handleAddLabel;
                };
            }
        }

        function deleteLabel(id) {
            if (confirm('Are you sure you want to delete this label? It will be removed from all tasks.')) {
                const label = labels.find(l => l.id === id);
                if (label) {
                    // Remove label from all tasks
                    tasks.forEach(task => {
                        task.labels = task.labels.filter(l => l !== label.name);
                    });

                    // Remove label from labels array
                    labels = labels.filter(l => l.id !== id);

                    renderLabels();
                    renderTasksByLabel();
                    populateLabelSelects();
                    updateStats();
                }
            }
        }

        function editFilter(id) {
            console.log('Edit filter:', id);
            // Implement edit filter functionality
        }

        function deleteFilter(id) {
            if (confirm('Are you sure you want to delete this filter?')) {
                customFilters = customFilters.filter(f => f.id !== id);
                renderFilters();
                updateStats();

                // Clear active filter if it was deleted
                if (activeFilter && activeFilter.type === 'custom') {
                    const filter = customFilters.find(f => f.name === activeFilter.name);
                    if (!filter) {
                        clearActiveFilter();
                    }
                }
            }
        }
    </script>
</body>
</html>
