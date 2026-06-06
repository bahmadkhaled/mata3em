@extends('layouts.admin')
@section('title', 'Blog')
@section('content')
    <div class="mb-4 flex justify-between">
        <a href="{{ route('admin.blog.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white">New post</a>
    </div>
    <table class="min-w-full rounded-xl border bg-white text-sm">
        <thead class="bg-slate-50"><tr><th class="px-4 py-3 text-start">Title</th><th>Status</th><th>Published</th><th></th></tr></thead>
        <tbody>
            @foreach ($posts as $post)
                <tr class="border-t">
                    <td class="px-4 py-2 font-medium">{{ $post->title }}</td>
                    <td class="px-4 py-2">{{ $post->is_published ? 'Published' : 'Draft' }}</td>
                    <td class="px-4 py-2">{{ $post->published_at?->format('Y-m-d') ?? '—' }}</td>
                    <td class="px-4 py-2 text-end space-x-2">
                        <a href="{{ route('admin.blog.edit', $post) }}" class="text-indigo-600">Edit</a>
                        <form method="POST" action="{{ route('admin.blog.toggle-publish', $post) }}" class="inline">@csrf @method('PATCH')<button type="submit" class="text-sm">Toggle</button></form>
                        <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button type="submit" class="text-red-600">Delete</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $posts->links() }}</div>
@endsection

