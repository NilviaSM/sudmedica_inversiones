<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contacto.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,400;0,700;0,900;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">

    <script src="https://kit.fontawesome.com/3a008cc3c3.js" crossorigin="anonymous"></script>

    <title>Sudmédica</title>
</head>

<body>

    @include("snipets.navbar")

    <picture class="imagen__container">
        <img
            src="{{ asset('img/sudmedica01.png') }}"
            alt="Sudmédica"
            class="imagen"
        >
    </picture>

    @php
        $directores = [
            [
                'nombre' => 'Juan Carlos Castrillón Ferro',
                'imagen' => 'img/juan_carlos_castrillon.jpeg',
                'ocupacion' => 'messages.Directorio_Card_Juan_Ocupation',
                'descripcion' => 'messages.Directorio_Card_Juan_Description',
            ],
            [
                'nombre' => 'Boris Jofré Araya',
                'imagen' => 'img/boris_jofre.jpeg',
                'ocupacion' => 'messages.Directorio_Card_Boris_Ocupation',
                'descripcion' => 'messages.Directorio_Card_Boris_Description',
            ],
            [
                'nombre' => 'Gonzalo Necochea Tobar',
                'imagen' => 'img/gonzalo_necochea.jpeg',
                'ocupacion' => 'messages.Directorio_Card_Gonzalo_Ocupation',
                'descripcion' => 'messages.Directorio_Card_Gonzalo_Description',
            ],
            [
                'nombre' => 'Rodrigo Antequera Iturralde',
                'imagen' => 'img/rodrigo_antequera.jpeg',
                'ocupacion' => 'messages.Directorio_Card_Rodrigo_Ocupation',
                'descripcion' => 'messages.Directorio_Card_Rodrigo_Description',
            ],
            [
                'nombre' => 'Pamela Frances Graham Bozzolo',
                'imagen' => 'img/pamela_graham.svg',
                'ocupacion' => 'messages.Directorio_Card_Pamela_Ocupation',
                'descripcion' => 'messages.Directorio_Card_Pamela_Description',
            ],

        ];
    @endphp

    <div class="directorio">

        <p class="historia container">
            {!! __('messages.Nosotros_Historia') !!}
        </p>

        <h1 class="directorio__titulo titulo container">
            {{ __('messages.Nosotros_Postulantes_Directorio') }}
        </h1>

        <div class="directorio__cards cards">

            @foreach ($directores as $director)

                @php
                    $imagen = file_exists(public_path($director['imagen']))
                        ? $director['imagen']
                        : (
                            file_exists(public_path('img/man.jpg'))
                                ? 'img/man.jpg'
                                : null
                        );
                @endphp

                <div class="directorio__card card">

                    @if ($imagen)

                        <img
                            class="directorio__card__img card__img"
                            src="{{ asset($imagen) }}"
                            alt="{{ $director['nombre'] }}"
                        >

                    @else

                        <div class="directorio__card__placeholder card__img">
                            <i class="fa-solid fa-user"></i>
                        </div>

                    @endif

                    <div class="card__info">

                        <h5 class="card__name">
                            {{ $director['nombre'] }}
                        </h5>

                        <h5 class="card__ocupation">
                            {{ __($director['ocupacion']) }}
                        </h5>

                        <p class="card__description">
                            {{ strip_tags(str_replace(
                                '<br>',
                                ' ',
                                __($director['descripcion'])
                            )) }}
                        </p>

                        <a
                            class="card__button"
                            href="#"
                            data-name="{{ $director['nombre'] }}"
                            data-ocupation="{{ __($director['ocupacion']) }}"
                            data-description="{{ __($director['descripcion']) }}"
                            data-image="{{ $imagen ? asset($imagen) : '' }}"
                        >
                            {{ __('messages.Directorio_Card_VerMas') }}
                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

    <!-- Popup del directorio -->

    <div id="popup" class="popup">

        <div class="popup__content">

            <span
                class="popup__close"
                aria-label="Cerrar"
            >
                &times;
            </span>

            <div class="popup__info">

                <img
                    id="popup-img"
                    class="popup__img"
                    alt=""
                    style="display: none;"
                >

                <div class="popup__info_text">

                    <h2
                        class="popup__title"
                        id="popup-name"
                    ></h2>

                    <h4
                        class="popup__ocupation"
                        id="popup-ocupation"
                    ></h4>

                    <p
                        class="popup__description"
                        id="popup-description"
                    ></p>

                </div>

            </div>

        </div>

    </div>

    <!-- Información del equipo -->

    <div class="cards__details container" style="margin-top: 2rem;">

        <p>
            {!! __('messages.Nosotros_Equipo') !!}
        </p>

    </div>

    <!-- Imagen edificio -->

    <div class="carrusel__container">

        <img
            src="{{ asset('img/edificio0102.png') }}"
            alt="Sudmédica"
            class="imagen"
        >

    </div>

    <!-- Detalles edificio -->

    <div class="details__edificio container">

        <ul>

            @foreach (__('messages.Nosotros_Edificio_Detalles') as $detalle)

                <li>{{ $detalle }}</li>

            @endforeach

        </ul>

    </div>

    <div class="details__ubicacion container">

        <p>
            {!! __('messages.Nosotros_Edificio') !!}
        </p>

    </div>

    @include("snipets.contacto")
    @include('volver_inicio')

    <style>

        /* Tarjetas del directorio */

        .directorio__cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: stretch;
            gap: 2rem;
        }

        .directorio__card {
            display: flex;
            flex-direction: column;
            flex: 0 1 320px;
            min-width: 0;
        }

        .directorio__card .card__info {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .directorio__card .card__description {
            display: -webkit-box;
            -webkit-line-clamp: 5;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .directorio__card .card__button {
            margin-top: auto;
        }

        .directorio__card__placeholder {
            width: 100%;
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f1f3f5;
            color: #a0aab5;
            font-size: 80px;
        }

        /* Estilos del popup */

        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .popup__content {
            position: relative;
            font-family: Lato, sans-serif;
            color: #114071;
            background-color: #fff;
            padding: 50px;
            border-radius: 4px;
            max-width: 70vw;
            width: 90%;
            max-height: 90vh;
            box-sizing: border-box;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            overflow-y: auto;
        }

        .popup__close {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 40px;
            font-weight: 300;
            cursor: pointer;
            background: none;
            border: none;
            outline: none;
            z-index: 10;
            transition: transform 0.3s ease;
            color: #114071;
        }

        .popup__close:hover {
            transform: scale(1.2);
            color: #114071;
        }

        .popup__info {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 4rem;
        }

        .popup__info.sin-imagen {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .popup__title {
            font-size: 24px;
            margin-bottom: 10px;
            text-align: left;
        }

        .popup__ocupation {
            text-align: left;
        }

        .popup__description {
            font-size: 20px;
            color: #114071;
            text-align: left;
            margin-top: 10px;
            font-weight: 300;
            line-height: 1.6;
            white-space: pre-line;
        }

        .popup__img {
            width: 100%;
            max-width: 200px;
            height: auto;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        /* Imagen edificio */

        .carrusel__container {
            width: 100%;
            max-height: 452px;
            position: relative;
            overflow: hidden;
            aspect-ratio: 16 / 9;
        }

        /* Responsive */

        @media (max-width: 640px) {

            .directorio__cards {
                gap: 1.5rem;
            }

            .directorio__card {
                flex-basis: 100%;
                max-width: 350px;
            }

            .popup__content {
                max-width: 95vw;
                padding: 40px 20px 25px;
            }

            .popup__info {
                grid-template-columns: auto;
                gap: 1rem;
            }

            .popup__img {
                margin: auto;
            }

            .popup__description {
                font-size: 16px;
            }

            .popup__title {
                font-size: 22px;
            }

            .popup__close {
                top: 5px;
                right: 15px;
            }

        }

    
        /* Legibilidad de los currículums */

        .directorio__card .card__description {
            font-size: 16px;
            font-weight: 400;
            line-height: 1.6;
            color: #263746;
        }

        #popup .popup__description {
            font-family: Lato, sans-serif;
            font-size: 20px;
            font-weight: 400;
            color: #263746;
            line-height: 1.65;
            text-align: left;
            margin-top: 16px;
            white-space: pre-line;
            overflow-wrap: break-word;
        }

        #popup .popup__ocupation {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.4;
        }

        @media (max-width: 640px) {
            #popup .popup__description {
                font-size: 17px;
                line-height: 1.65;
            }
        }

    </style>

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const buttons = document.querySelectorAll(
                '.directorio__card .card__button'
            );

            const popup = document.getElementById('popup');

            const closePopup = document.querySelector('.popup__close');

            const popupInfo = popup.querySelector('.popup__info');

            const popupImg = document.getElementById('popup-img');

            const popupName = document.getElementById('popup-name');

            const popupOcupation = document.getElementById('popup-ocupation');

            const popupDescription = document.getElementById('popup-description');

            // Abrir popup

            buttons.forEach(button => {

                button.addEventListener('click', function (e) {

                    e.preventDefault();

                    const name = button.getAttribute('data-name');

                    const ocupation = button.getAttribute('data-ocupation');

                    const description = button.getAttribute('data-description');

                    const image = button.getAttribute('data-image');

                    popupName.textContent = name;

                    popupOcupation.textContent = ocupation;

                    // Convertir saltos HTML a texto sin utilizar innerHTML

                    popupDescription.textContent = description
                        .replace(/\s*<br\s*\/?>\s*/gi, '\n')
                        .replace(/\n{3,}/g, '\n\n');

                    // Mostrar fotografía si está disponible

                    if (image) {

                        popupImg.setAttribute('src', image);

                        popupImg.setAttribute('alt', name);

                        popupImg.style.display = 'block';

                        popupInfo.classList.remove('sin-imagen');

                    } else {

                        popupImg.removeAttribute('src');

                        popupImg.style.display = 'none';

                        popupInfo.classList.add('sin-imagen');

                    }

                    popup.style.display = 'flex';

                });

            });

            // Cerrar mediante la X

            closePopup.addEventListener('click', function () {

                popup.style.display = 'none';

            });

            // Cerrar al hacer clic fuera del contenido

            popup.addEventListener('click', function (e) {

                if (e.target === popup) {

                    popup.style.display = 'none';

                }

            });

            // Cerrar mediante Escape

            document.addEventListener('keydown', function (e) {

                if (e.key === 'Escape') {

                    popup.style.display = 'none';

                }

            });

        });

    </script>

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/contacto.js') }}"></script>

</body>
</html>