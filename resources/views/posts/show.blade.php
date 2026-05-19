<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $post->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-3xl font-bold mb-4">{{ $post->title }}</h1>

                <div class="mb-4 text-gray-600">
                    <p><strong>Autor:</strong> {{ $post->author->name }}</p>
                    <p><strong>Categoría:</strong> {{ $post->category->name }}</p>
                    <p><strong>Publicado:</strong> {{ $post->published_at }}</p>
                </div>

                <div class="mb-6">
                    <h3 class="font-bold text-lg mb-2">Contenido</h3>
                    <p class="text-gray-700">{{ $post->content }}</p>
                </div>

                <div class="mb-6">
                    <h3 class="font-bold text-lg mb-2">Etiquetas</h3>

                    @foreach($post->tags as $tag)
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded mr-2">
                            {{ $tag->name }}
                        </span>
                    @endforeach
                </div>

                <div class="mb-6">
                    <h3 class="font-bold text-lg mb-2">Archivos adjuntos</h3>

                    @forelse($post->attachments as $attachment)
                        <div style="border:1px solid #ccc; padding:12px; margin-bottom:10px; border-radius:6px;">

                            <p><strong>Archivo:</strong> {{ $attachment->filename }}</p>
                            <p><strong>Tipo:</strong> {{ $attachment->filetype }}</p>
                            <p><strong>Tamaño:</strong> {{ number_format($attachment->filesize / 1024, 2) }} KB</p>

                            @if(str_contains($attachment->filetype, 'image'))
                                <img
                                    src="{{ asset('storage/' . $attachment->filepath) }}"
                                    alt="{{ $attachment->filename }}"
                                    style="max-width:300px; display:block; margin-bottom:10px; border-radius:6px;"
                                >
                            @endif

                            <a
                                href="{{ asset('storage/' . $attachment->filepath) }}"
                                target="_blank"
                                style="background:#2563eb; color:white; padding:6px 12px; border-radius:6px; text-decoration:none;"
                            >
                                Abrir / Descargar
                            </a>

                            <form
                                action="{{ route('attachments.destroy', $attachment) }}"
                                method="POST"
                                style="display:inline;"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    style="background:#dc2626; color:white; padding:6px 12px; border:none; border-radius:6px; margin-left:5px;"
                                >
                                    Eliminar Archivo
                                </button>
                            </form>

                        </div>
                    @empty
                        <p>No hay archivos adjuntos.</p>
                    @endforelse
                </div>

                <div class="mb-6">
                    <a
                        href="{{ route('posts.edit', $post) }}"
                        style="background:#ca8a04; color:white; padding:8px 14px; border-radius:6px; text-decoration:none;"
                    >
                        Editar
                    </a>

                    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            style="background:#dc2626; color:white; padding:8px 14px; border:none; border-radius:6px;"
                        >
                            Eliminar
                        </button>
                    </form>

                    <a href="{{ route('posts.index') }}" style="margin-left:10px;">
                        Volver
                    </a>
                </div>

                <div>
                    <h3 class="font-bold text-xl mb-4">Comentarios</h3>

                    @forelse($post->comments as $comment)
                        <div class="border rounded p-4 mb-3">
                            <p class="font-semibold">{{ $comment->author->name }}</p>
                            <p>{{ $comment->content }}</p>
                        </div>
                    @empty
                        <p>No hay comentarios.</p>
                    @endforelse
                </div>

            </div>
        </div>
    </div>

</x-app-layout>