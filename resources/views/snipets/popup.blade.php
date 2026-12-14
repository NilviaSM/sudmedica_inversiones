<div id="popup_onload" class="popup">

    <div class="popup-content"
         role="dialog"
         aria-modal="true"
         aria-labelledby="popup_aviso_titulo">

        <button id="popup_onload_btn_close"
                type="button"
                class="close"
                aria-label="Cerrar">
            &times;
        </button>

        <div class="popup-header">

            <span class="popup-company">
                SUDMEDICA S.A.
            </span>

            <h2 id="popup_aviso_titulo">
                AVISO A LOS ACCIONISTAS
            </h2>

            <p>
                Derecho preferente de suscripción de acciones
            </p>

        </div>

        <div class="popup-body">

            <p>
                Por acuerdo adoptado en Junta Extraordinaria de
                Accionistas de la sociedad SUDMEDICA S.A., realizada con
                fecha 10 de noviembre de 2026, con asistencia de Notario
                y reducida a escritura pública con fecha 11 de noviembre
                de 2026 ante el Notario interino de la Cuadragésima
                Tercera Notaría de Santiago, señor Mauricio Reinoso
                Cifuentes, repertorio N°25.845/2026, y cuyo Extracto fue
                publicado en el Diario Oficial el día 19 de noviembre de
                2026, se acordó aumentar el capital de la sociedad con
                emisión de 3.698 nuevas acciones nominativas, de una misma
                y única serie y sin valor nominal, con lo cual de
                conformidad a lo previsto en el artículo octavo
                transitorio de los estatutos y lo previsto a este respecto
                en el inciso final del artículo 25° de la Ley 18.046,
                sobre sociedades anónimas, corresponde oír a los
                accionistas dentro del plazo legal para que puedan ejercer
                su derecho preferente de suscripción y pago de acciones,
                debiendo comunicarse públicamente el derecho que les
                asiste en cuanto a si se reservan su derecho para suscribir
                preferentemente esas nuevas acciones dentro del plazo
                legal, o en su defecto renuncian expresamente a dicho
                derecho dejando en mano del directorio de la sociedad la
                colocación en el mercado de esas nuevas acciones
            </p>

        </div>

        {{-- Documentos disponibles --}}

        <div class="popup-documentos">

            <h3 class="popup-documentos-titulo">
                DOCUMENTOS DISPONIBLES
            </h3>

            {{-- Citación JEA 23.12.2026 --}}

            <div class="popup-documento">

                <h4 class="popup-documento-titulo">
                    Citación Junta Extraordinaria de Accionistas
                    - 23.12.2026
                </h4>

                <div class="popup-actions">

                    <a href="{{ asset('documents/Citacion JEA 23122026.pdf') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="popup-btn popup-btn-primary">

                        <i class="fa-solid fa-file-pdf"></i>

                        <span>
                            VER CITACIÓN
                            <br>
                            JEA DEL 23.12.2026
                        </span>

                    </a>

                    <a href="{{ asset('documents/Citacion JEA 23122026.pdf') }}"
                       download="Citacion JEA 23122026.pdf"
                       class="popup-btn popup-btn-secondary">

                        <i class="fa-solid fa-download"></i>

                        <span>
                            DESCARGAR CITACIÓN
                            <br>
                            JEA DEL 23.12.2026
                        </span>

                    </a>

                </div>

            </div>

            {{-- Extracto de publicación --}}

            <div class="popup-documento">

                <h4 class="popup-documento-titulo">
                    Extracto de publicación de citación a accionistas
                </h4>

                <div class="popup-actions">

                    <a href="{{ asset('documents/Extracto_Publicación_citacion_accionista.pdf') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="popup-btn popup-btn-primary">

                        <i class="fa-solid fa-file-pdf"></i>

                        <span>
                            VER EXTRACTO
                            <br>
                            PUBLICACIÓN CITACIÓN
                        </span>

                    </a>

                    <a href="{{ asset('documents/Extracto_Publicación_citacion_accionista.pdf') }}"
                       download="Extracto_Publicación_citacion_accionista.pdf"
                       class="popup-btn popup-btn-secondary">

                        <i class="fa-solid fa-download"></i>

                        <span>
                            DESCARGAR EXTRACTO
                            <br>
                            PUBLICACIÓN CITACIÓN
                        </span>

                    </a>

                </div>

            </div>

        </div>

        <div class="popup-footer">
            SUDMEDICA S.A.
        </div>

    </div>

</div>

