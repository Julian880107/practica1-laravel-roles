<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Post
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

            <form
                action="{{ route('posts.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <label>Título</label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    style="width:100%; border:1px solid #ccc; padding:8px; margin-bottom:15px;"
                >

                <label>Contenido</label>
                <textarea
                    name="content"
                    rows="6"
                    style="width:100%; border:1px solid #ccc; padding:8px; margin-bottom:15px;"
                >{{ old('content') }}</textarea>

                <label>Categoría</label>
                <select
                    name="category_id"
                    style="width:100%; border:1px solid #ccc; padding:8px; margin-bottom:15px;"
                >
                    <option value="">Selecciona una categoría</option>

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}">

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
                            >

                            {{ $tag->name }}

                        </label>

                    @endforeach

                </div>

                <label>Archivos</label>

                <input
                    type="file"
                    name="attachments[]"
                    multiple
                    style="width:100%; border:1px solid #ccc; padding:8px; margin-bottom:15px;"
                >

                <small style="display:block; margin-bottom:15px; color:gray;">
                    Permitidos: JPG, PNG, PDF, DOC, DOCX (Máx. 5MB)
                </small>

                <label>Fecha de publicación</label>

                <input
                    type="datetime-local"
                    name="published_at"
                    style="width:100%; border:1px solid #ccc; padding:8px; margin-bottom:15px;"
                >

                <button
                    type="submit"
                    style="background:#2563eb; color:white; padding:10px 18px; border-radius:6px;"
                >
                    Guardar Post
                </button>

            </form>

        </div>
    </div>
</x-app-layout>