<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task.cm | Add a Team</title>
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

        /* Step indicator styling */
        .step-indicator {
            transition: all 0.3s ease;
        }

        .step-indicator.active {
            background-color: #ea580c;
            color: white;
        }

        .step-indicator.completed {
            background-color: #10b981;
            color: white;
        }

        .step-line {
            transition: all 0.3s ease;
        }

        .step-line.completed {
            background-color: #10b981;
        }

        /* Team card hover effects */
        .team-template-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -8px rgba(0, 0, 0, 0.1);
        }

        /* Member invitation styling */
        .member-invite {
            background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%);
            border: 1px solid #fdba74;
        }

        /* Role badge styling */
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .role-admin {
            background-color: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .role-member {
            background-color: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .role-viewer {
            background-color: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        /* Avatar upload styling */
        .avatar-upload {
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .avatar-upload:hover {
            transform: scale(1.05);
        }

        .avatar-upload input[type="file"] {
            position: absolute;
            left: -9999px;
        }

        /* Progress bar styling */
        .progress-bar {
            transition: width 0.3s ease;
        }

        /* Modal animation */
        .modal-backdrop {
            backdrop-filter: blur(4px);
        }

        /* Notification styling */
        .notification {
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }

        .notification.show {
            transform: translateX(0);
        }

        /* Team workspace preview */
        .workspace-preview {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border: 2px dashed #cbd5e1;
        }

        /* Pricing card styling */
        .pricing-card {
            transition: all 0.3s ease;
        }

        .pricing-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .pricing-card.recommended {
            border: 2px solid #ea580c;
            position: relative;
        }

        .pricing-card.recommended::before {
            content: 'Recommended';
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: #ea580c;
            color: white;
            padding: 4px 16px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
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
                <!-- Add a team (Active) -->
                <button class="flex items-center gap-2 text-white bg-orange-600 py-1.5 w-full rounded-md px-2">
                    <div class="w-5 h-5 rounded-full bg-white bg-opacity-20 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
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
                    <a href="templates">Browse templates</a>
                </button>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="ml-64 flex-1 min-h-screen bg-gray-50 p-6">
            <div class="max-w-4xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
                                <i data-lucide="users" class="text-orange-600 w-8 h-8"></i>
                                Create a New Team
                            </h1>
                            <p class="text-gray-600 mt-1">Collaborate with your team members and manage projects together</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <button onclick="saveDraft()" class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                Save Draft
                            </button>
                            <button onclick="previewTeam()" class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                                Preview
                            </button>
                        </div>
                    </div>

                    <!-- Progress Steps -->
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center">
                                <div class="step-indicator active w-8 h-8 rounded-full bg-orange-600 text-white flex items-center justify-center text-sm font-medium">
                                    1
                                </div>
                                <span class="ml-2 text-sm font-medium text-gray-900">Team Details</span>
                            </div>
                            <div class="step-line w-16 h-1 bg-gray-200"></div>
                            <div class="flex items-center">
                                <div class="step-indicator w-8 h-8 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center text-sm font-medium">
                                    2
                                </div>
                                <span class="ml-2 text-sm font-medium text-gray-500">Invite Members</span>
                            </div>
                            <div class="step-line w-16 h-1 bg-gray-200"></div>
                            <div class="flex items-center">
                                <div class="step-indicator w-8 h-8 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center text-sm font-medium">
                                    3
                                </div>
                                <span class="ml-2 text-sm font-medium text-gray-500">Settings & Plan</span>
                            </div>
                        </div>
                        <div class="text-sm text-gray-500">
                            Step <span id="current-step">1</span> of 3
                        </div>
                    </div>
                </div>

                <!-- Step 1: Team Details -->
                <div id="step-1" class="step-content">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Main Form -->
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-2">
                                    <i data-lucide="info" class="w-5 h-5 text-orange-600"></i>
                                    Basic Information
                                </h2>

                                <form id="team-details-form" class="space-y-6">
                                    <!-- Team Avatar -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Team Avatar</label>
                                        <div class="flex items-center gap-4">
                                            <div class="avatar-upload w-20 h-20 rounded-full bg-gray-100 border-2 border-dashed border-gray-300 flex items-center justify-center">
                                                <input type="file" id="team-avatar" accept="image/*" onchange="handleAvatarUpload(event)">
                                                <div id="avatar-placeholder" class="text-center">
                                                    <i data-lucide="camera" class="w-6 h-6 text-gray-400 mx-auto mb-1"></i>
                                                    <span class="text-xs text-gray-500">Upload</span>
                                                </div>
                                                <img id="avatar-preview" class="hidden w-full h-full rounded-full object-cover" alt="Team avatar">
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600">Upload a team avatar (optional)</p>
                                                <p class="text-xs text-gray-500">JPG, PNG or GIF. Max size 2MB.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Team Name -->
                                    <div>
                                        <label for="team-name" class="block text-sm font-medium text-gray-700 mb-1">Team Name *</label>
                                        <input
                                            type="text"
                                            id="team-name"
                                            placeholder="Enter your team name"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                                            required
                                            oninput="updatePreview()"
                                        />
                                        <p class="text-xs text-gray-500 mt-1">This will be visible to all team members</p>
                                    </div>

                                    <!-- Team Description -->
                                    <div>
                                        <label for="team-description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                        <textarea
                                            id="team-description"
                                            rows="3"
                                            placeholder="Describe what your team does..."
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                                            oninput="updatePreview()"
                                        ></textarea>
                                        <p class="text-xs text-gray-500 mt-1">Help others understand your team's purpose</p>
                                    </div>

                                    <!-- Team URL -->
                                    <div>
                                        <label for="team-url" class="block text-sm font-medium text-gray-700 mb-1">Team URL</label>
                                        <div class="flex">
                                            <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                                task.cm/team/
                                            </span>
                                            <input
                                                type="text"
                                                id="team-url"
                                                placeholder="your-team-name"
                                                class="flex-1 px-3 py-2 border border-gray-300 rounded-r-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                                                oninput="validateTeamUrl()"
                                            />
                                        </div>
                                        <p id="url-feedback" class="text-xs text-gray-500 mt-1">This will be your team's unique URL</p>
                                    </div>

                                    <!-- Team Type -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-3">Team Type</label>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <label class="relative cursor-pointer">
                                                <input type="radio" name="team-type" value="business" class="sr-only" checked onchange="updatePreview()">
                                                <div class="team-type-card border-2 border-orange-500 bg-orange-50 rounded-lg p-4 transition-all">
                                                    <div class="flex items-center gap-3">
                                                        <i data-lucide="briefcase" class="w-5 h-5 text-orange-600"></i>
                                                        <div>
                                                            <h3 class="font-medium text-gray-900">Business Team</h3>
                                                            <p class="text-sm text-gray-600">For companies and organizations</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                            <label class="relative cursor-pointer">
                                                <input type="radio" name="team-type" value="personal" class="sr-only" onchange="updatePreview()">
                                                <div class="team-type-card border-2 border-gray-200 bg-white rounded-lg p-4 transition-all hover:border-orange-300">
                                                    <div class="flex items-center gap-3">
                                                        <i data-lucide="users" class="w-5 h-5 text-gray-600"></i>
                                                        <div>
                                                            <h3 class="font-medium text-gray-900">Personal Team</h3>
                                                            <p class="text-sm text-gray-600">For friends and family</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Privacy Settings -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-3">Privacy</label>
                                        <div class="space-y-3">
                                            <label class="flex items-start gap-3 cursor-pointer">
                                                <input type="radio" name="privacy" value="private" class="mt-1 custom-checkbox" checked onchange="updatePreview()">
                                                <div>
                                                    <h4 class="font-medium text-gray-900">Private Team</h4>
                                                    <p class="text-sm text-gray-600">Only invited members can see and join this team</p>
                                                </div>
                                            </label>
                                            <label class="flex items-start gap-3 cursor-pointer">
                                                <input type="radio" name="privacy" value="public" class="mt-1 custom-checkbox" onchange="updatePreview()">
                                                <div>
                                                    <h4 class="font-medium text-gray-900">Public Team</h4>
                                                    <p class="text-sm text-gray-600">Anyone can discover and request to join this team</p>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Team Preview -->
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                    <i data-lucide="eye" class="w-5 h-5 text-orange-600"></i>
                                    Preview
                                </h3>

                                <div class="workspace-preview rounded-lg p-4 text-center">
                                    <div class="w-16 h-16 rounded-full bg-gray-200 mx-auto mb-3 flex items-center justify-center" id="preview-avatar">
                                        <i data-lucide="users" class="w-8 h-8 text-gray-400"></i>
                                    </div>
                                    <h4 class="font-semibold text-gray-900 mb-1" id="preview-name">Your Team Name</h4>
                                    <p class="text-sm text-gray-600 mb-3" id="preview-description">Team description will appear here</p>
                                    <div class="flex items-center justify-center gap-2 text-xs text-gray-500">
                                        <i data-lucide="lock" class="w-3 h-3" id="preview-privacy-icon"></i>
                                        <span id="preview-privacy">Private Team</span>
                                    </div>
                                    <div class="mt-3 text-xs text-gray-500" id="preview-url">task.cm/team/your-team-name</div>
                                </div>

                                <div class="mt-4 p-3 bg-orange-50 rounded-lg">
                                    <h5 class="font-medium text-orange-900 mb-2">What's included:</h5>
                                    <ul class="text-sm text-orange-800 space-y-1">
                                        <li class="flex items-center gap-2">
                                            <i data-lucide="check" class="w-3 h-3"></i>
                                            Unlimited projects
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <i data-lucide="check" class="w-3 h-3"></i>
                                            Team collaboration
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <i data-lucide="check" class="w-3 h-3"></i>
                                            Advanced permissions
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <i data-lucide="check" class="w-3 h-3"></i>
                                            Team analytics
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
                        <button onclick="goBack()" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors" disabled>
                            <i data-lucide="arrow-left" class="w-4 h-4"></i>
                            Back
                        </button>
                        <button onclick="nextStep()" class="flex items-center gap-2 px-6 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors">
                            Continue
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Invite Members -->
                <div id="step-2" class="step-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Invite Form -->
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-2">
                                    <i data-lucide="user-plus" class="w-5 h-5 text-orange-600"></i>
                                    Invite Team Members
                                </h2>

                                <!-- Bulk Invite -->
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Invite by Email</label>
                                    <div class="flex gap-2">
                                        <input
                                            type="email"
                                            id="invite-email"
                                            placeholder="Enter email address"
                                            class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                                        />
                                        <select id="invite-role" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">
                                            <option value="member">Member</option>
                                            <option value="admin">Admin</option>
                                            <option value="viewer">Viewer</option>
                                        </select>
                                        <button onclick="addInvite()" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 transition-colors">
                                            <i data-lucide="plus" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">You can also paste multiple emails separated by commas</p>
                                </div>

                                <!-- Bulk Email Input -->
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Bulk Invite</label>
                                    <textarea
                                        id="bulk-emails"
                                        rows="3"
                                        placeholder="Enter multiple emails separated by commas or new lines..."
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                                    ></textarea>
                                    <div class="flex justify-between items-center mt-2">
                                        <p class="text-xs text-gray-500">Separate emails with commas or new lines</p>
                                        <button onclick="processBulkEmails()" class="text-sm text-orange-600 hover:text-orange-700">Process Emails</button>
                                    </div>
                                </div>

                                <!-- Pending Invites -->
                                <div>
                                    <div class="flex items-center justify-between mb-4">
                                        <h3 class="font-medium text-gray-900">Pending Invites</h3>
                                        <span class="text-sm text-gray-500" id="invite-count">0 invites</span>
                                    </div>
                                    <div id="invites-list" class="space-y-2">
                                        <!-- Invites will be added here -->
                                    </div>
                                    <div id="no-invites" class="text-center py-8 text-gray-500">
                                        <i data-lucide="mail" class="w-8 h-8 mx-auto mb-2 text-gray-400"></i>
                                        <p>No invites added yet</p>
                                        <p class="text-sm">Add email addresses above to invite team members</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Role Permissions -->
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
                                <h3 class="font-medium text-gray-900 mb-4 flex items-center gap-2">
                                    <i data-lucide="shield" class="w-5 h-5 text-orange-600"></i>
                                    Role Permissions
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="role-badge role-admin mb-2">
                                            <i data-lucide="crown" class="w-3 h-3"></i>
                                            Admin
                                        </div>
                                        <ul class="text-sm text-gray-600 space-y-1">
                                            <li>• Full team management</li>
                                            <li>• Invite/remove members</li>
                                            <li>• Manage billing</li>
                                            <li>• All project permissions</li>
                                        </ul>
                                    </div>
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="role-badge role-member mb-2">
                                            <i data-lucide="user" class="w-3 h-3"></i>
                                            Member
                                        </div>
                                        <ul class="text-sm text-gray-600 space-y-1">
                                            <li>• Create projects</li>
                                            <li>• Manage assigned tasks</li>
                                            <li>• Collaborate on projects</li>
                                            <li>• View team analytics</li>
                                        </ul>
                                    </div>
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="role-badge role-viewer mb-2">
                                            <i data-lucide="eye" class="w-3 h-3"></i>
                                            Viewer
                                        </div>
                                        <ul class="text-sm text-gray-600 space-y-1">
                                            <li>• View projects</li>
                                            <li>• Comment on tasks</li>
                                            <li>• Read-only access</li>
                                            <li>• No editing permissions</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Invite Templates -->
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                    <i data-lucide="template" class="w-5 h-5 text-orange-600"></i>
                                    Quick Templates
                                </h3>

                                <div class="space-y-3">
                                    <button onclick="useTemplate('startup')" class="w-full text-left p-3 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors">
                                        <h4 class="font-medium text-gray-900">Startup Team</h4>
                                        <p class="text-sm text-gray-600">CEO, CTO, Developers, Designers</p>
                                    </button>
                                    <button onclick="useTemplate('marketing')" class="w-full text-left p-3 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors">
                                        <h4 class="font-medium text-gray-900">Marketing Team</h4>
                                        <p class="text-sm text-gray-600">Manager, Specialists, Analysts</p>
                                    </button>
                                    <button onclick="useTemplate('development')" class="w-full text-left p-3 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors">
                                        <h4 class="font-medium text-gray-900">Development Team</h4>
                                        <p class="text-sm text-gray-600">Lead, Developers, QA, DevOps</p>
                                    </button>
                                    <button onclick="useTemplate('agency')" class="w-full text-left p-3 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors">
                                        <h4 class="font-medium text-gray-900">Agency Team</h4>
                                        <p class="text-sm text-gray-600">Account Managers, Creatives</p>
                                    </button>
                                </div>

                                <div class="mt-6 p-3 bg-blue-50 rounded-lg">
                                    <h5 class="font-medium text-blue-900 mb-2">💡 Pro Tip</h5>
                                    <p class="text-sm text-blue-800">You can always invite more members later from your team settings.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
                        <button onclick="goBack()" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors">
                            <i data-lucide="arrow-left" class="w-4 h-4"></i>
                            Back
                        </button>
                        <button onclick="nextStep()" class="flex items-center gap-2 px-6 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors">
                            Continue
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 3: Settings & Plan -->
                <div id="step-3" class="step-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Settings -->
                        <div class="lg:col-span-2">
                            <!-- Plan Selection -->
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-2">
                                    <i data-lucide="credit-card" class="w-5 h-5 text-orange-600"></i>
                                    Choose Your Plan
                                </h2>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <!-- Free Plan -->
                                    <div class="pricing-card border-2 border-gray-200 rounded-lg p-6 cursor-pointer" onclick="selectPlan('free')">
                                        <div class="text-center">
                                            <h3 class="font-semibold text-gray-900 mb-2">Free</h3>
                                            <div class="text-3xl font-bold text-gray-900 mb-1">$0</div>
                                            <p class="text-sm text-gray-600 mb-4">per month</p>
                                            <ul class="text-sm text-gray-600 space-y-2 mb-6">
                                                <li>• Up to 5 team members</li>
                                                <li>• 3 projects</li>
                                                <li>• Basic features</li>
                                                <li>• Community support</li>
                                            </ul>
                                            <button class="w-full py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50">
                                                Current Plan
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Pro Plan -->
                                    <div class="pricing-card recommended border-2 border-orange-500 rounded-lg p-6 cursor-pointer" onclick="selectPlan('pro')">
                                        <div class="text-center">
                                            <h3 class="font-semibold text-gray-900 mb-2">Pro</h3>
                                            <div class="text-3xl font-bold text-gray-900 mb-1">$12</div>
                                            <p class="text-sm text-gray-600 mb-4">per member/month</p>
                                            <ul class="text-sm text-gray-600 space-y-2 mb-6">
                                                <li>• Unlimited team members</li>
                                                <li>• Unlimited projects</li>
                                                <li>• Advanced features</li>
                                                <li>• Priority support</li>
                                                <li>• Team analytics</li>
                                            </ul>
                                            <button class="w-full py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700">
                                                Start Free Trial
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Enterprise Plan -->
                                    <div class="pricing-card border-2 border-gray-200 rounded-lg p-6 cursor-pointer" onclick="selectPlan('enterprise')">
                                        <div class="text-center">
                                            <h3 class="font-semibold text-gray-900 mb-2">Enterprise</h3>
                                            <div class="text-3xl font-bold text-gray-900 mb-1">$25</div>
                                            <p class="text-sm text-gray-600 mb-4">per member/month</p>
                                            <ul class="text-sm text-gray-600 space-y-2 mb-6">
                                                <li>• Everything in Pro</li>
                                                <li>• Advanced security</li>
                                                <li>• Custom integrations</li>
                                                <li>• Dedicated support</li>
                                                <li>• SLA guarantee</li>
                                            </ul>
                                            <button class="w-full py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50">
                                                Contact Sales
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Team Settings -->
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                                <h3 class="font-medium text-gray-900 mb-4 flex items-center gap-2">
                                    <i data-lucide="settings" class="w-5 h-5 text-orange-600"></i>
                                    Team Settings
                                </h3>

                                <div class="space-y-6">
                                    <!-- Notifications -->
                                    <div>
                                        <h4 class="font-medium text-gray-900 mb-3">Notification Preferences</h4>
                                        <div class="space-y-3">
                                            <label class="flex items-center justify-between">
                                                <span class="text-sm text-gray-700">Email notifications for new tasks</span>
                                                <input type="checkbox" class="custom-checkbox" checked>
                                            </label>
                                            <label class="flex items-center justify-between">
                                                <span class="text-sm text-gray-700">Daily digest emails</span>
                                                <input type="checkbox" class="custom-checkbox" checked>
                                            </label>
                                            <label class="flex items-center justify-between">
                                                <span class="text-sm text-gray-700">Weekly team reports</span>
                                                <input type="checkbox" class="custom-checkbox">
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Project Defaults -->
                                    <div>
                                        <h4 class="font-medium text-gray-900 mb-3">Project Defaults</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Default Project Visibility</label>
                                                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">
                                                    <option>Team Members Only</option>
                                                    <option>Public to Organization</option>
                                                    <option>Private</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Default Task Assignment</label>
                                                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">
                                                    <option>Manual Assignment</option>
                                                    <option>Auto-assign to Creator</option>
                                                    <option>Round Robin</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Integrations -->
                                    <div>
                                        <h4 class="font-medium text-gray-900 mb-3">Integrations</h4>
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                            <button class="p-3 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors text-center">
                                                <i data-lucide="slack" class="w-6 h-6 mx-auto mb-1 text-gray-600"></i>
                                                <span class="text-xs text-gray-600">Slack</span>
                                            </button>
                                            <button class="p-3 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors text-center">
                                                <i data-lucide="github" class="w-6 h-6 mx-auto mb-1 text-gray-600"></i>
                                                <span class="text-xs text-gray-600">GitHub</span>
                                            </button>
                                            <button class="p-3 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors text-center">
                                                <i data-lucide="calendar" class="w-6 h-6 mx-auto mb-1 text-gray-600"></i>
                                                <span class="text-xs text-gray-600">Calendar</span>
                                            </button>
                                            <button class="p-3 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors text-center">
                                                <i data-lucide="plus" class="w-6 h-6 mx-auto mb-1 text-gray-600"></i>
                                                <span class="text-xs text-gray-600">More</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Summary -->
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                    <i data-lucide="check-circle" class="w-5 h-5 text-orange-600"></i>
                                    Team Summary
                                </h3>

                                <div class="space-y-4">
                                    <div>
                                        <h4 class="font-medium text-gray-900" id="summary-name">Team Name</h4>
                                        <p class="text-sm text-gray-600" id="summary-description">Team description</p>
                                    </div>

                                    <div class="border-t pt-4">
                                        <h5 class="font-medium text-gray-900 mb-2">Members</h5>
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-orange-600 text-white text-xs flex items-center justify-center">JD</div>
                                            <span class="text-sm text-gray-600">You (Admin)</span>
                                        </div>
                                        <p class="text-sm text-gray-500 mt-1" id="summary-invites">+ 0 pending invites</p>
                                    </div>

                                    <div class="border-t pt-4">
                                        <h5 class="font-medium text-gray-900 mb-2">Plan</h5>
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-600" id="summary-plan">Free Plan</span>
                                            <span class="text-sm font-medium text-gray-900" id="summary-price">$0/month</span>
                                        </div>
                                    </div>

                                    <div class="border-t pt-4">
                                        <h5 class="font-medium text-gray-900 mb-2">Features</h5>
                                        <ul class="text-sm text-gray-600 space-y-1" id="summary-features">
                                            <li>• Up to 5 team members</li>
                                            <li>• 3 projects</li>
                                            <li>• Basic features</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="mt-6 p-3 bg-green-50 rounded-lg">
                                    <h5 class="font-medium text-green-900 mb-2">🎉 Ready to Launch!</h5>
                                    <p class="text-sm text-green-800">Your team is ready to be created. Click "Create Team" to get started!</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
                        <button onclick="goBack()" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors">
                            <i data-lucide="arrow-left" class="w-4 h-4"></i>
                            Back
                        </button>
                        <button onclick="createTeam()" class="flex items-center gap-2 px-8 py-3 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors font-medium">
                            <i data-lucide="users" class="w-5 h-5"></i>
                            Create Team
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="success-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 modal-backdrop flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 w-full max-w-md mx-4 transform transition-all text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="check" class="w-8 h-8 text-green-600"></i>
            </div>
            <h2 class="text-xl font-semibold text-gray-900 mb-2">Team Created Successfully!</h2>
            <p class="text-gray-600 mb-6">Your team has been created and invitations have been sent to your team members.</p>

            <div class="flex gap-3">
                <button onclick="goToTeam()" class="flex-1 px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 transition-colors">
                    Go to Team
                </button>
                <button onclick="closeSuccessModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                    Stay Here
                </button>
            </div>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="notification" class="notification fixed top-4 right-4 bg-white border border-gray-200 rounded-lg shadow-lg p-4 max-w-sm z-50">
        <div class="flex items-start gap-3">
            <div id="notification-icon" class="w-5 h-5 text-green-600 mt-0.5">
                <i data-lucide="check-circle"></i>
            </div>
            <div class="flex-1">
                <h4 id="notification-title" class="font-medium text-gray-900">Success</h4>
                <p id="notification-message" class="text-sm text-gray-600 mt-1">Action completed successfully</p>
            </div>
            <button onclick="hideNotification()" class="text-gray-400 hover:text-gray-600">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    <script>
        // Team creation state
        let currentStep = 1;
        let teamData = {
            name: '',
            description: '',
            url: '',
            type: 'business',
            privacy: 'private',
            avatar: null,
            invites: [],
            plan: 'free',
            settings: {}
        };

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
            setupEventListeners();
            updatePreview();
        });

        function setupEventListeners() {
            // Team type radio buttons
            document.querySelectorAll('input[name="team-type"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    document.querySelectorAll('.team-type-card').forEach(card => {
                        card.classList.remove('border-orange-500', 'bg-orange-50');
                        card.classList.add('border-gray-200', 'bg-white');
                    });

                    this.closest('label').querySelector('.team-type-card').classList.remove('border-gray-200', 'bg-white');
                    this.closest('label').querySelector('.team-type-card').classList.add('border-orange-500', 'bg-orange-50');
                });
            });

            // Privacy radio buttons
            document.querySelectorAll('input[name="privacy"]').forEach(radio => {
                radio.addEventListener('change', updatePreview);
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('#userDropdownMenu') && !e.target.closest('svg[onclick="toggleUserDropdown()"]')) {
                    closeUserDropdown();
                }
            });

            // Auto-generate team URL from name
            document.getElementById('team-name').addEventListener('input', function() {
                const name = this.value.toLowerCase().replace(/[^a-z0-9]/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, '');
                document.getElementById('team-url').value = name;
                validateTeamUrl();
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

        // Step navigation functions
        function nextStep() {
            if (currentStep === 1) {
                if (!validateStep1()) return;
                saveStep1Data();
            } else if (currentStep === 2) {
                saveStep2Data();
            }

            if (currentStep < 3) {
                currentStep++;
                updateStepDisplay();
                updateStepIndicators();
            }
        }

        function goBack() {
            if (currentStep > 1) {
                currentStep--;
                updateStepDisplay();
                updateStepIndicators();
            }
        }

        function updateStepDisplay() {
            // Hide all steps
            document.querySelectorAll('.step-content').forEach(step => {
                step.classList.add('hidden');
            });

            // Show current step
            document.getElementById(`step-${currentStep}`).classList.remove('hidden');
            document.getElementById('current-step').textContent = currentStep;

            // Update summary if on step 3
            if (currentStep === 3) {
                updateSummary();
            }
        }

        function updateStepIndicators() {
            document.querySelectorAll('.step-indicator').forEach((indicator, index) => {
                const stepNumber = index + 1;
                indicator.classList.remove('active', 'completed');

                if (stepNumber < currentStep) {
                    indicator.classList.add('completed');
                } else if (stepNumber === currentStep) {
                    indicator.classList.add('active');
                }
            });

            document.querySelectorAll('.step-line').forEach((line, index) => {
                line.classList.remove('completed');
                if (index + 1 < currentStep) {
                    line.classList.add('completed');
                }
            });
        }

        // Step 1 functions
        function validateStep1() {
            const teamName = document.getElementById('team-name').value.trim();
            if (!teamName) {
                showNotification('Error', 'Please enter a team name', 'error');
                return false;
            }
            return true;
        }

        function saveStep1Data() {
            teamData.name = document.getElementById('team-name').value.trim();
            teamData.description = document.getElementById('team-description').value.trim();
            teamData.url = document.getElementById('team-url').value.trim();
            teamData.type = document.querySelector('input[name="team-type"]:checked').value;
            teamData.privacy = document.querySelector('input[name="privacy"]:checked').value;
        }

        function updatePreview() {
            const name = document.getElementById('team-name').value.trim() || 'Your Team Name';
            const description = document.getElementById('team-description').value.trim() || 'Team description will appear here';
            const url = document.getElementById('team-url').value.trim() || 'your-team-name';
            const privacy = document.querySelector('input[name="privacy"]:checked')?.value || 'private';

            document.getElementById('preview-name').textContent = name;
            document.getElementById('preview-description').textContent = description;
            document.getElementById('preview-url').textContent = `task.cm/team/${url}`;

            const privacyIcon = document.getElementById('preview-privacy-icon');
            const privacyText = document.getElementById('preview-privacy');

            if (privacy === 'public') {
                privacyIcon.setAttribute('data-lucide', 'globe');
                privacyText.textContent = 'Public Team';
            } else {
                privacyIcon.setAttribute('data-lucide', 'lock');
                privacyText.textContent = 'Private Team';
            }

            lucide.createIcons();
        }

        function handleAvatarUpload(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('avatar-preview');
                    const placeholder = document.getElementById('avatar-placeholder');
                    const previewAvatar = document.getElementById('preview-avatar');

                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');

                    // Update preview
                    previewAvatar.innerHTML = `<img src="${e.target.result}" class="w-full h-full rounded-full object-cover" alt="Team avatar">`;

                    teamData.avatar = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }

        function validateTeamUrl() {
            const url = document.getElementById('team-url').value.trim();
            const feedback = document.getElementById('url-feedback');

            if (url.length < 3) {
                feedback.textContent = 'URL must be at least 3 characters long';
                feedback.className = 'text-xs text-red-500 mt-1';
            } else if (!/^[a-z0-9-]+$/.test(url)) {
                feedback.textContent = 'URL can only contain lowercase letters, numbers, and hyphens';
                feedback.className = 'text-xs text-red-500 mt-1';
            } else {
                feedback.textContent = 'This URL is available';
                feedback.className = 'text-xs text-green-500 mt-1';
            }
        }

        // Step 2 functions
        function addInvite() {
            const email = document.getElementById('invite-email').value.trim();
            const role = document.getElementById('invite-role').value;

            if (!email) return;

            if (!isValidEmail(email)) {
                showNotification('Error', 'Please enter a valid email address', 'error');
                return;
            }

            if (teamData.invites.find(invite => invite.email === email)) {
                showNotification('Error', 'This email has already been invited', 'error');
                return;
            }

            teamData.invites.push({ email, role, status: 'pending' });
            document.getElementById('invite-email').value = '';
            renderInvites();
            updateInviteCount();
        }

        function processBulkEmails() {
            const bulkEmails = document.getElementById('bulk-emails').value.trim();
            if (!bulkEmails) return;

            const emails = bulkEmails.split(/[,\n]/).map(email => email.trim()).filter(email => email);
            const role = document.getElementById('invite-role').value;

            let added = 0;
            emails.forEach(email => {
                if (isValidEmail(email) && !teamData.invites.find(invite => invite.email === email)) {
                    teamData.invites.push({ email, role, status: 'pending' });
                    added++;
                }
            });

            document.getElementById('bulk-emails').value = '';
            renderInvites();
            updateInviteCount();

            if (added > 0) {
                showNotification('Success', `Added ${added} email${added > 1 ? 's' : ''} to invites`, 'success');
            }
        }

        function renderInvites() {
            const container = document.getElementById('invites-list');
            const noInvites = document.getElementById('no-invites');

            if (teamData.invites.length === 0) {
                container.innerHTML = '';
                noInvites.classList.remove('hidden');
                return;
            }

            noInvites.classList.add('hidden');
            container.innerHTML = teamData.invites.map((invite, index) => `
                <div class="member-invite flex items-center justify-between p-3 rounded-md">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center">
                            <i data-lucide="user" class="w-4 h-4 text-gray-600"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900">${invite.email}</h4>
                            <p class="text-sm text-gray-600">Pending invitation</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="role-badge role-${invite.role}">
                            <i data-lucide="${getRoleIcon(invite.role)}" class="w-3 h-3"></i>
                            ${invite.role.charAt(0).toUpperCase() + invite.role.slice(1)}
                        </span>
                        <button onclick="removeInvite(${index})" class="p-1 text-gray-400 hover:text-red-600 rounded">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            `).join('');

            lucide.createIcons();
        }

        function removeInvite(index) {
            teamData.invites.splice(index, 1);
            renderInvites();
            updateInviteCount();
        }

        function updateInviteCount() {
            const count = teamData.invites.length;
            document.getElementById('invite-count').textContent = `${count} invite${count !== 1 ? 's' : ''}`;
        }

        function useTemplate(templateType) {
            const templates = {
                startup: [
                    { email: 'ceo@company.com', role: 'admin' },
                    { email: 'cto@company.com', role: 'admin' },
                    { email: 'dev1@company.com', role: 'member' },
                    { email: 'designer@company.com', role: 'member' }
                ],
                marketing: [
                    { email: 'marketing.manager@company.com', role: 'admin' },
                    { email: 'specialist1@company.com', role: 'member' },
                    { email: 'analyst@company.com', role: 'member' }
                ],
                development: [
                    { email: 'tech.lead@company.com', role: 'admin' },
                    { email: 'developer1@company.com', role: 'member' },
                    { email: 'qa@company.com', role: 'member' },
                    { email: 'devops@company.com', role: 'member' }
                ],
                agency: [
                    { email: 'account.manager@agency.com', role: 'admin' },
                    { email: 'creative1@agency.com', role: 'member' },
                    { email: 'creative2@agency.com', role: 'member' }
                ]
            };

            const template = templates[templateType];
            if (template) {
                teamData.invites = [...teamData.invites, ...template.filter(invite =>
                    !teamData.invites.find(existing => existing.email === invite.email)
                )];
                renderInvites();
                updateInviteCount();
                showNotification('Success', `Added ${templateType} template members`, 'success');
            }
        }

        function saveStep2Data() {
            // Data is already saved in teamData.invites
        }

        // Step 3 functions
        function selectPlan(plan) {
            teamData.plan = plan;

            // Update UI
            document.querySelectorAll('.pricing-card').forEach(card => {
                card.classList.remove('border-orange-500');
                card.classList.add('border-gray-200');
            });

            event.currentTarget.classList.remove('border-gray-200');
            event.currentTarget.classList.add('border-orange-500');

            updateSummary();
        }

        function updateSummary() {
            document.getElementById('summary-name').textContent = teamData.name || 'Team Name';
            document.getElementById('summary-description').textContent = teamData.description || 'Team description';
            document.getElementById('summary-invites').textContent = `+ ${teamData.invites.length} pending invites`;

            const planInfo = {
                free: { name: 'Free Plan', price: '$0/month', features: ['• Up to 5 team members', '• 3 projects', '• Basic features'] },
                pro: { name: 'Pro Plan', price: '$12/member/month', features: ['• Unlimited team members', '• Unlimited projects', '• Advanced features', '• Priority support'] },
                enterprise: { name: 'Enterprise Plan', price: '$25/member/month', features: ['• Everything in Pro', '• Advanced security', '• Custom integrations', '• Dedicated support'] }
            };

            const plan = planInfo[teamData.plan];
            document.getElementById('summary-plan').textContent = plan.name;
            document.getElementById('summary-price').textContent = plan.price;
            document.getElementById('summary-features').innerHTML = plan.features.join('\n');
        }

        // Utility functions
        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function getRoleIcon(role) {
            const icons = {
                admin: 'crown',
                member: 'user',
                viewer: 'eye'
            };
            return icons[role] || 'user';
        }

        function saveDraft() {
            saveStep1Data();
            if (currentStep >= 2) saveStep2Data();

            localStorage.setItem('teamDraft', JSON.stringify(teamData));
            showNotification('Success', 'Draft saved successfully', 'success');
        }

        function previewTeam() {
            saveStep1Data();
            showNotification('Info', 'Team preview feature coming soon', 'info');
        }

        function createTeam() {
            // Simulate team creation
            showNotification('Success', 'Creating your team...', 'success');

            setTimeout(() => {
                document.getElementById('success-modal').classList.remove('hidden');
            }, 1500);
        }

        function goToTeam() {
            // Redirect to team dashboard
            window.location.href = '/team/dashboard';
        }

        function closeSuccessModal() {
            document.getElementById('success-modal').classList.add('hidden');
        }

        function showNotification(title, message, type = 'success') {
            const notification = document.getElementById('notification');
            const icon = document.getElementById('notification-icon');
            const titleEl = document.getElementById('notification-title');
            const messageEl = document.getElementById('notification-message');

            titleEl.textContent = title;
            messageEl.textContent = message;

            // Update icon based on type
            const icons = {
                success: 'check-circle',
                error: 'alert-circle',
                info: 'info'
            };

            const colors = {
                success: 'text-green-600',
                error: 'text-red-600',
                info: 'text-blue-600'
            };

            icon.className = `w-5 h-5 mt-0.5 ${colors[type]}`;
            icon.innerHTML = `<i data-lucide="${icons[type]}"></i>`;

            notification.classList.add('show');
            lucide.createIcons();

            setTimeout(() => {
                hideNotification();
            }, 5000);
        }

        function hideNotification() {
            document.getElementById('notification').classList.remove('show');
        }
    </script>
</body>
</html>


