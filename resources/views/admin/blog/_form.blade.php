<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="max-w-2xl space-y-4 rounded-xl border bg-white p-6">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    <div>
        <label class="text-sm font-medium">Title</label>
        <input name="title" value="{{ old('title', $post?->title) }}" required class="mt-1 w-full rounded-lg border px-3 py-2">
    </div>
    <div>
        <label class="text-sm font-medium">Slug</label>
        <input name="slug" value="{{ old('slug', $post?->slug) }}" class="mt-1 w-full rounded-lg border px-3 py-2" placeholder="auto from title">
    </div>
    <div>
        <label class="text-sm font-medium">Excerpt</label>
        <textarea name="excerpt" rows="2" class="mt-1 w-full rounded-lg border px-3 py-2">{{ old('excerpt', $post?->excerpt) }}</textarea>
    </div>
    <div>
        <label class="text-sm font-medium">Content (HTML allowed)</label>
        <textarea name="content" rows="12" required class="mt-1 w-full rounded-lg border px-3 py-2 font-mono text-sm">{{ old('content', $post?->content) }}</textarea>
    </div>
    <div>
        <label class="text-sm font-medium">Cover image</label>
        <input type="file" name="cover_image" accept="image/*" class="mt-1 w-full text-sm">
    </div>
    <div>
        <label class="text-sm font-medium">Author</label>
        <input name="author_name" value="{{ old('author_name', $post?->author_name ?? 'MoviYum Team') }}" class="mt-1 w-full rounded-lg border px-3 py-2">
    </div>
    <div>
        <label class="text-sm font-medium">Published at</label>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', $post?->published_at?->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-lg border px-3 py-2">
    </div>
    <label class="flex items-center gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post?->is_published))> Published</label>
    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white">Save</button>
</form>

