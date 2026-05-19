<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $post->title }}
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-3xl font-bold mb-4">
                    {{ $post->title }}
                </h1>

                <div class="mb-4 text-gray-600">

                    <p>
                        <strong>Autor:</strong>
                        {{ $post->author->name }}
                    </p>

                    <p>
                        <strong>Categoría:</strong>
                        {{ $post->category->name }}
                    </p>

                    <p>
                        <strong>Publicado:</strong>

                        {{ $post->published_at }}
                    </p>

                </div>

                <div class="mb-6">

                    <h3 class="font-bold text-lg mb-2">
                        Contenido
                    </h3>

                    <p class="text-gray-700">
                        {{ $post->content }}
                    </p>

                </div>

                <div class="mb-6">

                    <h3 class="font-bold text-lg mb-2">
                        Etiquetas
                    </h3>

                    @foreach($post->tags as $tag)

                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded mr-2">

                            {{ $tag->name }}

                        </span>

                    @endforeach

                </div>

                <div class="mb-6">

                    <a
                        href="{{ route('posts.edit', $post) }}"
                        class="bg-yellow-500 text-white px-4 py-2 rounded"
                    >
                        Editar
                    </a>

                    <form
                        action="{{ route('posts.destroy', $post) }}"
                        method="POST"
                        class="inline"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="bg-red-600 text-white px-4 py-2 rounded"
                        >
                            Eliminar
                        </button>

                    </form>

                </div>

                <div>

                    <h3 class="font-bold text-xl mb-4">
                        Comentarios
                    </h3>

                    @forelse($post->comments as $comment)

                        <div class="border rounded p-4 mb-3">

                            <p class="font-semibold">

                                {{ $comment->author->name }}

                            </p>

                            <p>

                                {{ $comment->content }}

                            </p>

                        </div>

                    @empty

                        <p>
                            No hay comentarios.
                        </p>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</x-app-layout>