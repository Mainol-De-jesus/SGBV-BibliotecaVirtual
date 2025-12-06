<div class="container">

    {{-- TÍTULO PRINCIPAL --}}
    <h2 class="mb-4 fw-bold">📚 Panel de Control – Biblioteca</h2>

    {{-- ============================
         WIDGETS ESTADÍSTICOS
    ============================= --}}
    <div class="row mb-4">

        {{-- Total recursos --}}
        <div class="col-md-4">
            <div class="card shadow-sm widget-card p-3 text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold">Recursos</h4>
                        <p class="text-muted m-0">Total registrados</p>
                        <h2 class="fw-bold mt-2">{{ $totalRecursos ?? 0 }}</h2>
                    </div>
                    <i class="fa-solid fa-book widget-icon"></i>
                </div>
            </div>
        </div>

        {{-- Total autores --}}
        <div class="col-md-4">
            <div class="card shadow-sm widget-card p-3 text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold">Autores</h4>
                        <p class="text-muted m-0">Total registrados</p>
                        <h2 class="fw-bold mt-2">{{ $totalAutores ?? 0 }}</h2>
                    </div>
                    <i class="fa-solid fa-user-pen widget-icon"></i>
                </div>
            </div>
        </div>

        {{-- Total estudiantes --}}
        <div class="col-md-4">
            <div class="card shadow-sm widget-card p-3 text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold">Estudiantes</h4>
                        <p class="text-muted m-0">Registrados en el sistema</p>
                        <h2 class="fw-bold mt-2">{{ $totalEstudiantes ?? 0 }}</h2>
                    </div>
                    <i class="fa-solid fa-users widget-icon"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- ============================
         SEGUNDA FILA DE WIDGETS
    ============================= --}}
    <div class="row mb-4">

        {{-- Docentes --}}
        <div class="col-md-4">
            <div class="card shadow-sm widget-card p-3 text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold">Docentes</h4>
                        <p class="text-muted m-0">Activos</p>
                        <h2 class="fw-bold mt-2">{{ $totalDocentes ?? 0 }}</h2>
                    </div>
                    <i class="fa-solid fa-chalkboard-user widget-icon"></i>
                </div>
            </div>
        </div>

        {{-- Editoriales --}}
        <div class="col-md-4">
            <div class="card shadow-sm widget-card p-3 text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold">Editoriales</h4>
                        <p class="text-muted m-0">Registradas</p>
                        <h2 class="fw-bold mt-2">{{ $totalEditoriales ?? 0 }}</h2>
                    </div>
                    <i class="fa-solid fa-building widget-icon"></i>
                </div>
            </div>
        </div>

        {{-- Tipos de recursos --}}
        <div class="col-md-4">
            <div class="card shadow-sm widget-card p-3 text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold">Tipos de Recursos</h4>
                        <p class="text-muted m-0">Clasificaciones</p>
                        <h2 class="fw-bold mt-2">{{ $totalTiposRecursos ?? 0 }}</h2>
                    </div>
                    <i class="fa-solid fa-layer-group widget-icon"></i>
                </div>
            </div>
        </div>

    </div>

</div>