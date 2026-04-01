<div class="flex flex-wrap gap-4 mb-8">
    @foreach ($topics as $topicitem)
        <a href="{{ route('site.post.topic', ['slug' => $topicitem->slug]) }}" 
           class="px-4 py-2 rounded-full border border-gray-300 text-gray-700 font-medium hover:bg-blue-600 hover:text-white transition-colors">
            {{ mb_convert_case($topicitem->name, MB_CASE_TITLE, 'UTF-8') }}
        </a>
    @endforeach
</div>
