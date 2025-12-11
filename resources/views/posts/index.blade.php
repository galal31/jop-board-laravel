<x-app>
    <table class="min-w-full divide-y divide-gray-300 mt-6">
    <thead class="bg-gray-100">
        <tr>
            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Author</th>
            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Title</th>
            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Body</th>
            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Active</th>
            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Created At</th>
            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Updated At</th>
        </tr>
    </thead>

    <tbody class="divide-y divide-gray-200 bg-white">

        @foreach($posts as $post)
        <tr>
            <td class="px-4 py-2 text-sm text-gray-800">{{ $post->user->name }}</td>
            <td class="px-4 py-2 text-sm text-gray-800">{{ $post->title }}</td>
            <td class="px-4 py-2 text-sm text-gray-800">{{ $post->body }}</td>

            <td class="px-4 py-2 text-sm">
                @if($post->active)
                    <span class="text-green-600 font-semibold">Active</span>
                @else
                    <span class="text-red-600 font-semibold">Inactive</span>
                @endif
            </td>

            <td class="px-4 py-2 text-sm text-gray-600">{{ $post->created_at }}</td>
            <td class="px-4 py-2 text-sm text-gray-600">{{ $post->updated_at }}</td>
        </tr>
        @endforeach
        
    </tbody>
</table>
{{ $posts->links() }}

</x-app>