<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel Administrativo
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:30px;">

                <div style="background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,.1);">
                    <h3>Total Posts</h3>
                    <h1 style="font-size:32px; font-weight:bold;">
                        {{ $totalPosts }}
                    </h1>
                </div>

                <div style="background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,.1);">
                    <h3>Total Usuarios</h3>
                    <h1 style="font-size:32px; font-weight:bold;">
                        {{ $totalUsers }}
                    </h1>
                </div>

                <div style="background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,.1);">
                    <h3>Total Comentarios</h3>
                    <h1 style="font-size:32px; font-weight:bold;">
                        {{ $totalComments }}
                    </h1>
                </div>

                <div style="background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,.1);">
                    <h3>Total Auditorías</h3>
                    <h1 style="font-size:32px; font-weight:bold;">
                        {{ $totalAudits }}
                    </h1>
                </div>

            </div>

            <div style="background:white; padding:20px; border-radius:10px; margin-bottom:30px;">

                <h2 style="font-size:24px; margin-bottom:20px;">
                    Últimos Posts
                </h2>

                <table style="width:100%; border-collapse:collapse;">

                    <thead>

                        <tr style="background:#f3f4f6;">

                            <th style="padding:10px; border:1px solid #ddd;">
                                Título
                            </th>

                            <th style="padding:10px; border:1px solid #ddd;">
                                Autor
                            </th>

                            <th style="padding:10px; border:1px solid #ddd;">
                                Categoría
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($recentPosts as $post)

                            <tr>

                                <td style="padding:10px; border:1px solid #ddd;">
                                    {{ $post->title }}
                                </td>

                                <td style="padding:10px; border:1px solid #ddd;">
                                    {{ $post->author->name }}
                                </td>

                                <td style="padding:10px; border:1px solid #ddd;">
                                    {{ $post->category->name }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div style="background:white; padding:20px; border-radius:10px;">

                <h2 style="font-size:24px; margin-bottom:20px;">
                    Últimas Auditorías
                </h2>

                <table style="width:100%; border-collapse:collapse;">

                    <thead>

                        <tr style="background:#f3f4f6;">

                            <th style="padding:10px; border:1px solid #ddd;">
                                Usuario
                            </th>

                            <th style="padding:10px; border:1px solid #ddd;">
                                Acción
                            </th>

                            <th style="padding:10px; border:1px solid #ddd;">
                                Modelo
                            </th>

                            <th style="padding:10px; border:1px solid #ddd;">
                                Fecha
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($recentAudits as $audit)

                            <tr>

                                <td style="padding:10px; border:1px solid #ddd;">

                                    {{ $audit->user?->name ?? 'Sistema' }}

                                </td>

                                <td style="padding:10px; border:1px solid #ddd;">

                                    {{ $audit->action }}

                                </td>

                                <td style="padding:10px; border:1px solid #ddd;">

                                    {{ $audit->model_type }}

                                </td>

                                <td style="padding:10px; border:1px solid #ddd;">

                                    {{ $audit->created_at }}

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>