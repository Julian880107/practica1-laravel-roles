<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Post
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">

            @if ($errors->any())
                <div style="background:#fee2e2; color:#991b1b; padding:10px; margin-bottom:15px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('posts.update', $post) }}" method="POST">
                @csrf
                @method('PUT')

                <label>Título</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" style="width:100%; border:1px solid #ccc; padding:8px; margin-bottom:15px;">

                <label>Contenido</label>
                <textarea name="content" rows="6" style="width:100%; border:1px solid #ccc; padding:8px; margin-bottom:15px;">{{ old('content', $post->content) }}</textarea>

                <label>Categoría</label>
                <select name="category_id" style="width:100%; border:1px solid #ccc; padding:8px; margin-bottom:15px;">
                    <option value="">Selecciona una categoría</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <label>Etiquetas</label>
                <div style="margin-bottom:15px;">
                    @foreach($tags as $tag)
                        <label style="display:block;">
                            <input
                                type="checkbox"
                                name="tags[]"
                                value="{{ $tag->id }}"
                                {{ $post->tags->contains($tag->id) ? 'checked' : '' }}
                            >
                            {{ $tag->name }}
                        </label>
                    @endforeach
                </div>

                <label>Fecha de publicación</label>
                <input
                    type="datetime-local"
                    name="published_at"
                    value="{{ $post->published_at ? \Carbon\Carbon::parse($post->published_at)->format('Y-m-d\TH:i') : '' }}"
                    style="width:100%; border:1px solid #ccc; padding:8px; margin-bottom:15px;"
                >

                <button type="submit" style="background:#ca8a04; color:white; padding:10px 18px; border-radius:6px;">
                    Actualizar Post
                </button>

                <a href="{{ route('posts.index') }}" style="margin-left:10px;">
                    Volver
                </a>
            </form>

        </div>
    </div>
</x-app-layout>