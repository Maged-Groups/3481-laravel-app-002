@extends('layout.app')
@section('page-content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-4 sm:mb-0">Posts List</h1>
            <a href="{{ route('posts.create') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition duration-200 ease-in-out transform hover:scale-105">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Post
            </a>
        </div>

        <!-- Posts Grid -->
        @if($posts->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
                @foreach ($posts as $post)
                    <a href="{{ route('posts.show', $post->id) }}"
                       class="group block bg-white rounded-xl shadow-sm hover:shadow-xl border border-gray-100 hover:border-blue-200 transition-all duration-300 ease-in-out transform hover:-translate-y-1 hover:scale-[1.02]">
                        <div class="p-5">
                            <!-- Optional: Add a colored bar at top -->
                            <div class="w-12 h-1 bg-blue-500 rounded-full mb-3 group-hover:w-16 transition-all duration-300"></div>

                            <h2 class="text-lg font-semibold text-gray-800 group-hover:text-blue-600 transition-colors duration-200 line-clamp-2">
                                {{ $post->title }}
                            </h2>

                            <!-- Optional: Show post status if available -->
                            @if(isset($post->status))
                                <span class="inline-block mt-2 px-2 py-1 text-xs font-medium rounded-full
                                    @if($post->status === 'published') bg-green-100 text-green-700
                                    @elseif($post->status === 'draft') bg-gray-100 text-gray-700
                                    @else bg-yellow-100 text-yellow-700 @endif">
                                    {{ ucfirst($post->status) }}
                                </span>
                            @endif

                            <!-- Optional: Show created date -->
                            <div class="mt-3 flex items-center text-xs text-gray-500">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $post->created_at->format('M d, Y') }}
                            </div>

                            <!-- Arrow indicator on hover -->
                            <div class="mt-3 flex justify-end opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <svg class="w-5 h-5 text-blue-500 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination (if applicable) -->
            @if(method_exists($posts, 'links'))
                <div class="mt-8">
                    {{ $posts->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No posts found</h3>
                <p class="mt-1 text-sm text-gray-500">Get started by creating your first post.</p>
                <div class="mt-6">
                    <a href="{{ route('posts.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition duration-200">
                        Create Post
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
