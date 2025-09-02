<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 bg-gray-100 min-h-screen">
        <h1 class="text-3xl font-bold mb-6 text-center text-gray-800"> Posts</h1>

        @forelse($posts as $post)
            <div class="bg-white shadow-lg rounded-lg p-6 mb-6 border border-gray-200">
                <h2 class="text-2xl font-semibold text-gray-900">
                    {{ $post->title }}
                </h2>

                <p class="text-gray-700 mt-3 leading-relaxed">
                    {{ $post->body }}
                </p>

                <div class="mt-4 flex items-center justify-between text-sm text-gray-500">
                    <span> By: <strong>{{ $post->created_by }}</strong></span>
                    <span> {{ $post->created_at->format('d M, Y') }}</span>
                </div>
            </div>
        @empty
           <p class="text-center text-gray-600">No posts available.</p>
        @endforelse
    </div>
</x-app-layout>
