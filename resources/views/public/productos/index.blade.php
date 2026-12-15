<x-layouts.public title="Catálogo - City Farmac">
    <div class="row">
        <!-- BARRA LATERAL -->
        <aside class="col-lg-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h1 class="h5 mb-0"><i class="bi bi-funnel me-2"></i>Filtros</h1>
                </div>
                <div class="card-body">
                    <!-- CATEGORIAS -->
                    <h2 class="h6 fw-bold border-bottom pb-2">Categorías</h2>
                    <div class="accordion accordion-flush mb-4" id="accordionCategorias">
                        <div class="mb-2">
                            <a href="{{ route('productos.index', request()->except(['categoria', 'subcategoria'])) }}"
                               class="text-decoration-none small @if(!$categoriaFiltro) fw-bold text-success @else text-secondary @endif">
                                Todas las categorías
                            </a>
                        </div>

                        @foreach ($categoriasPrincipales as $index => $cat)
                            @php
                                $collapseId = 'subCat' . $index;
                                $isOpen = (string) $categoriaFiltro === (string) $cat->id
                                    || $cat->subcategorias->contains('id', (int) $subcategoriaFiltro);
                            @endphp
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="cat{{ $index }}">
                                    <button class="accordion-button @unless($isOpen) collapsed @endunless px-0 fw-semibold text-dark"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#{{ $collapseId }}"
                                            aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                                            aria-controls="{{ $collapseId }}">
                                        {{ $cat->nombre }}
                                    </button>
                                </h3>
                                <div id="{{ $collapseId }}"
                                     class="accordion-collapse collapse @if($isOpen) show @endif"
                                     data-bs-parent="#accordionCategorias">
                                    <div class="accordion-body px-2 py-1">
                                        <ul class="list-unstyled mb-0">
                                            <li class="py-1">
                                                <a href="{{ route('productos.index', array_merge(request()->except('subcategoria'), ['categoria' => $cat->id])) }}"
                                                   class="text-decoration-none small @if((string) $categoriaFiltro === (string) $cat->id && !$subcategoriaFiltro) fw-bold text-success @else text-secondary @endif">
                                                    Ver todo en {{ $cat->nombre }}
                                                </a>
                                            </li>
                                            @foreach ($cat->subcategorias as $sub)
                                                <li class="py-1">
                                                    <a href="{{ route('productos.index', array_merge(request()->query(), ['categoria' => $cat->id, 'subcategoria' => $sub->id])) }}"
                                                       class="text-decoration-none small @if((string) $subcategoriaFiltro === (string) $sub->id) fw-bold text-success @else text-secondary @endif">
                                                        {{ $sub->nombre }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- FILTRO -->
                    <h2 class="h6 fw-bold border-bottom pb-2">Marcas y Orden</h2>
                    <form action="{{ route('productos.index') }}" method="GET">
                        @if ($categoriaFiltro)
                            <input type="hidden" name="categoria" value="{{ $categoriaFiltro }}">
                        @endif
                        @if ($subcategoriaFiltro)
                            <input type="hidden" name="subcategoria" value="{{ $subcategoriaFiltro }}">
                        @endif

                        <div class="mb-3">
                            <label for="filtro-marca" class="form-label small fw-semibold">Marca</label>
                            <select class="form-select form-select-sm" id="filtro-marca" name="marca">
                                <option value="">Todas las marcas</option>
                                @foreach ($marcas as $marca)
                                    <option value="{{ $marca->id }}" @selected((string) $marcaFiltro === (string) $marca->id)>
                                        {{ $marca->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="filtro-orden-sidebar" class="form-label small fw-semibold">Ordenar por</label>
                            <select class="form-select form-select-sm" id="filtro-orden-sidebar" name="orden">
                                <option value="destacados" @selected($orden === 'destacados')>Destacados</option>
                                <option value="ranqueados" @selected($orden === 'ranqueados')>Ranqueados mayor a menor</option>
                                <option value="az" @selected($orden === 'az')>A-Z</option>
                                <option value="za" @selected($orden === 'za')>Z-A</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-outline-success btn-sm w-100 mt-2">Aplicar Filtros</button>
                        <a href="{{ route('productos.index') }}" class="btn btn-link btn-sm w-100 text-secondary text-decoration-none mt-1">
                            Limpiar Filtros
                        </a>
                    </form>
                </div>
            </div>
        </aside>

        <!-- PRODUCTOS -->
        <section class="col-lg-9" aria-label="Listado de productos">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 p-3 bg-light rounded shadow-sm">
                <span class="text-muted mb-2 mb-sm-0">
                    Mostrando <strong>{{ $productos->count() }}</strong> productos
                </span>

                <form action="{{ route('productos.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    @if ($categoriaFiltro)
                        <input type="hidden" name="categoria" value="{{ $categoriaFiltro }}">
                    @endif
                    @if ($subcategoriaFiltro)
                        <input type="hidden" name="subcategoria" value="{{ $subcategoriaFiltro }}">
                    @endif
                    @if ($marcaFiltro)
                        <input type="hidden" name="marca" value="{{ $marcaFiltro }}">
                    @endif

                    <label for="orden" class="form-label mb-0 text-nowrap fw-semibold">Ordenar por:</label>
                    <select class="form-select form-select-sm" id="orden" name="orden" onchange="this.form.submit()">
                        <option value="destacados" @selected($orden === 'destacados')>Destacados</option>
                        <option value="ranqueados" @selected($orden === 'ranqueados')>Ranqueados mayor a menor</option>
                        <option value="az" @selected($orden === 'az')>A-Z</option>
                        <option value="za" @selected($orden === 'za')>Z-A</option>
                    </select>
                </form>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                @forelse ($productos as $prod)
                    <div class="col">
                        <x-product-card :producto="$prod" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 my-4">
                            <i class="bi bi-search display-1 text-muted"></i>
                            <h2 class="h4 mt-3 text-secondary">No hay productos para mostrar</h2>
                            <p class="text-muted">Intentá cambiar los filtros seleccionados o buscar otra categoría.</p>
                            <a href="{{ route('productos.index') }}" class="btn btn-success mt-2">Limpiar Filtros</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.public>