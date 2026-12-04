@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">BUSQUEDAS</h3>
    </div>

    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('busquedas.index') }}" method="GET" class="mb-3">
                            <div class="form-group">
                                <input type="text" name="search" class="form-control" placeholder="BUSCAR EQUIPOS /// BUSCAR CODIGO PLACA">
                            </div>
                            <button type="submit" class="btn btn-primary">Buscar</button>
                        </form>

                        <form action="{{ route('busquedas.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mt-5 mx-7 flex items-center">
                                <div class="mr-2">
                                    <img id="imagenSeleccionada" style="max-height: 300px;">
                                </div>
                                <div class="flex items-center justify-center" id="selectorImagen">
                                    <label class="flex flex-col border-4 border-dashed w-full h-32 hover:bg-gray-100 hover:border-purple-300 group">
                                        <div class="flex flex-col items-center justify-center pt-7">
                                            <svg class="w-10 h-10 text-purple-400 group-hover:text-purple-600" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <p class="text-sm text-gray-400 group-hover:text-purple-600 pt-1 tracking-wider">
                                                Selecciona una imagen
                                            </p>
                                        </div>
                                        <input name="imagen" id="imagen" type="file" style="display:none;" />
                                    </label>
                                </div>
                            </div>
                            <button id="botonBuscar" type="submit" class="btn btn-primary">Buscar por imagen</button>
                        </form>

                        @if($searchPerformed && $equipos !== null && $equipos->count() > 0)
                            <h2>Lista de Equipos</h2>

                            <div class="table-responsive">
  <table class="table mt-2 tabla-equipos">
                                <thead style="background-color:#6777ef">
                                <tr>
                                    <th class="border px-14 py-1" style="color:#fff;">Equipo</th>
                                    <th class="border px-14 py-1" style="color:#fff;">Placa</th>
                                    <th class="border px-14 py-1" style="color:#fff;">Descripcion</th>
                                    <th class="border px-14 py-1" style="color:#fff;">Imagen</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach($equipos as $equipo)
                                    <tr>
                                        <td class="border px-14 py-1">{{ $equipo->nombre }}</td>
                                        <td class="border px-14 py-1">{{ $equipo->placa }}</td>

                                        <td class="border px-14 py-1">
                                            <div class="desc-clamp" id="desc-{{ $equipo->id }}">
                                                {{ $equipo->descripcion }}
                                            </div>

                                            <button type="button"
                                                    class="btn btn-link desc-toggle"
                                                    data-target="desc-{{ $equipo->id }}">
                                                Ver más
                                            </button>
                                        </td>

                                        {{-- ✅ IMÁGENES: miniaturas pequeñas + visor (lightbox) --}}
                                        <td class="border px-14 py-1">
                                            @php
                                                $maxThumbs = 3; // 👈 cambia a 2 o 3 si quieres
                                                $imgs = $equipo->imagenes;
                                                $total = $imgs->count();
                                                $allUrls = $imgs->map(fn($img) => asset('imagen/' . $img->ruta));
                                            @endphp

                                            @if($total > 0)
                                                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                                                    @foreach($imgs->take($maxThumbs) as $imagen)
                                                        <img
                                                            src="{{ asset('imagen/' . $imagen->ruta) }}"
                                                            alt="Imagen equipo"
                                                            loading="lazy"
                                                            class="js-thumb"
                                                            data-images='@json($allUrls)'
                                                            data-index="{{ $loop->index }}"
                                                            style="width:46px;height:46px;object-fit:cover;border-radius:12px;cursor:pointer;border:1px solid rgba(148,163,184,.25);box-shadow:0 6px 16px rgba(15,23,42,.10);"
                                                        >
                                                    @endforeach

                                                    @if($total > $maxThumbs)
                                                        <span
                                                            class="js-thumb-more"
                                                            data-images='@json($allUrls)'
                                                            style="width:46px;height:46px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;font-weight:800;
                                                                   background: rgba(103,119,239,.12);color:#6777ef;border:1px dashed rgba(103,119,239,.35);"
                                                            title="Ver todas"
                                                        >+{{ $total - $maxThumbs }}</span>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-muted">Sin imágenes</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                            <div class="pagination justify-content-end">
                                {{ $equipos->appends(['search' => request()->search])->links() }}
                            </div>
                        @elseif($searchPerformed && ($equipos === null || $equipos->isEmpty()))
                            <p>No se encontraron equipos.</p>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ✅ VISOR (lightbox) sin Bootstrap modal --}}
