<?php
if ( !defined( 'ABSPATH' ) ) exit;

function ch_loading_screen() {
    $logo_url = ch_config( 'logo_url' );
    ?>
    <div id="ch-loader">
        <div class="ch-loader__content">
            <?php if ( $logo_url ) : ?>
                <img src="<?php echo esc_url( $logo_url ); ?>" alt="Loading" class="ch-loader__logo">
            <?php endif; ?>
        </div>
    </div>
    <style>
        body.ch-loading {
            overflow-y: scroll !important;
        }

        #ch-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--bg, #111214);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        #ch-loader.hide {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .ch-loader__content {
            text-align: center;
        }

        .ch-loader__logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            animation: chLoaderFadeIn 0.6s ease both;
        }

        @keyframes chLoaderFadeIn {
            from { opacity: 0; transform: scale(0.85); }
            to   { opacity: 1; transform: scale(1); }
        }
    </style>
    <script>
        (function() {
            document.body.classList.add('ch-loading');
            window.addEventListener('load', function() {
                setTimeout(function() {
                    document.getElementById('ch-loader').classList.add('hide');
                    document.body.classList.remove('ch-loading');
                }, 400);
            });
        })();
    </script>
    <?php
}
add_action( 'wp_body_open', 'ch_loading_screen' );
