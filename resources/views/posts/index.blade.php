<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lista de Posts
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div style="margin-bottom:20px;">

                <a
                    href="{{ route('posts.create') }}"
                    style="background:#2563eb; color:white; padding:10px 16px; border-radius:6px; text-decoration:none;"
                >
                    Crear Nuevo Post
                </a>

            </div>

            @if(session('success'))

                <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:6px; margin-bottom:15px;">

                    {{ session('success') }}

                </div>

            @endif

            <div style="background:white; padding:20px; border-radius:8px;">

                <table style="width:100%; border-collapse:collapse;">

                    <thead>

                        <tr style="background:#f3f4f6;">

                            <th style="border:1px solid #ccc; padding:10px;">Título</th>

                            <th style="border:1px solid #ccc; padding:10px;">Autor</th>

                            <th style="border:1px solid #ccc; padding:10px;">Categoría</th>

                            <th style="border:1px solid #ccc; padding:10px;">Acciones</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($posts as $post)

                            <tr>

                                <td style="border:1px solid #ccc; padding:10px;">

                                    {{ $post->title }}

                                </td>

                                <td style="border:1px solid #ccc; padding:10px;">

                                    {{ $post->author->name }}

                                </td>

                                <td style="border:1px solid #ccc; padding:10px;">

                                    {{ $post->category->name }}

                                </td>

                                <td style="border:1px solid #ccc; padding:10px;">

                                    <a
                                        href="{{ route('posts.show', $post) }}"
                                        style="background:#16a34a; color:white; padding:6px 12px; border-radius:6px; text-decoration:none;"
                                    >
                                        Ver
                                    </a>

                                    <a
                                        href="{{ route('posts.edit', $post) }}"
                                        style="background:#ca8a04; color:white; padding:6px 12px; border-radius:6px; text-decoration:none; margin-left:5px;"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        action="{{ route('posts.destroy', $post) }}"
                                        method="POST"
                                        style="display:inline;"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            style="background:#dc2626; color:white; padding:6px 12px; border:none; border-radius:6px; margin-left:5px;"
                                        >
                                            Eliminar
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" style="border:1px solid #ccc; padding:10px; text-align:center;">

                                    No hay posts registrados

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

                <div style="margin-top:20px;">

                    {{ $posts->links() }}

                </div>

            </div>

        </div>

    </div>

</x-app-layout>