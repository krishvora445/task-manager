<div class="navbar bg-base-100 shadow-md rounded-b-lg mb-8">

    <div class="navbar-start">
        <div class="dropdown">
            <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                </svg>
            </div>
            <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-base-100 rounded-box w-52">
                <li><a href="/">Dashboard</a></li>
                <li><a>My Projects</a></li>
                <li><a>Tasks</a></li>
            </ul>
        </div>
        <a href="/" class="btn btn-ghost text-xl font-bold">🚀 TaskManager</a>
    </div>

    <div class="navbar-center hidden lg:flex">
        <ul class="menu menu-horizontal px-1 font-medium">
            <li><a href="/">Dashboard</a></li>
            <li><a>My Projects</a></li>
            <li><a>Tasks</a></li>
        </ul>
    </div>

    <div class="navbar-end gap-2">
        <a class="btn btn-primary btn-sm hidden sm:inline-flex">New Project</a>

        <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                <div class="w-10 rounded-full border border-base-300">
                    <img alt="User Avatar" src="https://ui-avatars.com/api/?name=Krish+Vora&background=random" />
                </div>
            </div>
            <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-base-100 rounded-box w-52">
                <li>
                    <a class="justify-between">
                        Profile
                        <span class="badge badge-accent">New</span>
                    </a>
                </li>
                <li><a>Settings</a></li>
                <li><a class="text-error">Logout</a></li>
            </ul>
        </div>
    </div>

</div>
