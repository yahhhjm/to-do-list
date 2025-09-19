<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Task.cm | Setting</title>
       <!-- Favicons -->
  <link href="img/fcon.png" rel="icon">
</head>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#f97316', // orange-500
                            foreground: '#ffffff',
                        },
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50">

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
                        <a href="#">Settings</a>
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

        </div>
    </li>
    {{-- /Dashboard --}}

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

    <!-- Main Content -->
    <div class="ml-64 p-8" x-data="{ activeTab: 'profile', isEditing: false }">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
                <button
                    @click="isEditing = !isEditing"
                    class="px-4 py-2 rounded-md text-sm font-medium transition-colors"
                    :class="isEditing ? 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' : 'bg-orange-600 text-white hover:bg-orange-700'"
                >
                    <span x-show="!isEditing">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        Edit Profile
                    </span>
                    <span x-show="isEditing" x-cloak>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        Cancel
                    </span>
                </button>
            </div>

            <!-- Tabs -->
            <div class="mb-8 border-b border-gray-200">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <button
                        @click="activeTab = 'profile'"
                        :class="activeTab === 'profile' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                    >
                        Profile Information
                    </button>
                    <button
                        @click="activeTab = 'account'"
                        :class="activeTab === 'account' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                    >
                        Account Settings
                    </button>
                    <button
                        @click="activeTab = 'notifications'"
                        :class="activeTab === 'notifications' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                    >
                        Notifications
                    </button>
                </nav>
            </div>

              <!-- Display Success Message -->
              @if (session('status') === 'password-updated')
              <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                  <strong>Password Updated!</strong> {{ session('message') }}
              </div>
          @endif

          <!-- Display Error Messages -->
          @if ($errors->any())
          <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif


            <!-- Profile Tab -->
            <div x-show="activeTab === 'profile'">
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Profile Information</h3>
                        <p class="mt-1 text-sm text-gray-500">Update your personal information and how others see you on the platform.</p>
                    </div>



                    <!-- View Mode -->
                    <div x-show="!isEditing" class="p-6">
                        <div class="flex flex-col md:flex-row gap-8">

                            <!-- Profile Picture -->
                            <div class="flex-shrink-0">
                                <div class="relative">
                                    <div class="w-32 h-32 rounded-full overflow-hidden bg-gray-100 border border-gray-200">
                                        <img
                                        id="profile-preview"
                                        src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('img/avatar.jpg') }}"
                                        alt="{{ $user->name }}"
                                        class="w-full h-full object-cover"
                                        >
                                    </div>
                                </div>
                            </div>

                            <script>
                               document.addEventListener("DOMContentLoaded", function () {
                                const input = document.getElementById('profile_picture');
                                const preview = document.getElementById('profile-preview');

                                input.addEventListener('change', function () {
                                    if (input.files && input.files[0]) {
                                        const reader = new FileReader();
                                        reader.onload = function (e) {
                                            preview.src = e.target.result; // Set preview to new image
                                        };
                                        reader.readAsDataURL(input.files[0]);
                                    }
                                });
                            });

                            </script>

                            <!-- Profile Details -->
                            <div class="flex-1 space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <h4 class="text-xs font-medium text-gray-500 uppercase tracking-wider">Name</h4>
                                        <p class="mt-1 text-sm text-gray-900">{{ $user->name }}</p>
                                    </div>

                                    <div>
                                        <h4 class="text-xs font-medium text-gray-500 uppercase tracking-wider">Email</h4>
                                        <p class="mt-1 text-sm text-gray-900">{{ $user->email }}</p>
                                    </div>

                                    <div class="md:col-span-2">
                                        <h4 class="text-xs font-medium text-gray-500 uppercase tracking-wider">Bio</h4>
                                        <p class="mt-1 text-sm text-gray-900">{{ $user->bio ?? 'No bio provided yet.' }}</p>
                                    </div>
                                </div>

                                <div class="pt-6 border-t border-gray-200">
                                    <h4 class="text-sm font-medium text-gray-900">Social Profiles</h4>

                                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 mr-2" viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
                                            <a href="{{ $user->twitter_url ?? '#' }}" class="text-sm text-blue-600 hover:underline">
                                                {{ $user->twitter_url ?? 'Not connected' }}
                                            </a>
                                        </div>

                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 mr-2" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                                            <a href="{{ $user->github_url ?? '#' }}" class="text-sm text-blue-600 hover:underline">
                                                {{ $user->github_url ?? 'Not connected' }}
                                            </a>
                                        </div>

                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 mr-2" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                            <a href="{{ $user->linkedin_url ?? '#' }}" class="text-sm text-blue-600 hover:underline">
                                                {{ $user->linkedin_url ?? 'Not connected' }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Mode -->
                    <div x-show="isEditing" x-cloak class="p-6">
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="flex flex-col md:flex-row gap-8">
                                <!-- Profile Picture Upload -->
                                <div class="flex-shrink-0">
                                    <div class="relative group">
                                        <div class="w-32 h-32 rounded-full overflow-hidden bg-gray-100 border border-gray-200">
                                            <img
                                            id="profile-preview"
                                            src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('img/avatar.jpg') }}"
                                            alt="{{ $user->name }}"
                                            class="w-full h-full object-cover"
                                            >
                                        </div>
                                        <label for="profile_picture" class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 text-white rounded-full opacity-0 group-hover:opacity-100 cursor-pointer transition-opacity">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                        </label>
                                        <input type="file" id="profile_picture" name="profile_picture" class="hidden" accept="image/*" onchange="previewImage()">
                                    </div>
                                    <p class="mt-2 text-xs text-gray-500 text-center ">Click to upload a new photo</p>
                                    <div class="flex flex-col items-center mt-2">
                                        {{-- <button
                                        type="button"
                                        onclick="deleteProfilePicture({{ $user->id }})"
                                        class="bg-red-600 text-white text-xs font-semibold px-2 py-1 rounded-md border-2 border-red-800
                                               hover:bg-red-700 hover:border-red-900 transition-all"
                                    >
                                        Delete
                                    </button> --}}
                                    </div>

                                    {{-- <script>
                                        function deleteProfilePicture(userId) {
                                            if (!confirm("Are you sure you want to delete your profile picture?")) {
                                                return;
                                            }

                                            fetch(`/delete-profile-picture/${userId}`, {
                                                method: 'DELETE',
                                                headers: {
                                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                                }
                                            })
                                            .then(response => response.json())
                                            .then(data => {
                                                if (data.success) {
                                                    document.getElementById('profile-preview').src = "{{ asset('img/avatar.jpg') }}"; // Reset to default
                                                    alert("Profile picture deleted successfully!");
                                                } else {
                                                    alert("Failed to delete profile picture.");
                                                }
                                            })
                                            .catch(error => console.error('Error:', error));
                                        }
                                    </script> --}}


                                </div>



                                <!-- Profile Form Fields -->
                                <div class="flex-1 space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                            <input
                                                type="text"
                                                id="name"
                                                name="name"
                                                value="{{ $user->name }}"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
                                                required
                                            >
                                            @error('name')
                                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                            <input
                                                type="email"
                                                id="email"
                                                name="email"
                                                value="{{ $user->email }}"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
                                                required
                                            >
                                            @error('email')
                                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="md:col-span-2">
                                            <label for="bio" class="block text-sm font-medium text-gray-700">Bio</label>
                                            <textarea
                                                id="bio"
                                                name="bio"
                                                rows="3"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
                                            >{{ $user->bio ?? '' }}</textarea>
                                            <p class="mt-1 text-xs text-gray-500">Brief description for your profile. URLs are hyperlinked.</p>
                                        </div>
                                    </div>

                                    <div class="pt-6 border-t border-gray-200">
                                        <h4 class="text-sm font-medium text-gray-900">Social Profiles</h4>

                                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label for="twitter_url" class="block text-sm font-medium text-gray-700">Twitter URL</label>
                                                <div class="mt-1 flex rounded-md shadow-sm">
                                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
                                                    </span>
                                                    <input
                                                        type="url"
                                                        id="twitter_url"
                                                        name="twitter_url"
                                                        value="{{ $user->twitter_url ?? '' }}"
                                                        class="flex-1 block w-full rounded-none rounded-r-md border-gray-300 focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
                                                        placeholder="https://twitter.com/username"
                                                    >
                                                </div>
                                            </div>

                                            <div>
                                                <label for="github_url" class="block text-sm font-medium text-gray-700">GitHub URL</label>
                                                <div class="mt-1 flex rounded-md shadow-sm">
                                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                                                    </span>
                                                    <input
                                                        type="url"
                                                        id="github_url"
                                                        name="github_url"
                                                        value="{{ $user->github_url ?? '' }}"
                                                        class="flex-1 block w-full rounded-none rounded-r-md border-gray-300 focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
                                                        placeholder="https://github.com/username"
                                                    >
                                                </div>
                                            </div>

                                            <div>
                                                <label for="linkedin_url" class="block text-sm font-medium text-gray-700">LinkedIn URL</label>
                                                <div class="mt-1 flex rounded-md shadow-sm">
                                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                                    </span>
                                                    <input
                                                        type="url"
                                                        id="linkedin_url"
                                                        name="linkedin_url"
                                                        value="{{ $user->linkedin_url ?? '' }}"
                                                        class="flex-1 block w-full rounded-none rounded-r-md border-gray-300 focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
                                                        placeholder="https://linkedin.com/in/username"
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="pt-5 flex justify-end">
                                        <button
                                            type="button"
                                            @click="isEditing = false"
                                            class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 mr-3"
                                        >
                                            Cancel
                                        </button>
                                        <button
                                            type="submit"
                                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500"
                                        >
                                            Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Account Tab -->
            <div x-show="activeTab === 'account'" x-cloak>
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Account Settings</h3>
                        <p class="mt-1 text-sm text-gray-500">Manage your account security and preferences.</p>
                    </div>

                    <div class="p-6">
                        <form action="{{ route('account.update-password') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="space-y-6">

                                 <div>
                                    <h4 class="text-sm font-medium text-gray-900">Change Password</h4>
                                    <p class="mt-1 text-sm text-gray-500">Update your password to keep your account secure.</p>

                                    <div class="mt-4 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                                        <div class="sm:col-span-2">
                                            <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
                                            <input
                                                type="password"
                                                id="current_password"
                                                name="current_password"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
                                                required
                                                :disabled="!isEditing"
                                            >
                                        </div>

                                        <div>
                                            <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
                                            <input
                                                type="password"
                                                id="password"
                                                name="password"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
                                                required
                                                :disabled="!isEditing"
                                            >
                                        </div>

                                        <div>
                                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                                            <input
                                                type="password"
                                                id="password_confirmation"
                                                name="password_confirmation"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
                                                required
                                                :disabled="!isEditing"
                                            >
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-5 border-t border-gray-200">
                                    <h4 class="text-sm font-medium text-gray-900">Two-Factor Authentication</h4>
                                    <p class="mt-1 text-sm text-gray-500">Add an extra layer of security to your account.</p>

                                    <div class="mt-4">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">Enable Two-Factor Authentication</p>
                                                <p class="text-sm text-gray-500">Protect your account with an additional security layer.</p>
                                            </div>
                                            <button
                                                type="button"
                                                class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 bg-gray-200"
                                                :class="isEditing ? 'cursor-pointer' : 'opacity-50 cursor-not-allowed'"
                                                :disabled="!isEditing"
                                            >
                                                <span class="sr-only">Enable two-factor authentication</span>
                                                <span
                                                    aria-hidden="true"
                                                    class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200 translate-x-0"
                                                ></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-5 flex justify-end">
                                    <button
                                        type="submit"
                                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500"
                                        :disabled="!isEditing"
                                        :class="!isEditing ? 'opacity-50 cursor-not-allowed' : ''"
                                    >
                                        Update Password
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="mt-10 pt-6 border-t border-gray-200">
                            <h4 class="text-sm font-medium text-gray-900 text-red-600">Danger Zone</h4>

                            <div class="mt-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Delete Account</p>
                                        <p class="text-sm text-gray-500">Permanently delete your account and all of your data.</p>
                                    </div>
                                         <!-- delete account -->
                                    <form id="delete-account-form" action="{{ route('account.delete') }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="button"
                                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                            :disabled="!isEditing"
                                            :class="!isEditing ? 'opacity-50 cursor-not-allowed' : ''"
                                            onclick="confirmDelete()"
                                        >
                                            Delete Account
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications Tab -->
            <div x-show="activeTab === 'notifications'" x-cloak>
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Notification Settings</h3>
                        <p class="mt-1 text-sm text-gray-500">Manage how you receive notifications from the platform.</p>
                    </div>

                    <div class="p-6">
                        <form action="{{ route('notifications.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="space-y-6">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Email Notifications</h4>
                                    <p class="mt-1 text-sm text-gray-500">Choose what types of email notifications you'd like to receive.</p>

                                    <div class="mt-4 space-y-4">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">Task Reminders</p>
                                                <p class="text-sm text-gray-500">Receive reminders about upcoming tasks and deadlines.</p>
                                            </div>
                                            <button
                                                type="button"
                                                class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 bg-orange-600"
                                                :class="isEditing ? 'cursor-pointer' : 'opacity-50 cursor-not-allowed'"
                                                :disabled="!isEditing"
                                            >
                                                <span class="sr-only">Enable task reminders</span>
                                                <span
                                                    aria-hidden="true"
                                                    class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200 translate-x-5"
                                                ></span>
                                            </button>
                                        </div>

                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">Team Updates</p>
                                                <p class="text-sm text-gray-500">Receive updates about your team's activity.</p>
                                            </div>
                                            <button
                                                type="button"
                                                class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 bg-orange-600"
                                                :class="isEditing ? 'cursor-pointer' : 'opacity-50 cursor-not-allowed'"
                                                :disabled="!isEditing"
                                            >
                                                <span class="sr-only">Enable team updates</span>
                                                <span
                                                    aria-hidden="true"
                                                    class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200 translate-x-5"
                                                ></span>
                                            </button>
                                        </div>

                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">System Notifications</p>
                                                <p class="text-sm text-gray-500">Receive important system notifications and updates.</p>
                                            </div>
                                            <button
                                                type="button"
                                                class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 bg-orange-600"
                                                :class="isEditing ? 'cursor-pointer' : 'opacity-50 cursor-not-allowed'"
                                                :disabled="!isEditing"
                                            >
                                                <span class="sr-only">Enable system notifications</span>
                                                <span
                                                    aria-hidden="true"
                                                    class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200 translate-x-5"
                                                ></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-5 flex justify-end">
                                    <button
                                        type="submit"
                                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500"
                                        :disabled="!isEditing"
                                        :class="!isEditing ? 'opacity-50 cursor-not-allowed' : ''"
                                    >
                                        Save Preferences
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Image Preview Script -->
    <script>
        function previewImage() {
            const file = document.getElementById('profile_picture').files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profile-preview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }

        function confirmDelete() {
            if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
                // Submit form for account deletion
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("account.delete") }}';

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';

                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';

                form.appendChild(csrfToken);
                form.appendChild(method);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>

