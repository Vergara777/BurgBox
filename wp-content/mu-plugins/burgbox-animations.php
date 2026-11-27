<?php
/**
 * Plugin Name: BurgBox Animations
 * Description: Animación de vuelo de hamburguesas del Hero al Menú al hacer scroll + scroll reveal y barra de progreso.
 * Version: 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_head', 'burgbox_animations_styles', 99 );
function burgbox_animations_styles() {
    if ( is_admin() ) {
        return;
    }
    ?>
    <style id="burgbox-animations-css">
        /* 1. Barra de progreso superior y Header fijo */
        #bb-scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(90deg, #ffd000 0%, #ffae00 50%, #d26614 100%);
            z-index: 99999;
            pointer-events: none;
            transition: width 0.08s linear;
        }

        body.admin-bar #bb-scroll-progress {
            top: 32px;
        }

        .bb-fixed-header {
            position: fixed !important;
            top: 0;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            z-index: 9990 !important;
            box-sizing: border-box !important;
            transition: box-shadow 0.28s ease, background-color 0.28s ease;
        }

        body.admin-bar .bb-fixed-header {
            top: 32px;
        }

        @media screen and (max-width: 782px) {
            body.admin-bar #bb-scroll-progress,
            body.admin-bar .bb-fixed-header {
                top: 46px;
            }
        }

        @media screen and (max-width: 600px) {
            body.admin-bar .bb-fixed-header.bb-header-scrolled,
            body.admin-bar #bb-scroll-progress {
                top: 0;
            }
        }

        .bb-fixed-header.bb-header-scrolled {
            background-color: rgba(80, 57, 42, 0.96) !important;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            box-shadow: 0 8px 24px rgba(24, 14, 7, 0.42);
        }

        .bb-header-spacer {
            display: block;
            width: 100%;
            background-color: #50392a;
            pointer-events: none;
        }

        /* 2. Hero -> Menú: permitir que la imagen de las hamburguesas cruce limpiamente al Menú */
        @keyframes bbHeroFadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .wp-block-cover {
            overflow: visible !important;
            z-index: 2;
        }

        .wp-block-cover .wp-block-cover__background,
        .wp-block-cover .wp-block-cover__image-background {
            overflow: hidden;
        }

        .wp-block-cover .wp-block-image {
            position: relative;
            z-index: 30;
        }

        .wp-block-cover .wp-block-image img.wp-image-34 {
            position: relative;
            z-index: 30;
            will-change: transform;
            transform-origin: center center;
            filter: drop-shadow(0 26px 32px rgba(34, 18, 5, 0.42));
            transform: translate3d(0, 0, 0);
        }

        .bb-menu-section {
            position: relative;
            z-index: 1;
        }

        .bb-menu-burger-target {
            position: relative;
            width: 100%;
            pointer-events: none;
        }

        @media (max-width: 781px) {
            .bb-menu-burger-col {
                display: none !important;
            }
        }

        .wp-block-cover h1.is-style-text-display {
            animation: bbHeroFadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .wp-block-cover p.is-style-default {
            animation: bbHeroFadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
        }

        .wp-block-cover .wp-block-buttons {
            animation: bbHeroFadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        /* 3. Botones limpios (sin reflejo) */
        .wp-block-button__link {
            transition: transform 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease !important;
        }

        .wp-block-button__link:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(210, 102, 20, 0.3);
        }

        .wp-block-button__link:active {
            transform: translateY(0);
        }

        /* 4. Navegación con subrayado dorado animado (sin línea blanca del tema) */
        .wp-block-navigation a,
        .wp-block-navigation a:hover,
        .wp-block-navigation a:focus,
        .wp-block-navigation .wp-block-navigation-item__content,
        .wp-block-navigation .wp-block-navigation-item__content:hover,
        .wp-block-navigation .wp-block-navigation-item__content:focus {
            position: relative;
            text-decoration: none !important;
            transition: color 0.25s ease;
        }

        .wp-block-navigation .wp-block-navigation-item__content::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 100%;
            height: 2px;
            background: #ffd000;
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .wp-block-navigation .wp-block-navigation-item__content:hover::after,
        .wp-block-navigation .current-menu-item > .wp-block-navigation-item__content::after {
            transform: scaleX(1);
        }

        /* 5. Banner suscripción */
        .wp-block-image img.wp-image-67 {
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .wp-block-image img.wp-image-67:hover {
            transform: scale(1.02);
        }

        /* 6. Blog: zoom suave dentro del marco */
        .wp-block-query .wp-block-post-featured-image {
            overflow: hidden;
            border-radius: 8px;
        }

        .wp-block-query .wp-block-post-featured-image img {
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .wp-block-query .wp-block-post:hover .wp-block-post-featured-image img {
            transform: scale(1.05);
        }

        .wp-block-query .wp-block-post-title a {
            transition: color 0.25s ease;
        }

        /* 7. Footer */
        footer a {
            transition: color 0.22s ease;
        }

        footer .wp-social-link {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        footer .wp-social-link:hover {
            transform: translateY(-4px) scale(1.1);
        }

        /* 8. Scroll Reveal escalonado */
        html.bb-anim-ready .bb-reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: var(--bb-delay, 0ms);
            will-change: opacity, transform;
        }

        html.bb-anim-ready .bb-reveal.bb-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* 9. Botón flotante de WhatsApp + Botón Volver arriba */
        @keyframes bbWhatsappPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.55), 0 10px 24px rgba(0, 0, 0, 0.28);
            }
            70% {
                box-shadow: 0 0 0 14px rgba(37, 211, 102, 0), 0 10px 24px rgba(0, 0, 0, 0.28);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0), 0 10px 24px rgba(0, 0, 0, 0.28);
            }
        }

        #bb-whatsapp-btn {
            position: fixed;
            right: 24px;
            bottom: 24px;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #25D366;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            z-index: 9999;
            animation: bbWhatsappPulse 2.4s infinite;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease;
        }

        #bb-whatsapp-btn:hover {
            background: #1ebe5d;
            transform: translateY(-4px) scale(1.07);
        }

        #bb-whatsapp-btn svg {
            width: 32px;
            height: 32px;
            fill: currentColor;
            display: block;
        }

        #bb-whatsapp-btn .bb-wa-tooltip {
            position: absolute;
            right: 70px;
            top: 50%;
            transform: translateY(-50%) translateX(8px);
            background: #50392a;
            color: #ffd000;
            border: 1px solid rgba(255, 208, 0, 0.4);
            font-family: "Fira Code", monospace;
            font-size: 0.82rem;
            font-weight: 700;
            white-space: nowrap;
            padding: 7px 14px;
            border-radius: 999px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s ease;
        }

        #bb-whatsapp-btn:hover .bb-wa-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translateY(-50%) translateX(0);
        }

        #bb-back-to-top {
            position: fixed;
            right: 30px;
            bottom: 94px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid #ffd000;
            background: #50392a;
            color: #ffd000;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transform: translateY(16px) scale(0.9);
            transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.3s ease, background-color 0.25s ease, color 0.25s ease;
            box-shadow: 0 8px 20px rgba(80, 57, 42, 0.35);
            font-size: 18px;
            line-height: 1;
            padding: 0;
        }

        #bb-back-to-top.bb-show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        #bb-back-to-top:hover {
            background: #d26614;
            color: #ffffff;
            border-color: #d26614;
            transform: translateY(-4px) scale(1.06);
        }

        /* 10. Sección "Así se arma una BurgBox" (Ensamblaje automático al llegar a la sección) */
        .bb-builder-outer {
            overflow: hidden;
        }

        .bb-builder-track {
            position: relative;
            height: auto;
            background: radial-gradient(circle at 50% 45%, #3d2a1f 0%, #241811 75%);
            color: #f5ede4;
        }

        .bb-builder-sticky {
            position: relative;
            max-width: 1220px;
            margin: 0 auto;
            padding: 72px 32px 64px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-sizing: border-box;
        }

        .bb-builder-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .bb-builder-title {
            margin: 0 0 8px;
            font-size: clamp(2rem, 4vw, 3.2rem);
            font-weight: 800;
            color: #ffd000;
            line-height: 1.1;
        }

        .bb-builder-sub {
            margin: 0;
            font-size: 1rem;
            color: #d9c7b8;
        }

        .bb-builder-grid {
            display: grid;
            grid-template-columns: 1fr 340px 1fr;
            align-items: center;
            gap: 36px;
        }

        .bb-builder-col {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .bb-ingredient {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid rgba(255, 208, 0, 0.1);
            background: rgba(255, 255, 255, 0.03);
            opacity: 0.28;
            transform: translateY(10px);
            transition: opacity 0.4s ease, transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease, background-color 0.35s ease;
        }

        .bb-ingredient.bb-ing-active {
            opacity: 1;
            transform: translateY(0);
            border-color: rgba(255, 208, 0, 0.45);
            background: rgba(255, 174, 0, 0.09);
        }

        .bb-ing-num {
            font-family: "Fira Code", monospace;
            font-size: 0.85rem;
            font-weight: 700;
            color: #ffd000;
            background: rgba(255, 208, 0, 0.14);
            padding: 4px 8px;
            border-radius: 6px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .bb-ingredient h3 {
            margin: 0 0 4px;
            font-size: 1.05rem;
            font-weight: 700;
            color: #fff6ec;
        }

        .bb-ingredient p {
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.45;
            color: #d2bfb0;
        }

        .bb-burger-stage {
            position: relative;
            width: 340px;
            height: 368px;
            margin: 0 auto;
        }

        .bb-burger-shadow {
            position: absolute;
            left: 50%;
            bottom: -6px;
            width: 260px;
            height: 34px;
            transform: translateX(-50%) scale(0.5);
            background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.65) 0%, rgba(0, 0, 0, 0) 72%);
            opacity: 0.2;
            transition: transform 0.4s ease, opacity 0.4s ease;
            z-index: 0;
        }

        .bb-layer {
            position: absolute;
            top: 0;
            left: 50%;
            width: 100%;
            height: auto;
            pointer-events: none;
            will-change: transform, opacity;
            opacity: 0;
            transform: translate3d(-50%, -220px, 0) scale(0.92);
        }

        .bb-layer-0 { z-index: 1; }
        .bb-layer-1 { z-index: 2; }
        .bb-layer-2 { z-index: 3; }
        .bb-layer-3 { z-index: 4; }
        .bb-layer-4 { z-index: 5; }
        .bb-layer-5 { z-index: 6; }

        .bb-builder-footer {
            margin-top: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }

        .bb-builder-bar {
            width: 220px;
            height: 6px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            overflow: hidden;
        }

        .bb-builder-bar-fill {
            display: block;
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #ffd000, #d26614);
            border-radius: 999px;
            transition: width 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .bb-builder-counter {
            font-family: "Fira Code", monospace;
            font-size: 0.85rem;
            color: #ffd000;
            min-width: 96px;
        }

        .bb-builder-replay {
            font-family: "Fira Code", monospace;
            font-size: 0.8rem;
            color: #f5ede4;
            background: rgba(255, 208, 0, 0.14);
            border: 1px solid rgba(255, 208, 0, 0.38);
            border-radius: 999px;
            padding: 5px 14px;
            cursor: pointer;
            transition: background-color 0.22s ease, color 0.22s ease, transform 0.22s ease;
        }

        .bb-builder-replay:hover {
            background: #ffd000;
            color: #241811;
            transform: translateY(-1px);
        }

        /* 11. Formulario de la página de Contacto */
        .bb-contact-card {
            background: #faf5ef;
            border: 1px solid #e3d5c5;
            border-radius: 16px;
            padding: 32px;
        }

        .bb-contact-form-title {
            margin: 0 0 6px;
            font-family: "Fira Code", monospace;
            font-size: 1.75rem;
            font-weight: 700;
            color: #50392a;
        }

        .bb-contact-form-desc {
            margin: 0 0 22px;
            font-size: 0.98rem;
            color: #6b5241;
        }

        .bb-contact-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .bb-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 640px) {
            .bb-form-row {
                grid-template-columns: 1fr;
            }
            .bb-contact-card {
                padding: 22px 18px;
            }
        }

        .bb-form-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .bb-form-field label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #50392a;
        }

        .bb-form-field input,
        .bb-form-field select,
        .bb-form-field textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #d4c3b0;
            background: #ffffff;
            color: #2c1e16;
            font-size: 0.96rem;
            font-family: inherit;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .bb-form-field input:focus,
        .bb-form-field select:focus,
        .bb-form-field textarea:focus {
            outline: none;
            border-color: #d26614;
            box-shadow: 0 0 0 3px rgba(210, 102, 20, 0.16);
        }

        .bb-contact-submit {
            margin-top: 4px;
            padding: 14px 28px;
            border: none;
            border-radius: 999px;
            background: #d26614;
            color: #ffffff;
            font-family: "Fira Code", monospace;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            align-self: flex-start;
            transition: background-color 0.22s ease, transform 0.22s ease, box-shadow 0.22s ease;
        }

        .bb-contact-submit:hover {
            background: #50392a;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(80, 57, 42, 0.25);
        }

        .bb-form-success {
            display: none;
            margin-top: 8px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #e7f7ed;
            border: 1px solid #25D366;
            color: #155c32;
            font-size: 0.95rem;
            font-weight: 600;
        }

        @media (max-width: 960px) {
            .bb-builder-sticky {
                padding: 56px 20px;
            }
            .bb-builder-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }
            .bb-burger-stage {
                order: -1;
                width: 260px;
                height: 282px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .bb-layer {
                opacity: 1 !important;
                transform: translate3d(-50%, 0, 0) !important;
            }
            .bb-ingredient {
                opacity: 1 !important;
                transform: none !important;
            }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            html.bb-anim-ready .bb-reveal {
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
    <?php
}

add_action( 'wp_footer', 'burgbox_animations_scripts', 99 );
function burgbox_animations_scripts() {
    if ( is_admin() ) {
        return;
    }
    ?>
    <div id="bb-scroll-progress" aria-hidden="true"></div>
    <a id="bb-whatsapp-btn" href="https://wa.me/573000000000?text=Hola%20BurgBox%2C%20quiero%20hacer%20un%20pedido%20%F0%9F%8D%94" target="_blank" rel="noopener noreferrer" aria-label="Pedir por WhatsApp">
        <span class="bb-wa-tooltip">¡Pide tu BurgBox!</span>
        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16.004 3.2c-7.068 0-12.8 5.731-12.8 12.8 0 2.257.589 4.46 1.708 6.404L3.09 28.8l6.557-1.72c1.883 1.028 4.004 1.57 6.178 1.57h.006c7.067 0 12.8-5.732 12.8-12.8 0-3.42-1.332-6.636-3.751-9.055C22.46 4.377 19.244 3.2 16.004 3.2zm0 23.29h-.005c-1.91 0-3.784-.513-5.42-1.484l-.389-.231-4.027 1.056 1.075-3.926-.253-.403c-1.066-1.696-1.629-3.656-1.629-5.672 0-5.875 4.78-10.655 10.653-10.655 2.845 0 5.519 1.109 7.53 3.122 2.011 2.013 3.118 4.688 3.117 7.534 0 5.876-4.78 10.659-10.652 10.659zm5.844-7.983c-.32-.16-1.894-.935-2.187-1.042-.294-.107-.507-.16-.72.16-.214.32-.828 1.042-1.015 1.255-.186.214-.373.24-.694.08-.32-.16-1.352-.498-2.575-1.589-.952-.849-1.594-1.897-1.781-2.217-.187-.32-.02-.493.14-.653.144-.143.32-.373.48-.56.16-.187.214-.32.32-.534.107-.213.054-.4-.026-.56-.08-.16-.72-1.735-.988-2.376-.26-.623-.524-.539-.72-.548l-.614-.011c-.214 0-.56.08-.854.4-.294.32-1.121 1.095-1.121 2.67 0 1.575 1.148 3.097 1.308 3.311.16.214 2.259 3.449 5.472 4.836.764.33 1.361.527 1.826.675.767.244 1.466.209 2.018.127.615-.092 1.894-.774 2.161-1.522.267-.748.267-1.389.187-1.522-.08-.133-.293-.213-.614-.374z"/></svg>
    </a>
    <button id="bb-back-to-top" type="button" aria-label="Volver arriba" title="Volver arriba">&#8593;</button>

    <script id="burgbox-animations-js">
    (function () {
        const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const progressBar = document.getElementById('bb-scroll-progress');
        const backToTop = document.getElementById('bb-back-to-top');
        const heroImg = document.querySelector('.wp-block-cover .wp-block-image img.wp-image-34');
        const menuTarget = document.querySelector('.bb-menu-burger-target');
        const menuSection = document.querySelector('.bb-menu-section');

        // Detectar barra del header y fijarla arriba con su espaciador automático
        const navBlock = document.querySelector('.wp-block-navigation');
        const headerBar = document.querySelector('header.wp-block-template-part') ||
            (navBlock ? navBlock.closest('.wp-block-group.alignfull') : null);
        let headerSpacer = null;

        function syncHeaderSpacer() {
            if (!headerBar) return;
            if (!headerSpacer) {
                headerSpacer = document.createElement('div');
                headerSpacer.className = 'bb-header-spacer';
                headerBar.parentNode.insertBefore(headerSpacer, headerBar);
                headerBar.classList.add('bb-fixed-header');
            }
            headerSpacer.style.height = headerBar.offsetHeight + 'px';
        }

        syncHeaderSpacer();

        let metrics = null;
        let scrollTicking = false;
        let springRunning = false;

        // Estado físico de resorte para rodamiento lento + rebote suave al aterrizar
        let targetT = 0;
        let currentT = 0;
        let velocity = 0;
        const STIFFNESS = 0.042; // más bajo = rodamiento más lento y cinematográfico
        const DAMPING = 0.77;    // entre 0.72 y 0.82 = rebote elástico suave al frenar

        function measurePositions() {
            if (!heroImg || !menuTarget || !menuSection || window.innerWidth <= 781) {
                metrics = null;
                if (heroImg) {
                    heroImg.style.transform = '';
                }
                return;
            }

            // Reset temporal para medir origen exacto sin transform
            const prevTransform = heroImg.style.transform;
            heroImg.style.transform = 'none';

            const srcRect = heroImg.getBoundingClientRect();
            const dstRect = menuTarget.getBoundingClientRect();
            const menuRect = menuSection.getBoundingClientRect();
            const scrollY = window.scrollY || document.documentElement.scrollTop;
            const scrollX = window.scrollX || document.documentElement.scrollLeft;

            const srcCenterX = srcRect.left + scrollX + srcRect.width / 2;
            const srcCenterY = srcRect.top + scrollY + srcRect.height / 2;

            const dstCenterX = dstRect.left + scrollX + dstRect.width / 2;
            const dstCenterY = dstRect.top + scrollY + dstRect.height / 2;

            // Escala final para encajar armónicamente en la columna derecha del Menú
            const desiredWidth = Math.min(dstRect.width * 0.96, 560);
            const targetScale = srcRect.width > 0 ? Math.min(1.05, Math.max(0.72, desiredWidth / srcRect.width)) : 0.88;

            // Rango de scroll: empieza al comenzar a bajar y aterriza cuando el Menú llega al centro de la pantalla
            const startScroll = 20;
            const menuCenterDocY = menuRect.top + scrollY + menuRect.height / 2;
            const endScroll = Math.max(startScroll + 320, menuCenterDocY - window.innerHeight * 0.52);

            metrics = {
                dx: dstCenterX - srcCenterX,
                dy: dstCenterY - srcCenterY,
                targetScale: targetScale,
                startScroll: startScroll,
                endScroll: endScroll
            };

            heroImg.style.transform = prevTransform;
        }

        function applyBurgerTransform(t, vel) {
            if (!heroImg || !metrics) return;

            // Permitimos que t pase ligeramente de 0 o 1 para que se vea el rebote natural
            const x = metrics.dx * t;
            const y = metrics.dy * t;

            // Curva de escala con un leve "pop" elástico en el rebote
            const overshoot = Math.max(0, t - 1);
            const scale = 1 + (metrics.targetScale - 1) * Math.min(1.08, Math.max(-0.04, t)) + overshoot * 0.14;

            // Rodamiento suave: combina arco del trayecto + inclinación reactiva a la velocidad
            const clampedArc = Math.min(1, Math.max(0, t));
            const arcRotate = Math.sin(clampedArc * Math.PI) * -9;
            const velRotate = Math.max(-12, Math.min(12, vel * 180));
            const rotate = arcRotate + velRotate;

            heroImg.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0) scale(${scale.toFixed(3)}) rotate(${rotate.toFixed(2)}deg)`;
        }

        function stepSpring() {
            const force = (targetT - currentT) * STIFFNESS;
            velocity = (velocity + force) * DAMPING;
            currentT += velocity;

            applyBurgerTransform(currentT, velocity);

            if (Math.abs(targetT - currentT) > 0.0005 || Math.abs(velocity) > 0.0005) {
                window.requestAnimationFrame(stepSpring);
            } else {
                currentT = targetT;
                velocity = 0;
                applyBurgerTransform(currentT, 0);
                springRunning = false;
            }
        }

        function startSpringIfNeeded() {
            if (!springRunning && !prefersReduced && heroImg && metrics) {
                springRunning = true;
                window.requestAnimationFrame(stepSpring);
            }
        }

        function onScrollFrame() {
            scrollTicking = false;
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;

            if (progressBar && docHeight > 0) {
                const pct = Math.min(100, Math.max(0, (scrollTop / docHeight) * 100));
                progressBar.style.width = pct + '%';
            }

            if (headerBar) {
                if (scrollTop > 16) {
                    headerBar.classList.add('bb-header-scrolled');
                } else {
                    headerBar.classList.remove('bb-header-scrolled');
                }
            }

            if (backToTop) {
                if (scrollTop > 380) {
                    backToTop.classList.add('bb-show');
                } else {
                    backToTop.classList.remove('bb-show');
                }
            }

            if (!prefersReduced && heroImg && metrics) {
                const rawT = (scrollTop - metrics.startScroll) / (metrics.endScroll - metrics.startScroll);
                targetT = Math.min(1, Math.max(0, rawT));
                startSpringIfNeeded();
            }
        }

        function requestScrollUpdate() {
            if (!scrollTicking) {
                scrollTicking = true;
                window.requestAnimationFrame(onScrollFrame);
            }
        }

        window.addEventListener('scroll', requestScrollUpdate, { passive: true });
        window.addEventListener('resize', function () {
            syncHeaderSpacer();
            measurePositions();
            onScrollFrame();
        });
        window.addEventListener('load', function () {
            syncHeaderSpacer();
            measurePositions();
            onScrollFrame();
        });

        measurePositions();
        onScrollFrame();

        if (backToTop) {
            backToTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
            });
        }

        if (prefersReduced) {
            return;
        }

        // Ensamblaje automático por piezas al llegar a la sección ("Así se arma una BurgBox")
        const builderTrack = document.getElementById('arma-tu-burgbox');
        if (builderTrack) {
            const layers = Array.from(builderTrack.querySelectorAll('.bb-layer'));
            const ingredients = Array.from(builderTrack.querySelectorAll('.bb-ingredient'));
            const barFill = builderTrack.querySelector('.bb-builder-bar-fill');
            const counterEl = builderTrack.querySelector('.bb-builder-counter');
            const burgerShadow = builderTrack.querySelector('.bb-burger-shadow');
            const footerEl = builderTrack.querySelector('.bb-builder-footer');

            // Botón para repetir el armado cuando quiera
            let replayBtn = builderTrack.querySelector('.bb-builder-replay');
            if (!replayBtn && footerEl) {
                replayBtn = document.createElement('button');
                replayBtn.type = 'button';
                replayBtn.className = 'bb-builder-replay';
                replayBtn.textContent = '↻ Repetir';
                footerEl.appendChild(replayBtn);
            }

            const layerState = layers.map(function () {
                return { current: 0, target: 0, vel: 0 };
            });
            let builderSpringActive = false;
            let timers = [];

            function stepBuilderSpring() {
                let anyMoving = false;
                const STIFF = 0.082;
                const DAMP = 0.75;

                layers.forEach(function (img, i) {
                    const st = layerState[i];
                    const force = (st.target - st.current) * STIFF;
                    st.vel = (st.vel + force) * DAMP;
                    st.current += st.vel;

                    if (Math.abs(st.target - st.current) > 0.0008 || Math.abs(st.vel) > 0.0008) {
                        anyMoving = true;
                    } else {
                        st.current = st.target;
                        st.vel = 0;
                    }

                    const p = st.current;
                    const y = (1 - p) * -210;
                    const opacity = Math.min(1, Math.max(0, p * 1.5));
                    const overshoot = Math.max(0, p - 1);
                    const scaleX = 0.92 + Math.min(1, Math.max(0, p)) * 0.08 + overshoot * 0.11;
                    const scaleY = 0.92 + Math.min(1, Math.max(0, p)) * 0.08 - overshoot * 0.07;
                    const tilt = (1 - Math.min(1, Math.max(0, p))) * (i % 2 === 0 ? -6 : 6);

                    img.style.opacity = opacity.toFixed(3);
                    img.style.transform = `translate3d(-50%, ${y.toFixed(1)}px, 0) scale(${scaleX.toFixed(3)}, ${scaleY.toFixed(3)}) rotate(${tilt.toFixed(2)}deg)`;
                });

                if (anyMoving) {
                    window.requestAnimationFrame(stepBuilderSpring);
                } else {
                    builderSpringActive = false;
                }
            }

            function triggerSpringLoop() {
                if (!builderSpringActive) {
                    builderSpringActive = true;
                    window.requestAnimationFrame(stepBuilderSpring);
                }
            }

            function setAssembledStep(count) {
                const total = layers.length;
                for (let i = 0; i < total; i++) {
                    layerState[i].target = i < count ? 1 : 0;
                }

                if (barFill) {
                    barFill.style.width = ((count / total) * 100).toFixed(1) + '%';
                }

                if (counterEl) {
                    counterEl.textContent = count === total
                        ? '6 / 6 ¡Lista!'
                        : count + ' / ' + total + ' piezas';
                }

                if (burgerShadow) {
                    const s = 0.45 + (count / total) * 0.6;
                    burgerShadow.style.transform = `translateX(-50%) scale(${s.toFixed(2)})`;
                    burgerShadow.style.opacity = (0.2 + (count / total) * 0.75).toFixed(2);
                }

                ingredients.forEach(function (card) {
                    const step = parseInt(card.getAttribute('data-step'), 10);
                    if (step < count) {
                        card.classList.add('bb-ing-active');
                    } else {
                        card.classList.remove('bb-ing-active');
                    }
                });

                triggerSpringLoop();
            }

            function playAssemblySequence() {
                timers.forEach(clearTimeout);
                timers = [];

                // Reiniciar arriba
                layerState.forEach(function (st) {
                    st.current = 0;
                    st.target = 0;
                    st.vel = 0;
                });
                setAssembledStep(0);

                // Soltar pieza por pieza cada 380ms automáticamente
                for (let step = 1; step <= layers.length; step++) {
                    timers.push(setTimeout(function () {
                        setAssembledStep(step);
                    }, 180 + (step - 1) * 380));
                }
            }

            if (replayBtn) {
                replayBtn.addEventListener('click', playAssemblySequence);
            }

            if ('IntersectionObserver' in window) {
                let hasPlayed = false;
                const builderObs = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting && !hasPlayed) {
                            hasPlayed = true;
                            playAssemblySequence();
                        } else if (!entry.isIntersecting && entry.boundingClientRect.top > window.innerHeight * 0.8) {
                            // Si vuelve a subir hasta arriba, queda lista para reproducirse de nuevo al bajar
                            hasPlayed = false;
                            setAssembledStep(0);
                        }
                    });
                }, { threshold: 0.28 });

                builderObs.observe(builderTrack);
            } else {
                playAssemblySequence();
            }
        }

        // Scroll Reveal escalonado
        if ('IntersectionObserver' in window) {
            document.documentElement.classList.add('bb-anim-ready');

            const targets = [];

            document.querySelectorAll('.wp-block-query .wp-block-post').forEach(function (el, idx) {
                el.style.setProperty('--bb-delay', (idx % 3) * 110 + 'ms');
                targets.push(el);
            });

            document.querySelectorAll(
                '.bb-menu-section .wp-block-column > .wp-block-group, ' +
                '.wp-block-columns .wp-block-column .wp-block-image, ' +
                'ul.is-style-checkmark-list li, ' +
                'footer .wp-block-column'
            ).forEach(function (el, idx) {
                if (el.closest('.wp-block-cover')) return;
                el.style.setProperty('--bb-delay', (idx % 4) * 90 + 'ms');
                targets.push(el);
            });

            targets.forEach(function (el) {
                el.classList.add('bb-reveal');
            });

            const observer = new IntersectionObserver(function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('bb-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px'
            });

            targets.forEach(function (el) {
                observer.observe(el);
            });
        }
    })();
    </script>
    <?php
}