<div id="image-zoom-overlay"
     style="display:none; position:fixed; inset:0; background:rgba(2,6,23,.75); align-items:center; justify-content:center; z-index:9999; padding:20px;">
    <button type="button" id="zoom-close"
            style="position:absolute; top:16px; right:18px; width:42px; height:42px; border-radius:999px; border:none; cursor:pointer;
                   background:rgba(255,255,255,.14); color:#fff; font-size:18px;">
        ✕
    </button>

    <button type="button" id="zoom-prev"
            style="position:absolute; left:18px; top:50%; transform:translateY(-50%); width:46px; height:46px; border-radius:999px; border:none; cursor:pointer;
                   background:rgba(255,255,255,.14); color:#fff; font-size:28px; line-height:46px;">
        ‹
    </button>

    <img id="image-zoom-overlay-img" src="" alt="Imagen ampliada"
         style="max-width:92vw; max-height:86vh; border-radius:16px; box-shadow:0 24px 70px rgba(0,0,0,.45); border:1px solid rgba(255,255,255,.12);">

    <button type="button" id="zoom-next"
            style="position:absolute; right:18px; top:50%; transform:translateY(-50%); width:46px; height:46px; border-radius:999px; border:none; cursor:pointer;
                   background:rgba(255,255,255,.14); color:#fff; font-size:28px; line-height:46px;">
        ›
    </button>

    <div id="zoom-counter"
         style="position:absolute; bottom:16px; left:50%; transform:translateX(-50%); color:#fff; background:rgba(255,255,255,.14);
                padding:6px 12px; border-radius:999px; font-weight:700; font-size:13px;">
        0 / 0
    </div>
</div>

<!-- Script para ver la imagen antes de CREAR UN NUEVO PRODUCTO -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
    // Preview imagen + ocultar selector
    $(document).ready(function () {
        $('#imagen').change(function() {
            let reader = new FileReader();
            reader.onload = (e) => {
                $('#imagenSeleccionada').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
            $('#selectorImagen').hide();
        });
    });

    // Ver más / Ver menos (descripción)
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.desc-toggle');

        requestAnimationFrame(() => {
            buttons.forEach(btn => {
                const target = document.getElementById(btn.dataset.target);
                if (!target) return;

                const isOverflow = target.scrollHeight > target.clientHeight + 1;
                if (!isOverflow) btn.style.display = 'none';

                btn.addEventListener('click', () => {
                    target.classList.toggle('is-expanded');
                    btn.textContent = target.classList.contains('is-expanded') ? 'Ver menos' : 'Ver más';
                });
            });
        });
    });

    // ✅ Visor de imágenes (lightbox)
    document.addEventListener('DOMContentLoaded', function () {
        const overlay = document.getElementById('image-zoom-overlay');
        const overlayImg = document.getElementById('image-zoom-overlay-img');
        const btnClose = document.getElementById('zoom-close');
        const btnPrev = document.getElementById('zoom-prev');
        const btnNext = document.getElementById('zoom-next');
        const counter = document.getElementById('zoom-counter');

        let images = [];
        let current = 0;

        function render(){
            if(!images.length) return;
            overlayImg.src = images[current];
            counter.textContent = `${current + 1} / ${images.length}`;
        }

        function openViewer(imgs, index){
            images = imgs;
            current = index;
            render();
            overlay.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeViewer(){
            overlay.style.display = 'none';
            document.body.style.overflow = '';
            overlayImg.src = '';
        }

        function prev(){
            if(!images.length) return;
            current = (current - 1 + images.length) % images.length;
            render();
        }

        function next(){
            if(!images.length) return;
            current = (current + 1) % images.length;
            render();
        }

        // Click en miniatura
        document.querySelectorAll('.js-thumb').forEach(el => {
            el.addEventListener('click', function () {
                const imgs = JSON.parse(this.dataset.images || '[]');
                const idx = parseInt(this.dataset.index || '0', 10);
                openViewer(imgs, isNaN(idx) ? 0 : idx);
            });
        });

        // Click en +N
        document.querySelectorAll('.js-thumb-more').forEach(el => {
            el.addEventListener('click', function () {
                const imgs = JSON.parse(this.dataset.images || '[]');
                openViewer(imgs, 0);
            });
        });

        // Controles
        btnClose.addEventListener('click', closeViewer);
        btnPrev.addEventListener('click', (e) => { e.stopPropagation(); prev(); });
        btnNext.addEventListener('click', (e) => { e.stopPropagation(); next(); });

        // Cerrar al click fuera de la imagen
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) closeViewer();
        });

        // Teclado
        document.addEventListener('keydown', function (e) {
            if (overlay.style.display !== 'flex') return;
            if (e.key === 'Escape') closeViewer();
            if (e.key === 'ArrowLeft') prev();
            if (e.key === 'ArrowRight') next();
        });
    });
</script>
@endsection