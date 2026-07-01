@extends('layout.app')

@section('page-content')
    <div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="p-6 sm:p-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900">Create New Post</h1>
                    <p class="mt-1 text-sm text-gray-600">Fill in the details below to create a new post.</p>
                </div>

                <!-- Form -->
                <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Title Field -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                            Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror"
                            placeholder="Enter post title" required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Body Field -->
                    <div class="mb-6">
                        <label for="body" class="block text-sm font-medium text-gray-700 mb-1">
                            Body <span class="text-red-500">*</span>
                        </label>
                        <textarea name="body" id="body" rows="8"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('body') border-red-500 @enderror"
                            placeholder="Write your post content here..." required>{{ old('body') }}</textarea>
                        @error('body')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Post Status Field -->
                    <div class="mb-8">
                        <label for="post_status" class="block text-sm font-medium text-gray-700 mb-1">
                            Post Status <span class="text-red-500">*</span>
                        </label>
                        <select name="post_status_id" id="post_status"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('post_status') border-red-500 @enderror"
                            required>
                            <option value="">Select a status</option>
                            @foreach ($post_statuses as $status)
                                <option value="{{ $status->id }}" {{ old('post_status') == $status->id ? 'selected' : '' }}>
                                    {{ $status->type }}
                                </option>
                            @endforeach
                        </select>
                        @error('post_status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('posts.index') }}"
                            class="px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Create Post
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
