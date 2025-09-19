<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Todo List</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f9fc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }
        h1 {
            color: #007bff;
        }
        .input-container {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        input[type="text"], input[type="date"] {
            flex: 1;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            background: #f1f1f1;
            padding: 10px;
            margin: 5px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 4px;
        }
        .date-badge {
            background: #ffcc00;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        .remove-btn {
            background: red;
            color: white;
            border: none;
            padding: 5px 8px;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><span class="icon">✅</span> My Todo-s</h1>
        <div class="input-container">
            <input type="text" id="todo-input" placeholder="Add new ..">
            <input type="date" id="todo-date">
            <button id="add-btn">Add</button>
        </div>
        <ul id="todo-list"></ul>
    </div>
    <script>
        document.getElementById("add-btn").addEventListener("click", function() {
            const todoInput = document.getElementById("todo-input");
            const todoDate = document.getElementById("todo-date");
            const todoList = document.getElementById("todo-list");

            if (todoInput.value.trim() === "") return;

            const li = document.createElement("li");
            li.innerHTML = `<input type='checkbox'> ${todoInput.value} ` +
                (todoDate.value ? `<span class='date-badge'>📅 ${new Date(todoDate.value).toDateString()}</span>` : "") +
                " <button class='remove-btn'>X</button>";

            todoList.appendChild(li);

            li.querySelector(".remove-btn").addEventListener("click", function() {
                li.remove();
            });

            todoInput.value = "";
            todoDate.value = "";
        });
    </script>
</body>
</html>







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
        <div class="w-64 border-r border-gray-200 flex flex-col bg-white    ">
            <div class="p-3 flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-amber-600 flex items-center justify-center text-white">
                    <img src="img/avatar.jpg" alt="Profile">
                </div>
                <span class="font-medium">Jeffrey</span>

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
                            Settings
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
                            <span class="text-xs text-white">3</span>
                        </div>
                    </li>
         {{-- /all task  button --}}



                    <li class="px-3 py-1 hover:bg-gray-200 rounded ">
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
                            <span class="text-xs text-gray-500">1</span>
                        </div>
                    </li>
                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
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
                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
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
                    <li class="px-3 py-1 hover:bg-gray-200 rounded">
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

                <div>
                    <p class="text-sm text-gray-700 mb-3">1 project</p>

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
