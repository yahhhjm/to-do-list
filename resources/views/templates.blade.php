<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task.cm | Browse Templates</title>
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

        /* Template card hover effects */
        .template-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .template-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .template-card.featured {
            background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%);
            border: 2px solid #fdba74;
        }

        .template-card.premium {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 2px solid #fbbf24;
        }

        /* Category filter styling */
        .category-filter {
            transition: all 0.3s ease;
        }

        .category-filter.active {
            background-color: #ea580c;
            color: white;
            transform: scale(1.05);
        }

        .category-filter:hover {
            background-color: #fed7aa;
            transform: scale(1.02);
        }

        /* Template preview modal */
        .modal-backdrop {
            backdrop-filter: blur(4px);
        }

        /* Rating stars */
        .star-rating {
            display: flex;
            gap: 2px;
        }

        .star {
            color: #d1d5db;
            transition: color 0.2s ease;
        }

        .star.filled {
            color: #fbbf24;
        }

        /* Template tags */
        .template-tag {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 500;
            background-color: #f3f4f6;
            color: #374151;
            border: 1px solid #e5e7eb;
        }

        .template-tag.popular {
            background-color: #fef3c7;
            color: #92400e;
            border-color: #fde68a;
        }

        .template-tag.new {
            background-color: #dcfce7;
            color: #166534;
            border-color: #bbf7d0;
        }

        .template-tag.premium {
            background-color: #fdf4ff;
            color: #86198f;
            border-color: #f3e8ff;
        }

        /* Search and filter animations */
        .filter-dropdown {
            transform: translateY(-10px);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .filter-dropdown.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* Template grid animations */
        .template-grid {
            display: grid;
            gap: 1.5rem;
        }

        .template-grid.grid-view {
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        }

        .template-grid.list-view {
            grid-template-columns: 1fr;
        }

        /* Loading skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Template preview styling */
        .template-preview {
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 0.5rem;
        }

        /* Usage statistics */
        .usage-stat {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: #6b7280;
        }

        /* Template creator badge */
        .creator-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.125rem 0.375rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 500;
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .creator-badge.verified {
            background-color: #dcfce7;
            color: #166534;
            border-color: #bbf7d0;
        }

        /* Template difficulty indicator */
        .difficulty-indicator {
            display: flex;
            gap: 2px;
        }

        .difficulty-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #d1d5db;
        }

        .difficulty-dot.filled {
            background-color: #ea580c;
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

                    <!-- Completed -->
                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
                        <div class="flex items-center justify-between py-1.5">
                            <div class="flex items-center gap-2">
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
                            <span class="text-xs text-gray-500" id="sidebar-completed-count">8</span>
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

                <!-- Browse templates (Active) -->
                <button class="flex items-center gap-2 text-white bg-orange-600 py-1.5 w-full mt-2 rounded-md px-2">
                    <div class="w-5 h-5 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <path d="M3 9h18" />
                            <path d="M9 21V9" />
                        </svg>
                    </div>
                    Browse templates
                </button>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="ml-64 flex-1 min-h-screen bg-gray-50 p-6">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
                                <i data-lucide="layout-template" class="text-orange-600 w-8 h-8"></i>
                                Browse Templates
                            </h1>
                            <p class="text-gray-600 mt-1">Discover and use pre-built templates to jumpstart your projects</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <!-- View Toggle -->
                            <div class="flex bg-gray-100 rounded-lg p-1">
                                <button id="grid-view-btn" onclick="setView('grid')" class="px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm">
                                    <i data-lucide="grid-3x3" class="w-4 h-4 mr-1 inline"></i>
                                    Grid
                                </button>
                                <button id="list-view-btn" onclick="setView('list')" class="px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900">
                                    <i data-lucide="list" class="w-4 h-4 mr-1 inline"></i>
                                    List
                                </button>
                            </div>

                            <!-- Create Template -->
                            <button onclick="createTemplate()" class="flex items-center gap-2 px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                Create Template
                            </button>
                        </div>
                    </div>

                    <!-- Search and Filters -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                        <div class="flex flex-col lg:flex-row gap-4">
                            <!-- Search -->
                            <div class="flex-1">
                                <div class="relative">
                                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5"></i>
                                    <input
                                        type="text"
                                        id="search-input"
                                        placeholder="Search templates..."
                                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                        oninput="searchTemplates()"
                                    />
                                </div>
                            </div>

                            <!-- Filters -->
                            <div class="flex flex-wrap gap-3">
                                <!-- Category Filter -->
                                <div class="relative">
                                    <button id="category-filter-btn" onclick="toggleCategoryFilter()" class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                                        <i data-lucide="folder" class="w-4 h-4"></i>
                                        <span id="category-label">All Categories</span>
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </button>

                                    <div id="category-dropdown" class="filter-dropdown hidden absolute top-full left-0 mt-2 w-56 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                                        <div class="py-1">
                                            <button onclick="setCategory('all')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">All Categories</button>
                                            <button onclick="setCategory('personal')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Personal</button>
                                            <button onclick="setCategory('business')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Business</button>
                                            <button onclick="setCategory('education')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Education</button>
                                            <button onclick="setCategory('health')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Health & Fitness</button>
                                            <button onclick="setCategory('creative')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Creative</button>
                                            <button onclick="setCategory('finance')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Finance</button>
                                            <button onclick="setCategory('travel')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Travel</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sort Filter -->
                                <div class="relative">
                                    <button id="sort-filter-btn" onclick="toggleSortFilter()" class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                                        <i data-lucide="arrow-up-down" class="w-4 h-4"></i>
                                        <span id="sort-label">Most Popular</span>
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </button>

                                    <div id="sort-dropdown" class="filter-dropdown hidden absolute top-full right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                                        <div class="py-1">
                                            <button onclick="setSort('popular')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Most Popular</button>
                                            <button onclick="setSort('newest')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Newest</button>
                                            <button onclick="setSort('rating')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Highest Rated</button>
                                            <button onclick="setSort('name')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Name (A-Z)</button>
                                            <button onclick="setSort('usage')" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Most Used</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Type Filter -->
                                <div class="flex items-center gap-2">
                                    <label class="flex items-center gap-2 text-sm text-gray-600">
                                        <input type="checkbox" id="filter-free" class="custom-checkbox" checked onchange="filterTemplates()">
                                        Free
                                    </label>
                                    <label class="flex items-center gap-2 text-sm text-gray-600">
                                        <input type="checkbox" id="filter-premium" class="custom-checkbox" checked onchange="filterTemplates()">
                                        Premium
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Categories -->
                    <div class="flex flex-wrap gap-3 mb-6">
                        <button onclick="setCategory('all')" class="category-filter active px-4 py-2 rounded-full text-sm font-medium border border-gray-200 bg-white transition-all">
                            All Templates
                        </button>
                        <button onclick="setCategory('featured')" class="category-filter px-4 py-2 rounded-full text-sm font-medium border border-gray-200 bg-white transition-all">
                            ⭐ Featured
                        </button>
                        <button onclick="setCategory('personal')" class="category-filter px-4 py-2 rounded-full text-sm font-medium border border-gray-200 bg-white transition-all">
                            👤 Personal
                        </button>
                        <button onclick="setCategory('business')" class="category-filter px-4 py-2 rounded-full text-sm font-medium border border-gray-200 bg-white transition-all">
                            💼 Business
                        </button>
                        <button onclick="setCategory('education')" class="category-filter px-4 py-2 rounded-full text-sm font-medium border border-gray-200 bg-white transition-all">
                            🎓 Education
                        </button>
                        <button onclick="setCategory('health')" class="category-filter px-4 py-2 rounded-full text-sm font-medium border border-gray-200 bg-white transition-all">
                            💪 Health
                        </button>
                        <button onclick="setCategory('creative')" class="category-filter px-4 py-2 rounded-full text-sm font-medium border border-gray-200 bg-white transition-all">
                            🎨 Creative
                        </button>
                    </div>
                </div>

                <!-- Templates Grid -->
                <div id="templates-container" class="template-grid grid-view">
                    <!-- Templates will be dynamically inserted here -->
                </div>

                <!-- Loading State -->
                <div id="loading-state" class="hidden">
                    <div class="template-grid grid-view">
                        <!-- Skeleton cards -->
                        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                            <div class="skeleton h-4 w-3/4 mb-3 rounded"></div>
                            <div class="skeleton h-3 w-full mb-2 rounded"></div>
                            <div class="skeleton h-3 w-2/3 mb-4 rounded"></div>
                            <div class="skeleton h-8 w-24 rounded"></div>
                        </div>
                        <!-- Repeat for more skeleton cards -->
                    </div>
                </div>

                <!-- Empty State -->
                <div id="empty-state" class="hidden text-center py-12">
                    <i data-lucide="search-x" class="mx-auto text-gray-400 mb-4 w-12 h-12"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No templates found</h3>
                    <p class="text-gray-600 mb-4">Try adjusting your search or filters to find what you're looking for.</p>
                    <button onclick="clearFilters()" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700">
                        Clear Filters
                    </button>
                </div>

                <!-- Load More -->
                <div id="load-more" class="text-center mt-8">
                    <button onclick="loadMoreTemplates()" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-500 transition-colors">
                        Load More Templates
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Template Preview Modal -->
    <div id="template-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 modal-backdrop flex items-center justify-center z-50">
        <div class="bg-white rounded-lg w-full max-w-4xl mx-4 max-h-[90vh] overflow-hidden">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <div class="flex items-center gap-4">
                    <div id="modal-icon" class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center">
                        <i data-lucide="layout-template" class="w-6 h-6 text-orange-600"></i>
                    </div>
                    <div>
                        <h2 id="modal-title" class="text-xl font-semibold text-gray-900">Template Name</h2>
                        <div class="flex items-center gap-3 mt-1">
                            <div id="modal-rating" class="star-rating">
                                <!-- Stars will be populated -->
                            </div>
                            <span id="modal-rating-text" class="text-sm text-gray-600">4.8 (124 reviews)</span>
                            <span id="modal-usage" class="text-sm text-gray-600">• 1.2k uses</span>
                        </div>
                    </div>
                </div>
                <button onclick="closeTemplateModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="flex h-[calc(90vh-120px)]">
                <!-- Template Details -->
                <div class="w-1/3 p-6 border-r border-gray-200 overflow-y-auto">
                    <div class="space-y-6">
                        <!-- Description -->
                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Description</h3>
                            <p id="modal-description" class="text-sm text-gray-600">Template description will appear here...</p>
                        </div>

                        <!-- Creator -->
                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Created by</h3>
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center">
                                    <i data-lucide="user" class="w-3 h-3 text-gray-600"></i>
                                </div>
                                <span id="modal-creator" class="text-sm text-gray-700">Creator Name</span>
                                <span class="creator-badge verified">
                                    <i data-lucide="check" class="w-3 h-3"></i>
                                    Verified
                                </span>
                            </div>
                        </div>

                        <!-- Tags -->
                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Tags</h3>
                            <div id="modal-tags" class="flex flex-wrap gap-2">
                                <!-- Tags will be populated -->
                            </div>
                        </div>

                        <!-- Difficulty -->
                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Difficulty</h3>
                            <div class="flex items-center gap-2">
                                <div id="modal-difficulty" class="difficulty-indicator">
                                    <!-- Difficulty dots will be populated -->
                                </div>
                                <span id="modal-difficulty-text" class="text-sm text-gray-600">Beginner</span>
                            </div>
                        </div>

                        <!-- What's Included -->
                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">What's Included</h3>
                            <ul id="modal-includes" class="text-sm text-gray-600 space-y-1">
                                <!-- Includes will be populated -->
                            </ul>
                        </div>

                        <!-- Actions -->
                        <div class="space-y-3">
                            <button onclick="useTemplate()" class="w-full px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 transition-colors">
                                Use This Template
                            </button>
                            <button onclick="previewTemplate()" class="w-full px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                                Preview Template
                            </button>
                            <div class="flex gap-2">
                                <button onclick="favoriteTemplate()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                                    <i data-lucide="heart" class="w-4 h-4 mr-1 inline"></i>
                                    Favorite
                                </button>
                                <button onclick="shareTemplate()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                                    <i data-lucide="share" class="w-4 h-4 mr-1 inline"></i>
                                    Share
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Template Preview -->
                <div class="flex-1 p-6 overflow-y-auto">
                    <div class="template-preview h-full p-6">
                        <div id="modal-preview" class="space-y-4">
                            <!-- Template preview content will be populated -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sample templates data
        let templates = [
            {
                id: 1,
                name: "Daily Productivity Planner",
                description: "A comprehensive daily planning template to boost your productivity with time-blocking, priority tasks, and reflection sections.",
                category: "personal",
                type: "free",
                featured: true,
                icon: "calendar-days",
                creator: "Task.cm Team",
                verified: true,
                rating: 4.8,
                reviews: 124,
                uses: 1200,
                difficulty: 1,
                tags: ["productivity", "daily", "planning", "time-management"],
                includes: ["Daily task list", "Time blocking", "Priority matrix", "Reflection section", "Goal tracking"],
                preview: ["Morning routine checklist", "Priority tasks (3 max)", "Time blocks for deep work", "Evening reflection", "Tomorrow's preparation"]
            },
            {
                id: 2,
                name: "Project Management Workflow",
                description: "Complete project management template with phases, milestones, team assignments, and progress tracking.",
                category: "business",
                type: "premium",
                featured: true,
                icon: "briefcase",
                creator: "ProjectPro",
                verified: true,
                rating: 4.9,
                reviews: 89,
                uses: 856,
                difficulty: 3,
                tags: ["project", "management", "workflow", "team", "business"],
                includes: ["Project phases", "Milestone tracking", "Team assignments", "Resource planning", "Risk management"],
                preview: ["Project initiation", "Planning phase", "Execution tracking", "Monitoring & control", "Project closure"]
            },
            {
                id: 3,
                name: "Student Study Schedule",
                description: "Organized study template for students with subject planning, exam preparation, and assignment tracking.",
                category: "education",
                type: "free",
                featured: false,
                icon: "graduation-cap",
                creator: "EduHelper",
                verified: false,
                rating: 4.6,
                reviews: 67,
                uses: 543,
                difficulty: 1,
                tags: ["study", "education", "student", "schedule", "exams"],
                includes: ["Subject schedule", "Assignment tracker", "Exam calendar", "Study goals", "Progress tracking"],
                preview: ["Weekly study plan", "Assignment deadlines", "Exam preparation", "Study goals", "Progress review"]
            },
            {
                id: 4,
                name: "Fitness & Workout Tracker",
                description: "Complete fitness template with workout plans, nutrition tracking, and progress monitoring.",
                category: "health",
                type: "free",
                featured: false,
                icon: "dumbbell",
                creator: "FitTrack",
                verified: true,
                rating: 4.7,
                reviews: 156,
                uses: 987,
                difficulty: 2,
                tags: ["fitness", "workout", "health", "nutrition", "tracking"],
                includes: ["Workout plans", "Exercise library", "Nutrition log", "Progress photos", "Measurements"],
                preview: ["Weekly workout schedule", "Exercise tracking", "Nutrition goals", "Progress measurements", "Fitness milestones"]
            },
            {
                id: 5,
                name: "Content Creation Pipeline",
                description: "Streamlined content creation workflow for bloggers, YouTubers, and social media creators.",
                category: "creative",
                type: "premium",
                featured: false,
                icon: "video",
                creator: "ContentCraft",
                verified: true,
                rating: 4.5,
                reviews: 78,
                uses: 432,
                difficulty: 2,
                tags: ["content", "creation", "social-media", "blogging", "video"],
                includes: ["Content calendar", "Idea brainstorming", "Production workflow", "Publishing schedule", "Analytics tracking"],
                preview: ["Content ideation", "Production pipeline", "Publishing calendar", "Promotion strategy", "Performance analysis"]
            },
            {
                id: 6,
                name: "Budget & Expense Tracker",
                description: "Personal finance template to track income, expenses, savings goals, and budget categories.",
                category: "finance",
                type: "free",
                featured: false,
                icon: "dollar-sign",
                creator: "MoneyWise",
                verified: false,
                rating: 4.4,
                reviews: 92,
                uses: 678,
                difficulty: 1,
                tags: ["budget", "finance", "money", "expenses", "savings"],
                includes: ["Income tracking", "Expense categories", "Savings goals", "Bill reminders", "Financial reports"],
                preview: ["Monthly budget", "Expense tracking", "Savings goals", "Bill calendar", "Financial summary"]
            },
            {
                id: 7,
                name: "Travel Planning Checklist",
                description: "Complete travel planning template with itinerary, packing lists, and booking management.",
                category: "travel",
                type: "free",
                featured: false,
                icon: "plane",
                creator: "TravelEase",
                verified: true,
                rating: 4.6,
                reviews: 134,
                uses: 765,
                difficulty: 1,
                tags: ["travel", "planning", "vacation", "itinerary", "packing"],
                includes: ["Trip itinerary", "Packing checklist", "Booking tracker", "Budget planner", "Emergency contacts"],
                preview: ["Pre-trip planning", "Daily itinerary", "Packing checklist", "Booking confirmations", "Travel documents"]
            },
            {
                id: 8,
                name: "Team Sprint Planning",
                description: "Agile sprint planning template for development teams with user stories, tasks, and retrospectives.",
                category: "business",
                type: "premium",
                featured: true,
                icon: "users",
                creator: "AgileFlow",
                verified: true,
                rating: 4.9,
                reviews: 67,
                uses: 234,
                difficulty: 3,
                tags: ["agile", "sprint", "development", "team", "scrum"],
                includes: ["Sprint backlog", "User stories", "Task breakdown", "Daily standups", "Retrospectives"],
                preview: ["Sprint planning", "Backlog grooming", "Daily standups", "Sprint review", "Retrospective"]
            }
        ];

        let currentView = 'grid';
        let currentCategory = 'all';
        let currentSort = 'popular';
        let searchQuery = '';
        let currentFilters = {
            free: true,
            premium: true
        };

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
            setupEventListeners();
            renderTemplates();
        });

        function setupEventListeners() {
            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('#category-filter-btn') && !e.target.closest('#category-dropdown')) {
                    closeCategoryFilter();
                }

                if (!e.target.closest('#sort-filter-btn') && !e.target.closest('#sort-dropdown')) {
                    closeSortFilter();
                }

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
            const dueDate = document.getElementById('sidebarTaskDate').value;

            if (!title) return;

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
            }
        }

        function handleSidebarSearch() {
            const query = document.getElementById('sidebarSearchInput').value;
            console.log('Search query:', query);
        }

        // View functions
        function setView(view) {
            currentView = view;

            const gridBtn = document.getElementById('grid-view-btn');
            const listBtn = document.getElementById('list-view-btn');
            const container = document.getElementById('templates-container');

            if (view === 'grid') {
                gridBtn.className = 'px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm';
                listBtn.className = 'px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900';
                container.className = 'template-grid grid-view';
            } else {
                listBtn.className = 'px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-900 shadow-sm';
                gridBtn.className = 'px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900';
                container.className = 'template-grid list-view';
            }

            renderTemplates();
        }

        // Filter functions
        function toggleCategoryFilter() {
            const dropdown = document.getElementById('category-dropdown');
            dropdown.classList.toggle('hidden');
            dropdown.classList.toggle('show');
        }

        function closeCategoryFilter() {
            const dropdown = document.getElementById('category-dropdown');
            dropdown.classList.add('hidden');
            dropdown.classList.remove('show');
        }

        function toggleSortFilter() {
            const dropdown = document.getElementById('sort-dropdown');
            dropdown.classList.toggle('hidden');
            dropdown.classList.toggle('show');
        }

        function closeSortFilter() {
            const dropdown = document.getElementById('sort-dropdown');
            dropdown.classList.add('hidden');
            dropdown.classList.remove('show');
        }

        function setCategory(category) {
            currentCategory = category;

            // Update category filter buttons
            document.querySelectorAll('.category-filter').forEach(btn => {
                btn.classList.remove('active');
            });

            if (category === 'all') {
                document.querySelector('.category-filter').classList.add('active');
                document.getElementById('category-label').textContent = 'All Categories';
            } else {
                const categoryNames = {
                    featured: '⭐ Featured',
                    personal: '👤 Personal',
                    business: '💼 Business',
                    education: '🎓 Education',
                    health: '💪 Health',
                    creative: '🎨 Creative',
                    finance: 'Finance',
                    travel: 'Travel'
                };

                document.getElementById('category-label').textContent = categoryNames[category] || category;

                // Find and activate the corresponding button
                document.querySelectorAll('.category-filter').forEach(btn => {
                    if (btn.textContent.toLowerCase().includes(category) || btn.onclick.toString().includes(category)) {
                        btn.classList.add('active');
                    }
                });
            }

            closeCategoryFilter();
            renderTemplates();
        }

        function setSort(sort) {
            currentSort = sort;

            const sortNames = {
                popular: 'Most Popular',
                newest: 'Newest',
                rating: 'Highest Rated',
                name: 'Name (A-Z)',
                usage: 'Most Used'
            };

            document.getElementById('sort-label').textContent = sortNames[sort];
            closeSortFilter();
            renderTemplates();
        }

        function searchTemplates() {
            searchQuery = document.getElementById('search-input').value.toLowerCase();
            renderTemplates();
        }

        function filterTemplates() {
            currentFilters.free = document.getElementById('filter-free').checked;
            currentFilters.premium = document.getElementById('filter-premium').checked;
            renderTemplates();
        }

        function clearFilters() {
            currentCategory = 'all';
            currentSort = 'popular';
            searchQuery = '';
            currentFilters = { free: true, premium: true };

            document.getElementById('search-input').value = '';
            document.getElementById('filter-free').checked = true;
            document.getElementById('filter-premium').checked = true;

            setCategory('all');
            setSort('popular');
            renderTemplates();
        }

        // Template rendering
        function getFilteredTemplates() {
            let filtered = templates.filter(template => {
                // Category filter
                if (currentCategory !== 'all') {
                    if (currentCategory === 'featured' && !template.featured) return false;
                    if (currentCategory !== 'featured' && template.category !== currentCategory) return false;
                }

                // Type filter
                if (!currentFilters[template.type]) return false;

                // Search filter
                if (searchQuery) {
                    const searchMatch = template.name.toLowerCase().includes(searchQuery) ||
                                      template.description.toLowerCase().includes(searchQuery) ||
                                      template.tags.some(tag => tag.toLowerCase().includes(searchQuery));
                    if (!searchMatch) return false;
                }

                return true;
            });

            // Sort templates
            filtered.sort((a, b) => {
                switch (currentSort) {
                    case 'popular':
                        return b.uses - a.uses;
                    case 'newest':
                        return b.id - a.id; // Assuming higher ID = newer
                    case 'rating':
                        return b.rating - a.rating;
                    case 'name':
                        return a.name.localeCompare(b.name);
                    case 'usage':
                        return b.uses - a.uses;
                    default:
                        return 0;
                }
            });

            return filtered;
        }

        function renderTemplates() {
            const container = document.getElementById('templates-container');
            const emptyState = document.getElementById('empty-state');

            const filteredTemplates = getFilteredTemplates();

            if (filteredTemplates.length === 0) {
                container.innerHTML = '';
                emptyState.classList.remove('hidden');
                return;
            }

            emptyState.classList.add('hidden');

            if (currentView === 'grid') {
                container.innerHTML = filteredTemplates.map(template => createTemplateCardHTML(template)).join('');
            } else {
                container.innerHTML = filteredTemplates.map(template => createTemplateListHTML(template)).join('');
            }

            lucide.createIcons();
        }

        function createTemplateCardHTML(template) {
            const cardClass = template.featured ? 'template-card featured' :
                             template.type === 'premium' ? 'template-card premium' : 'template-card';

            return `
                <div class="${cardClass} bg-white rounded-lg border border-gray-200 shadow-sm p-6" onclick="openTemplateModal(${template.id})">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center">
                            <i data-lucide="${template.icon}" class="w-6 h-6 text-orange-600"></i>
                        </div>
                        <div class="flex items-center gap-2">
                            ${template.featured ? '<span class="template-tag popular">Featured</span>' : ''}
                            ${template.type === 'premium' ? '<span class="template-tag premium">Premium</span>' : '<span class="template-tag">Free</span>'}
                        </div>
                    </div>

                    <h3 class="font-semibold text-gray-900 mb-2">${template.name}</h3>
                    <p class="text-sm text-gray-600 mb-4 line-clamp-2">${template.description}</p>

                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            ${createStarRating(template.rating)}
                            <span class="text-sm text-gray-600">${template.rating}</span>
                        </div>
                        <div class="usage-stat">
                            <i data-lucide="users" class="w-4 h-4"></i>
                            <span>${formatUsage(template.uses)}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 rounded-full bg-gray-200 flex items-center justify-center">
                                <i data-lucide="user" class="w-3 h-3 text-gray-600"></i>
                            </div>
                            <span class="text-xs text-gray-600">${template.creator}</span>
                            ${template.verified ? '<i data-lucide="check-circle" class="w-3 h-3 text-green-500"></i>' : ''}
                        </div>
                        <div class="difficulty-indicator">
                            ${createDifficultyDots(template.difficulty)}
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-1 mt-3">
                        ${template.tags.slice(0, 3).map(tag => `<span class="template-tag">${tag}</span>`).join('')}
                        ${template.tags.length > 3 ? `<span class="template-tag">+${template.tags.length - 3}</span>` : ''}
                    </div>
                </div>
            `;
        }

        function createTemplateListHTML(template) {
            const cardClass = template.featured ? 'template-card featured' :
                             template.type === 'premium' ? 'template-card premium' : 'template-card';

            return `
                <div class="${cardClass} bg-white rounded-lg border border-gray-200 shadow-sm p-6" onclick="openTemplateModal(${template.id})">
                    <div class="flex items-start gap-6">
                        <div class="w-16 h-16 rounded-lg bg-orange-100 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="${template.icon}" class="w-8 h-8 text-orange-600"></i>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">${template.name}</h3>
                                    <p class="text-sm text-gray-600 mb-3">${template.description}</p>
                                </div>
                                <div class="flex items-center gap-2 ml-4">
                                    ${template.featured ? '<span class="template-tag popular">Featured</span>' : ''}
                                    ${template.type === 'premium' ? '<span class="template-tag premium">Premium</span>' : '<span class="template-tag">Free</span>'}
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-6">
                                    <div class="flex items-center gap-2">
                                        ${createStarRating(template.rating)}
                                        <span class="text-sm text-gray-600">${template.rating} (${template.reviews})</span>
                                    </div>
                                    <div class="usage-stat">
                                        <i data-lucide="users" class="w-4 h-4"></i>
                                        <span>${formatUsage(template.uses)} uses</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="w-4 h-4 rounded-full bg-gray-200 flex items-center justify-center">
                                            <i data-lucide="user" class="w-2 h-2 text-gray-600"></i>
                                        </div>
                                        <span class="text-sm text-gray-600">${template.creator}</span>
                                        ${template.verified ? '<i data-lucide="check-circle" class="w-4 h-4 text-green-500"></i>' : ''}
                                    </div>
                                </div>

                                <div class="flex items-center gap-4">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-gray-500">Difficulty:</span>
                                        <div class="difficulty-indicator">
                                            ${createDifficultyDots(template.difficulty)}
                                        </div>
                                    </div>
                                    <button onclick="event.stopPropagation(); useTemplateQuick(${template.id})" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 transition-colors">
                                        Use Template
                                    </button>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-1 mt-3">
                                ${template.tags.map(tag => `<span class="template-tag">${tag}</span>`).join('')}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        function createStarRating(rating) {
            const fullStars = Math.floor(rating);
            const hasHalfStar = rating % 1 !== 0;
            let stars = '';

            for (let i = 0; i < 5; i++) {
                if (i < fullStars) {
                    stars += '<i data-lucide="star" class="star filled w-4 h-4"></i>';
                } else if (i === fullStars && hasHalfStar) {
                    stars += '<i data-lucide="star-half" class="star filled w-4 h-4"></i>';
                } else {
                    stars += '<i data-lucide="star" class="star w-4 h-4"></i>';
                }
            }

            return `<div class="star-rating">${stars}</div>`;
        }

        function createDifficultyDots(difficulty) {
            let dots = '';
            for (let i = 0; i < 3; i++) {
                dots += `<div class="difficulty-dot ${i < difficulty ? 'filled' : ''}"></div>`;
            }
            return dots;
        }

        function formatUsage(uses) {
            if (uses >= 1000) {
                return (uses / 1000).toFixed(1) + 'k';
            }
            return uses.toString();
        }

        // Template modal functions
        function openTemplateModal(templateId) {
            const template = templates.find(t => t.id === templateId);
            if (!template) return;

            // Populate modal content
            document.getElementById('modal-title').textContent = template.name;
            document.getElementById('modal-description').textContent = template.description;
            document.getElementById('modal-creator').textContent = template.creator;
            document.getElementById('modal-rating').innerHTML = createStarRating(template.rating);
            document.getElementById('modal-rating-text').textContent = `${template.rating} (${template.reviews} reviews)`;
            document.getElementById('modal-usage').textContent = `• ${formatUsage(template.uses)} uses`;

            // Update icon
            document.querySelector('#modal-icon i').setAttribute('data-lucide', template.icon);

            // Update tags
            document.getElementById('modal-tags').innerHTML = template.tags.map(tag =>
                `<span class="template-tag">${tag}</span>`
            ).join('');

            // Update difficulty
            const difficultyLevels = ['Beginner', 'Intermediate', 'Advanced'];
            document.getElementById('modal-difficulty').innerHTML = createDifficultyDots(template.difficulty);
            document.getElementById('modal-difficulty-text').textContent = difficultyLevels[template.difficulty - 1];

            // Update includes
            document.getElementById('modal-includes').innerHTML = template.includes.map(item =>
                `<li>• ${item}</li>`
            ).join('');

            // Update preview
            document.getElementById('modal-preview').innerHTML = `
                <h4 class="font-medium text-gray-900 mb-4">Template Preview</h4>
                <div class="space-y-3">
                    ${template.preview.map(item => `
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-md">
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <span class="text-sm text-gray-700">${item}</span>
                        </div>
                    `).join('')}
                </div>
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <h5 class="font-medium text-blue-900 mb-2">💡 How to use this template:</h5>
                    <ol class="text-sm text-blue-800 space-y-1">
                        <li>1. Click "Use This Template" to add it to your workspace</li>
                        <li>2. Customize the sections to fit your needs</li>
                        <li>3. Start adding your own tasks and content</li>
                        <li>4. Share with your team if needed</li>
                    </ol>
                </div>
            `;

            // Show modal
            document.getElementById('template-modal').classList.remove('hidden');
            lucide.createIcons();
        }

        function closeTemplateModal() {
            document.getElementById('template-modal').classList.add('hidden');
        }

        function useTemplate() {
            // Simulate using template
            closeTemplateModal();
            showNotification('Template added to your workspace!', 'success');
        }

        function useTemplateQuick(templateId) {
            const template = templates.find(t => t.id === templateId);
            if (template) {
                showNotification(`"${template.name}" added to your workspace!`, 'success');
            }
        }

        function previewTemplate() {
            showNotification('Template preview feature coming soon!', 'info');
        }

        function favoriteTemplate() {
            showNotification('Template added to favorites!', 'success');
        }

        function shareTemplate() {
            showNotification('Template link copied to clipboard!', 'success');
        }

        function createTemplate() {
            showNotification('Template creation feature coming soon!', 'info');
        }

        function loadMoreTemplates() {
            showNotification('Loading more templates...', 'info');
            // Simulate loading more templates
            setTimeout(() => {
                showNotification('All templates loaded!', 'success');
            }, 1000);
        }

        // Utility functions
        function showNotification(message, type = 'success') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 bg-white border border-gray-200 rounded-lg shadow-lg p-4 max-w-sm z-50 transform translate-x-full transition-transform duration-300`;

            const iconClass = type === 'success' ? 'text-green-600' : type === 'error' ? 'text-red-600' : 'text-blue-600';
            const iconName = type === 'success' ? 'check-circle' : type === 'error' ? 'alert-circle' : 'info';

            notification.innerHTML = `
                <div class="flex items-start gap-3">
                    <i data-lucide="${iconName}" class="w-5 h-5 ${iconClass} mt-0.5"></i>
                    <div class="flex-1">
                        <p class="text-sm text-gray-900">${message}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-gray-400 hover:text-gray-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            `;

            document.body.appendChild(notification);
            lucide.createIcons();

            // Show notification
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);

            // Auto-hide after 5 seconds
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 5000);
        }
    </script>
</body>
</html>