<style>

    /* Contenedor principal del popup */

    #popup_onload {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: rgba(0, 0, 0, 0.65);
        align-items: center;
        justify-content: center;
        padding: 20px;
        box-sizing: border-box;
        font-family: 'Lato', sans-serif;
    }

    body.popup-open {
        overflow: hidden;
    }

    #popup_onload .popup-content {
        position: relative;
        width: 100%;
        max-width: 850px;
        max-height: 92vh;
        background: #ffffff;
        border-radius: 12px;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
        box-sizing: border-box;
    }

    /* Encabezado */

    #popup_onload .popup-header {
        background-color: #114071;
        color: #ffffff;
        padding: 30px 45px;
        text-align: center;
        border-bottom: 5px solid #8DC63F;
    }

    #popup_onload .popup-company {
        display: block;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 3px;
        margin-bottom: 12px;
        color: #ffffff;
    }

    #popup_onload .popup-header h2 {
        font-size: 28px;
        font-weight: 900;
        margin: 0 0 10px;
        color: #ffffff;
        line-height: 1.3;
    }

    #popup_onload .popup-header p {
        font-size: 16px;
        font-weight: 400;
        line-height: 1.5;
        color: #ffffff;
        margin: 0;
    }

    /* Botón de cierre */

    #popup_onload .close {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 100001;
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.95);
        color: #114071;
        font-size: 28px;
        font-weight: 400;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease;
    }

    #popup_onload .close:hover {
        background: #e5e5e5;
    }

    /* Contenido del comunicado */

    #popup_onload .popup-body {
        padding: 28px 40px 25px;
        background-color: #ffffff;
    }

    #popup_onload .popup-body p {
        margin: 0;
        color: #333333;
        font-size: 16px;
        line-height: 1.8;
        font-weight: 400;
        text-align: justify;
    }

    /* Sección de documentos */

    #popup_onload .popup-documentos {
        padding: 22px 40px 30px;
        background-color: #f8f9fa;
        border-top: 1px solid #e0e4e8;
    }

    #popup_onload .popup-documentos-titulo {
        color: #114071;
        font-size: 16px;
        font-weight: 900;
        text-align: center;
        letter-spacing: 1.2px;
        margin: 0 0 18px;
    }

    #popup_onload .popup-documento {
        background-color: #ffffff;
        border: 1px solid #e0e4e8;
        border-radius: 8px;
        padding: 18px;
        margin-bottom: 15px;
    }

    #popup_onload .popup-documento:last-child {
        margin-bottom: 0;
    }

    #popup_onload .popup-documento-titulo {
        color: #114071;
        font-size: 15px;
        font-weight: 700;
        text-align: center;
        line-height: 1.5;
        margin: 0 0 15px;
    }

    /* Botones de documentos */

    #popup_onload .popup-actions {
        position: relative;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: stretch;
        gap: 15px;
        padding: 0;
    }

    #popup_onload .popup-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 55px;
        width: 100%;
        padding: 12px 15px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.5;
        text-align: center;
        text-decoration: none;
        box-sizing: border-box;
        transition: background 0.2s ease;
    }

    #popup_onload .popup-btn span {
        text-align: center;
    }

    #popup_onload .popup-btn-primary {
        background-color: #8DC63F;
        color: #16354f;
        border: 2px solid #8DC63F;
    }

    #popup_onload .popup-btn-primary:hover {
        background-color: #7bb02f;
        border-color: #7bb02f;
    }

    #popup_onload .popup-btn-secondary {
        background-color: #114071;
        color: #ffffff;
        border: 2px solid #114071;
    }

    #popup_onload .popup-btn-secondary:hover {
        background-color: #0c3057;
        border-color: #0c3057;
    }

    #popup_onload .popup-btn i {
        font-size: 18px;
        flex-shrink: 0;
    }

    #popup_onload .popup-btn:focus-visible,
    #popup_onload .close:focus-visible {
        outline: 3px solid #114071;
        outline-offset: 3px;
    }

    /* Pie del comunicado */

    #popup_onload .popup-footer {
        background-color: #f3f5f7;
        border-top: 1px solid #e0e4e8;
        padding: 15px;
        color: #114071;
        text-align: center;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    /* Dispositivos móviles */

    @media screen and (max-width: 768px) {

        #popup_onload {
            padding: 12px;
        }

        #popup_onload .popup-content {
            max-width: 100%;
            max-height: 94vh;
            border-radius: 10px;
        }

        #popup_onload .popup-header {
            padding: 25px 35px;
        }

        #popup_onload .popup-company {
            font-size: 12px;
        }

        #popup_onload .popup-header h2 {
            font-size: 22px;
        }

        #popup_onload .popup-header p {
            font-size: 14px;
        }

        #popup_onload .popup-body {
            padding: 22px 20px;
        }

        #popup_onload .popup-body p {
            font-size: 14px;
            line-height: 1.7;
            text-align: left;
        }

        #popup_onload .popup-documentos {
            padding: 18px 15px 22px;
        }

        #popup_onload .popup-documentos-titulo {
            font-size: 14px;
        }

        #popup_onload .popup-documento {
            padding: 15px;
        }

        #popup_onload .popup-documento-titulo {
            font-size: 14px;
        }

        #popup_onload .popup-actions {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        #popup_onload .popup-btn {
            width: 100%;
            font-size: 12px;
            min-height: 48px;
        }

        #popup_onload .close {
            width: 32px;
            height: 32px;
            top: 8px;
            right: 8px;
            font-size: 24px;
        }

    }

</style>

<script>

    (function () {

        const storageKey = 'sudmedica_aviso_jea_23122026_v2';
        const popup = document.getElementById('popup_onload');

        if (!popup) {
            return;
        }

        try {

            // Mostrar el aviso una sola vez por sesión de pestaña.
            // La versión v2 permite mostrar nuevamente el aviso
            // a quienes visualizaron la publicación anterior.

            if (sessionStorage.getItem(storageKey) === 'true') {

                popup.remove();
                return;

            }

            sessionStorage.setItem(storageKey, 'true');

        } catch (error) {

            // Si el navegador bloquea sessionStorage,
            // el popup se mostrará normalmente.

        }

    })();

</script>