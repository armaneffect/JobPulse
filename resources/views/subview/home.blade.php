@extends('main')

@section('header')

@include('subview.header')

@endsection

@section('content')

     <main>
            <!-- Hero Section -->
            <section class="bg-[#26472b] Hero py-20 md:py-28">
                <div class="container mx-auto px-4 text-center relative z-10">
                    <h1 class="text-4xl md:text-6xl font-bold text-shadow-md text-white mb-4 leading-10 ">Find Your Next Career Here <br> Our Open Positions</h1>
                    <p class="text-lg md:text-xl text-shadow-md text-white font-bold  max-w-3xl mx-auto mb-8">
                        Search through thousands of open positions and find the perfect role for you. Your next career move starts here.
                    </p>
                    <!-- Search Form -->
                    <form action="" method="GET" class="max-w-4xl mx-auto  bg-white p-4 rounded-lg shadow-lg flex flex-col md:flex-row items-center gap-3">
                        <div class="flex-grow w-full flex items-center border border-gray-200 rounded-lg p-2">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 mr-2"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 15h1.5a2.5 2.5 0 0 1 0 5H4"/><path d="M18 15h1.5a2.5 2.5 0 0 0 0 5H18"/><line x1="12" x2="12" y1="9" y2="15"/><line x1="9" x2="15" y1="12" y2="12"/></svg>
                        <input type="text" name="keyword" value="{{request('keyword')}}"  placeholder="Job title, keywords, or company" class="w-full border-0 outline-none">
                        </div>
                        <div class="flex-grow w-full flex items-center border border-gray-200 rounded-lg p-2">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 mr-2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>

                            <select name="location" id="" class="border-0 focus:outline-none bg-transparent w-full">
                                <option  value="non" disabled selected>Select Location</option>
                                <option {{request('location') == 'all' ? 'selected' : ''}} value="all">All </option>
                                <option {{request('location') == 'dh' ? 'selected' : ''}} value="dh">Dhaka</option>
                                <option {{request('location') == 'ct' ? 'selected' : ''}} value="ct">Chittagong</option>
                                <option {{request('location') == 'kh' ? 'selected' : ''}} value="kh">Khulna</option>
                                <option {{request('location') == 'rs' ? 'selected' : ''}} value="rs">Rajshahi</option>
                                <option {{request('location') == 'br' ? 'selected' : ''}} value="br">Barisal</option>
                                <option {{request('location') == 'ra' ? 'selected' : ''}} value="ra">Rangpur</option>
                                <option {{request('location') == 'sy' ? 'selected' : ''}} value="sy">Sylhet</option>
                                <option {{request('location') == 'my' ? 'selected' : ''}} value="my">Mymensingh</option>
                                <option {{request('location') == 'ot' ? 'selected' : ''}} value="ot">Other</option>
                            </select>
                        </div>
                        <div class="flex-grow w-full flex items-center border border-gray-200 rounded-lg p-2">
                               <i class="fa-solid fa-bag-shopping text-gray-400"></i>
                            <select name="job_type" id="" class="border-0 focus:outline-none bg-transparent w-full">
                                <option value="5" disabled selected>Job Type</option>
                                <option {{request('job_type') == 'all' ? 'selected' : ''}} value="all">All Types</option>
                                <option {{request('job_type') == 'full_time' ? 'selected' : ''}} value="full_time">Full Time</option>
                                <option {{request('job_type') == 'part_time' ? 'selected' : ''}} value="part_time">Part Time</option>
                                <option {{request('job_type') == 'on_site' ? 'selected' : ''}} value="on_site">On Site</option>
                                <option {{request('job_type') == 'remote' ? 'selected' : ''}} value="remote">Remote</option>
                                <option {{request('job_type') == 'freelance' ? 'selected' : ''}} value="freelance">Freelance</option>
                                <option {{request('job_type') == 'internship' ? 'selected' : ''}} value="internship">Internship</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full md:w-auto bg-indigo-600 text-white font-semibold px-8 py-3 rounded-lg hover:bg-indigo-700 transition-colors duration-300 shadow-md flex-shrink-0">Search</button>
                    </form>
                </div>
            </section>

            <!-- Featured Jobs Section -->
            <section class="py-16 bg-white">
                <div class="container mx-auto px-4">
                    <h2 class="text-3xl font-bold text-center mb-2">Featured Jobs</h2>
                    <p class="text-center text-gray-600 mb-10">Explore some of the best job opportunities available right now.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {{-- Placeholder for Loop --}}
                        @foreach ($jobPosts as $jobPost)

                           <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                            <div class="flex items-start mb-4">
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mr-4">
                                    {{-- Placeholder for company logo --}}
                                    <img src="{{ $jobPost->companie->logo ? asset($jobPost->companie->logo) : 'https://placehold.co/48x48/e2e8f0/64748b?text='.substr($jobPost->companie->name, 0, 1) }}" alt="Company Logo" class="rounded-full">
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">{{ $jobPost->title }}</h3>
                                    <p class="text-gray-600">{{ $jobPost->companie->name }}</p>
                                </div>
                            </div>
                            <p class="text-gray-700 mb-4 line-clamp-3 " style="white-space: normal;">{{ $jobPost->description }}</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach ($jobPost->requireds as $requirement)
                                    <span class="bg-indigo-100 text-indigo-700 text-sm font-medium px-3 py-1 rounded-full">{{ $requirement->name }}</span>
                                @endforeach
                            </div>
                            <div class="flex justify-between items-center text-gray-600">
                                <span class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                  {{$jobPost->location_name}} , Bangladesh
                                </span>
                                <span class="font-semibold text-indigo-600">৳ {{ $jobPost->min_salary }} - ৳ {{ $jobPost->max_salary }}</span>
                            </div>
                        </div>

                        @endforeach
                        {{-- End Placeholder for Loop --}}

                    </div>

                    <div class="text-center mt-12">
                        <a href="#" class="bg-white text-indigo-600 border border-indigo-600 font-semibold px-6 py-3 rounded-lg hover:bg-indigo-50 transition-colors duration-300">Browse All Jobs</a>
                    </div>
                </div>
            </section>

             <!-- Job Categories Section -->
            <section class="py-16 bg-gray-50">
                <div class="container mx-auto px-4">
                    <h2 class="text-3xl font-bold text-center mb-2">Explore by Category</h2>
                    <p class="text-center text-gray-600 mb-10">Find jobs in the category that matches your skills and passion.</p>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                        @php
                            $categories = [
                                ['name' => 'Technology', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>'],
                                ['name' => 'Marketing', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 12c-2.39 0-4.35 1.96-4.35 4.35 0 .68.16 1.32.44 1.91.28.59.67 1.13 1.15 1.59s1.08.82 1.76 1.03c.68.21 1.4.32 2.15.32s1.47-.11 2.15-.32c.68-.21 1.28-.57 1.76-1.03s.87-1 1.15-1.59c.28-.59.44-1.23.44-1.91 0-2.39-1.96-4.35-4.35-4.35z"/><path d="M12 2a10 10 0 1 0 10 10"/></svg>'],
                                ['name' => 'Design', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>'],
                                ['name' => 'Sales', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>'],
                                ['name' => 'Finance', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 6h-4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2z"/><path d="M11 6H7a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2z"/><path d="M3 6H1v12a2 2 0 0 0 2 2h2"/></svg>'],
                                ['name' => 'Healthcare', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l-2.29 4.69L4.5 7.5l4.5 4.14L7.71 18l4.29-2.29L16.29 18l-1.29-6.36L19.5 7.5l-5.21-.81L12 2z"/></svg>'],
                            ];
                        @endphp

                        @foreach ($categories as $category)
                        <div class="bg-white border border-gray-200 rounded-lg p-6 text-center hover:shadow-lg hover:border-indigo-300 hover:text-indigo-600 transition-all duration-300 group cursor-pointer">
                            <div class="flex justify-center mb-3 text-indigo-500 group-hover:text-indigo-600 transition-colors">
                                {!! $category['icon'] !!}
                            </div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-indigo-600 transition-colors">{{ $category['name'] }}</h4>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </main>

        {{-- Footer --}}
        @include('subview.footer')

@endsection