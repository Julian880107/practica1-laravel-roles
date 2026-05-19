<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registro de Auditorías
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div style="background:white; padding:20px; border-radius:10px;">

                <h1 style="font-size:26px; font-weight:bold; margin-bottom:20px;">
                    Historial de Cambios
                </h1>

                <table style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f3f4f6;">
                            <th style="padding:10px; border:1px solid #ddd;">Usuario</th>
                            <th style="padding:10px; border:1px solid #ddd;">Acción</th>
                            <th style="padding:10px; border:1px solid #ddd;">Modelo</th>
                            <th style="padding:10px; border:1px solid #ddd;">ID</th>
                            <th style="padding:10px; border:1px solid #ddd;">IP</th>
                            <th style="padding:10px; border:1px solid #ddd;">Fecha</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($audits as $audit)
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
                                    {{ $audit->model_id }}
                                </td>

                                <td style="padding:10px; border:1px solid #ddd;">
                                    {{ $audit->ip_address }}
                                </td>

                                <td style="padding:10px; border:1px solid #ddd;">
                                    {{ $audit->created_at }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:10px; border:1px solid #ddd; text-align:center;">
                                    No hay auditorías registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div style="margin-top:20px;">
                    {{ $audits->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>