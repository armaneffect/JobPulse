@extends('main')

@section('header')
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto flex justify-between items-center py-6 px-4 sm:px-6 lg:px-8">
            {{-- back button --}}
            <a href="/" class="text-indigo-600 hover:text-indigo-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block mr-2" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Home
            </a>
            {{-- page title --}}

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">Logout</button>
            </form>
        </div>
    </header>
@endsection

@section('content')
    <main class="bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
            <!-- Heading -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900">
                    Welcome to your Dashboard
                </h2>
                <p class="mt-2 text-gray-600">
                    Here you can manage your job postings, view applications, and more.
                </p>
            </div>

            <!-- Stats Section -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M3 7h18M3 12h18M3 17h18" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Job Posts</p>
                            <p class="text-lg font-semibold text-gray-900">24</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Applications</p>
                            <p class="text-lg font-semibold text-gray-900">150</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M12 8v4l3 3" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Interviews</p>
                            <p class="text-lg font-semibold text-gray-900">12</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M20 13V9a7 7 0 10-14 0v4a2 2 0 01-2 2h18a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Messages</p>
                            <p class="text-lg font-semibold text-gray-900">5</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Recent Activity</h3>
                <ul class="space-y-3">
                    <li class="flex justify-between items-center">
                        <span class="text-gray-600">New application for <b>Frontend Developer</b></span>
                        <span class="text-sm text-gray-400">2 hours ago</span>
                    </li>
                    <li class="flex justify-between items-center">
                        <span class="text-gray-600">Interview scheduled with <b>Jane Doe</b></span>
                        <span class="text-sm text-gray-400">Yesterday</span>
                    </li>
                    <li class="flex justify-between items-center">
                        <span class="text-gray-600">Job post <b>Backend Developer</b> updated</span>
                        <span class="text-sm text-gray-400">3 days ago</span>
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-2xl shadow p-6 mt-10">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Your Company</h3>
                @if (Auth::user()->Companie)
                   <div class="flex justify-between items-start">
                     <div class="flex items-center space-x-6">
                        <img src="{{ Auth::user()->Companie->logo ? asset('storage/' . Auth::user()->Companie->logo) : 'https://placehold.co/50x50?text=' . substr(Auth::user()->Companie->name, 0, 1) }}" 
                            alt="Company Logo" class="w-24 h-24 object-cover rounded-lg border">
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900">{{ Auth::user()->Companie->name }}</h4>
                            <p class="text-gray-600">{{ Auth::user()->Companie->email }}</p>
                            <p class="text-gray-600">{{ Auth::user()->Companie->phone }}</p>
                            <p class="text-gray-600">{{ Auth::user()->Companie->website }}</p>
                            <p class="mt-2 text-gray-700">{{ Auth::user()->Companie->description }}</p>
                        </div>
                    </div>
                    <div>
                        <button class="mt-4 inline-block  bg-indigo-600 text-white font-semibold px-5 py-2.5 rounded-lg shadow-md hover:bg-indigo-700 transition-all duration-300">Create Job Post</button>
                    </div>
                   </div>
                @else
                    <p class="text-gray-600">You don't have a company profile yet.</p>
                    <button href="#"
                        class="mt-4 inline-block createcompany bg-indigo-600 text-white font-semibold px-5 py-2.5 rounded-lg shadow-md hover:bg-indigo-700 transition-all duration-300">Create
                        Company Profile</button>
                @endif
            </div>

            <div>
                <div
                    class="max-w-4xl mx-auto createcompanyview bg-white shadow-lg absolute top-10 right-1/2 transform hidden translate-x-1/2 rounded-2xl p-8 mt-10">
                    <button class="absolute right-4 top-3 cancel cursor-pointer"><i class="fa-solid fa-xmark"></i></button>
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Create Company</h2>

                    <form action="{{ route('company.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Grid 2 Column -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Company Name -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Company Name</label>
                                <input type="text" name="name" placeholder="Enter company name"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                                    required>
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Email</label>
                                <input type="email" name="email" placeholder="Enter company email"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                                    required>
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Phone</label>
                                <input type="text" name="phone" placeholder="Enter phone number"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                            </div>

                            <!-- Website -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Website</label>
                                <input type="url" name="website" placeholder="https://example.com"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                            </div>

                            <!-- Location -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Location</label>
                                <input type="text" name="location" placeholder="Company location"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                            </div>

                            <!-- Logo -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Company Logo</label>
                                <input type="file" name="logo"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-gray-50 focus:outline-none">
                            </div>
                        </div>

                        <!-- Description (Full Width) -->
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea name="description" rows="3" placeholder="Write company description"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center">
                            <button type="submit"
                                class="w-full bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                                Create Company
                            </button>
                        </div>
                    </form>
                </div>



            </div>

        </div>
    </main>
@endsection
